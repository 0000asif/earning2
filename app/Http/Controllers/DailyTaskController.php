<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DailyTask;
use App\Models\PurchasePackage;
use App\Models\UserTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class DailyTaskController extends Controller
{
    public function startTask($encryptedId)
    {
        $user = auth()->user();
        $purchaseId = Crypt::decrypt($encryptedId);
        $purchase = PurchasePackage::with('package')
            ->where('user_id', $user->id)
            ->where('id', $purchaseId)
            ->firstOrFail();

        // Basic validations
        if (!$purchase->is_active || $purchase->isComplete()) {
            return redirect()->route('user.package.details', $purchaseId)
                ->with('error', 'Package is completed or inactive.');
        }

        // // Check if reached task limit
        // if (
        //     $purchase->package->task_limit &&
        //     $purchase->current_task_number >= $purchase->package->task_limit
        // ) {
        //     $purchase->update(['is_active' => false, 'completed_at' => now()]);
        //     return redirect()->route('user.package.details', $purchaseId)
        //         ->with('success', 'All tasks completed. Package closed.');
        // }

        // Find active/incomplete task
        $activeTask = DailyTask::where('purchase_package_id', $purchase->id)
            ->where('user_id', $user->id)
            ->where('is_completed', false)
            ->where('expired_at', '>', now())
            ->first();

        if ($activeTask) {
            // Resume existing active task
            return view('auth.task_screen', compact('activeTask', 'purchase'));
        }

        // Check last completed task for 24-hour cooldown
        $lastCompletedTask = DailyTask::where('purchase_package_id', $purchase->id)
            ->where('user_id', $user->id)
            ->where('is_completed', true)
            ->latest('complete_at')
            ->first();

        if ($lastCompletedTask) {
            $nextAvailableTime = $lastCompletedTask->complete_at->copy()->addDay();

            if (now()->lt($nextAvailableTime)) {
                $diff = now()->diffForHumans($nextAvailableTime, true);
                return redirect()->route('user.package.details', $purchase->id)
                    ->with('error', "Next task available in {$diff}.");
            }
        }

        // Check for expired task that needs cooldown
        $lastExpiredTask = DailyTask::where('purchase_package_id', $purchase->id)
            ->where('user_id', $user->id)
            ->where('is_completed', false)
            ->where('expired_at', '<=', now())
            ->latest()
            ->first();

        if ($lastExpiredTask) {
            $nextAvailableTime = $lastExpiredTask->assigned_at->copy()->addDay();

            if (now()->lt($nextAvailableTime)) {
                $diff = now()->diffForHumans($nextAvailableTime, true);
                return redirect()->route('user.package.details', $purchase->id)
                    ->with('error', "Task expired. Next attempt available in {$diff}.");
            }
        }

        // Create new task
        DB::transaction(function () use ($purchase, &$task) {
            $purchase = PurchasePackage::where('id', $purchase->id)->lockForUpdate()->first();

            // Re-check constraints
            // if (
            //     $purchase->package->task_limit &&
            //     $purchase->current_task_number >= $purchase->package->task_limit
            // ) {
            //     return;
            // }

            $taskIndex = $purchase->current_task_number + 1;

            $task = DailyTask::create([
                'user_id' => $purchase->user_id,
                'purchase_package_id' => $purchase->id,
                'task_amount' => $purchase->package->daily_profit,
                'task_date' => now(),
                'assigned_at' => now(),
                'expired_at' => now()->addMinutes(60), // 60 minutes to complete
                'task_index' => $taskIndex,
                'is_completed' => false,
            ]);
        });


        if (!$task) {
            return redirect()->route('user.package.details', $purchase->id)
                ->with('error', 'Could not create task. Try again.');
        }
        return view('auth.task_screen', compact('task', 'purchase'));
    }

    public function completeTask(Request $request, $taskId)
    {
        $user = auth()->user();

        DB::beginTransaction();
        try {
            // Lock and get the task
            $task = DailyTask::where('id', $taskId)
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($task->is_completed) {
                DB::rollBack();
                return response()->json(['error' => 'Task already completed.'], 422);
            }

            // Check if task expired
            if (now()->greaterThan($task->expired_at)) {
                DB::rollBack();
                return response()->json(['error' => 'Task expired. You can try again tomorrow.'], 422);
            }

            // Complete the task
            $task->is_completed = true;
            $task->complete_at = now();
            $task->save();

            // Update purchase
            $purchase = PurchasePackage::where('id', $task->purchase_package_id)
                ->lockForUpdate()
                ->first();

            $purchase->total_earn += $task->task_amount;
            $purchase->current_task_number += 1;

            // Check if package is completed
            // if (($purchase->package->withdraw_amount && $purchase->total_earn >= $purchase->package->withdraw_amount) ||
            //     ($purchase->package->task_limit && $purchase->current_task_number >= $purchase->package->task_limit)
            // ) {
            //     $purchase->is_active = false;
            //     $purchase->completed_at = now();
            // }

            $purchase->save();

            // Credit user balance
            $userModel = $task->user()->lockForUpdate()->first();
            $userModel->balance += $task->task_amount;
            $userModel->save();

            if ($task->task_amount > 0) {
                // optional: create Transaction ledger 
                UserTransaction::create([
                    'user_id' => $userModel->id,
                    'date' => now(),
                    'credit' => $task->task_amount,
                    'debit' => 0,
                    'transaction_id' => uniqid('txn_'),
                    'status' => 'success',
                    'naration' => 'Complete Daily Task for package' . $purchase->package->name,
                    'package_id' => $purchase->package->id,
                    'type' => 'task',
                ]);
            }


            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Task completed. Profit added to your balance. Next task available in 24 hours.'
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            return response()->json(['error' => 'Server error.'], 500);
        }
    }


    // public function startTask($purchaseId)
    // {
    //     $user = auth()->user();

    //     $purchase = PurchasePackage::with('package')->where('user_id', $user->id)->where('id', $purchaseId)->firstOrFail();

    //     if (!$purchase->is_active || $purchase->isComplete()) {
    //         return redirect()->route('user.package.details', $purchaseId)->with('error', 'Package is completed or inactive.');
    //     }

    //     $lastTask = DailyTask::where('purchase_package_id', $purchase->id)->where('user_id', $user->id)->latest()->first();


    //     // If last task exists and is not completed and not expired -> resume it (In Progress)
    //     if ($lastTask && !$lastTask->is_completed && now()->lt($lastTask->expired_at)) {
    //         $task = $lastTask;
    //         return view('auth.task_screen', compact('task', 'purchase'));
    //     }

    //     // If last task exists and not completed but expired -> this attempt is failed; we must not create next task index until 24 hours
    //     if ($lastTask && !$lastTask->is_completed && now()->gte($lastTask->expired_at)) {
    //         // If next_task_at is not set, set next_task_at to lastTask.assigned_at + 24h
    //         if (!$purchase->next_task_at || now()->gte($purchase->next_task_at)) {
    //             // set next_task_at to 24 hours after assigned_at to allow a re-attempt for the same index after 24h
    //             $purchase->next_task_at = $lastTask->assigned_at->copy()->addDay();
    //             $purchase->save();
    //         }

    //         // If next_task_at > now => not allowed to start
    //         if ($purchase->next_task_at && now()->lt($purchase->next_task_at)) {
    //             $diff = now()->diffForHumans($purchase->next_task_at, true);
    //             return redirect()->route('user.package.details', $purchase->id)
    //                 ->with('error', "This task expired. Next attempt unlocks after {$diff}.");
    //         }
    //         // if next_task_at <= now -> allow creating a new attempt for same index
    //     }

    //     // If we reached task_limit already, mark completed
    //     if ($purchase->package->task_limit && $purchase->current_task_number >= $purchase->package->task_limit) {
    //         $purchase->update(['is_active' => false, 'completed_at' => now()]);
    //         return redirect()->route('user.package.details', $purchase->id)->with('success', 'All tasks completed. Package closed.');
    //     }

    //     // Create a new task attempt inside a transaction; task_index equals current_task_number + 1 (the "next" task)
    //     $task = null;
    //     DB::transaction(function () use ($purchase, &$task) {
    //         // lock purchase row
    //         $purchase = PurchasePackage::where('id', $purchase->id)->lockForUpdate()->first();

    //         // re-check constraints
    //         if ($purchase->package->task_limit && $purchase->current_task_number >= $purchase->package->task_limit) {
    //             return;
    //         }

    //         $taskIndex = $purchase->current_task_number + 1;

    //         // create task
    //         $task = DailyTask::create([
    //             'user_id' => $purchase->user_id,
    //             'purchase_package_id' => $purchase->id,
    //             'task_amount' => $purchase->package->daily_profit,
    //             'task_date' => now(),
    //             'assigned_at' => now(),
    //             'expired_at' => now()->addMinutes(6),
    //             'task_index' => $taskIndex,
    //             'is_completed' => false,
    //         ]);

    //         // Note: do NOT increment current_task_number here. Only increment on successful completion.
    //         // Save next_task_at null or leave unchanged.
    //         if (!$purchase->next_task_at) {
    //             $purchase->next_task_at = null;
    //             $purchase->save();
    //         }
    //     });

    //     if (!$task) {
    //         return redirect()->route('user.package.details', $purchase->id)->with('error', 'Could not create task. Try again.');
    //     }

    //     return view('auth.task_screen', compact('task', 'purchase'));
    // }

    // /**
    //  * Complete a task. This method uses DB transactions and locking.
    //  * It checks expiry and ensures the user was authorized.
    //  */
    // public function completeTask(Request $request, $taskId)
    // {
    //     $user = auth()->user();
    //     $task = DailyTask::where('id', $taskId)->where('user_id', $user->id)->firstOrFail();

    //     DB::beginTransaction();
    //     try {
    //         // lock the task row
    //         $task = DailyTask::where('id', $task->id)->lockForUpdate()->first();

    //         if ($task->is_completed) {
    //             DB::rollBack();
    //             return response()->json(['error' => 'Task already completed.'], 422);
    //         }

    //         // If expired by server time, mark expired and set next_task_at to assigned_at + 24 hours
    //         if (now()->greaterThan($task->expired_at)) {
    //             // mark as expired (leave is_completed false)
    //             $task->save(); // nothing else to set
    //             // update purchase next_task_at
    //             $purchase = PurchasePackage::where('id', $task->purchase_package_id)->lockForUpdate()->first();
    //             $purchase->next_task_at = $task->assigned_at->copy()->addDay();
    //             $purchase->save();

    //             DB::commit();
    //             return response()->json(['error' => 'Task expired. Next attempt unlocks after 24 hours.'], 422);
    //         }

    //         // All good, complete the task
    //         $task->is_completed = true;
    //         $task->complete_at = now();
    //         $task->save();

    //         // update purchase totals and advance current_task_number and next_task_at
    //         $purchase = PurchasePackage::where('id', $task->purchase_package_id)->lockForUpdate()->first();

    //         // add earnings
    //         // Use bcadd in production if decimals. For simplicity here:
    //         $purchase->total_earn = $purchase->total_earn + $task->task_amount;

    //         // increment current task number (since completed)
    //         $purchase->current_task_number = $purchase->current_task_number + 1;

    //         // set next_task_at to 24 hours from now (lock next unlocking)
    //         $purchase->next_task_at = now()->addDay();

    //         // check withdraw amount or task limit -> mark inactive if reached
    //         if (($purchase->package->withdraw_amount && $purchase->total_earn >= $purchase->package->withdraw_amount)
    //             || ($purchase->package->task_limit && $purchase->current_task_number >= $purchase->package->task_limit)
    //         ) {
    //             $purchase->is_active = 2; // completed
    //             $purchase->completed_at = now();
    //             $purchase->next_task_at = null;
    //         }
    //         $purchase->save();

    //         // credit user balance (lock user)
    //         $userModel = $task->user()->lockForUpdate()->first();
    //         $userModel->balance = $userModel->balance + $task->task_amount;
    //         $userModel->save();

    //         // optional: create Transaction ledger (implement model)
    //         // \App\Models\Transaction::create([...]);

    //         DB::commit();

    //         return response()->json(['success' => true, 'message' => 'Task completed. Profit added to your balance.']);
    //     } catch (\Throwable $e) {
    //         DB::rollBack();
    //         report($e);
    //         return response()->json(['error' => 'Server error.'], 500);
    //     }
    // }
}
