<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\DailyTask;
use App\Models\Package;
use App\Models\PurchasePackage;
use App\Models\UserTransaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class PackageManageController extends Controller
{
    public function buyPackage($id)
    {
        $decryptedId = Crypt::decrypt($id);
        $package = Package::find($decryptedId);
        if (!$package) {
            return redirect()->back()->with('error', 'Package not found');
        }
        return view('auth.package', compact('package'));
    }

    public function purchase(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'package_id' => 'required|exists:packages,id',
            'payment_method' => 'required|string',
            'sender_number' => 'required|string',
            'transaction_id' => 'required|string',
            'payment_note' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();


            $package = Package::find($request->package_id);
            if (!$package) {
                return redirect()->back()->with('error', 'Package not found');
            }

            $user = auth()->user();

            if (!$user) {
                return redirect()->back()->with('error', 'User not authenticated');
            }

            if ($request->payment_method == 'wallet') {
                $balance = DB::table('user_transactions')
                    ->where('user_id', $user->id)
                    ->orWhere('referral_id', $user->id)
                    ->select(DB::raw('SUM(debit) as debit, SUM(credit) as credit'))
                    ->first();

                $balance = $balance->credit - $balance->debit;

                if ($balance < $package->base_price) {
                    return redirect()->back()->with('error', 'Insufficient balance');
                }
            }

            $amount = $package->base_price;
            $purchase = new PurchasePackage();
            $purchase->user_id = $user->id;
            $purchase->package_id = $package->id;
            $purchase->amount = $amount;
            $purchase->payment_method = $request->payment_method;
            $purchase->number = $request->sender_number;
            $purchase->trans_id = $request->transaction_id;
            $purchase->payment_status = 'Pending';
            $purchase->note = $request->payment_note;
            $purchase->save();

            if ($request->payment_method == 'wallet') {

                if ($amount > 0) {
                    // deduct from user balance
                    $user->balance = bcsub($user->balance, $amount, 2);
                    $user->save();

                    // create transaction record
                    UserTransaction::create([
                        'user_id' => $user->id,
                        'date' => now(),
                        'debit' => $amount,
                        'credit' => 0,
                        'transaction_id' => uniqid('txn_'),
                        'status' => 'success',
                        'naration' => 'Purchase Package #' . $package->id,
                        'package_id' => $package->id,
                        'type' => 'purchase',
                    ]);

                    $superadmin = Admin::role('superadmin')->first();
                    $superadmin->increment('balance', $amount);

                    // create transaction record
                    UserTransaction::create([
                        // 'user_id' => $referrerUser->id,
                        'date'              => now(),
                        'credit'            => $amount,
                        'debit'             => 0,
                        'transaction_id'    =>  uniqid('txn_'),
                        'status'            => 'success',
                        'naration'          => 'Buy a Package for user #' . $user->uid,
                        'package_id'        => $package->id,
                        'admin_id'          => $superadmin->id,
                        'type'              => 'purchase',

                    ]);
                }
            }



            DB::commit();
            return redirect()->route('dashboard')->with('success', 'Package purchased successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Invalid package ID' . $e->getMessage());
        }
    }

    public function index()
    {
        $purchases = PurchasePackage::get();
        return view('backend.content.purchase.index', compact('purchases'));
    }

    public function show($id)
    {
        $purchase = PurchasePackage::with(['user', 'package'])->findOrFail($id);
        return view('backend.content.purchase.show', compact('purchase'));
    }

    public function edit($id)
    {
        $purchase = PurchasePackage::with(['user', 'package'])->findOrFail($id);
        return view('backend.content.purchase.form', compact('purchase'));
    }
    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();
            $request->validate([
                'payment_status' => 'nullable|in:Pending,Completed,Failed',
            ]);


            $purchase = PurchasePackage::findOrFail($id);

            if ($request->has('payment_status')) {
                $paymentStatus = $request->payment_status;
            } else {
                $paymentStatus = $purchase->payment_status;
            }

            $purchase->payment_status = $paymentStatus;
            $purchase->is_active = $request->is_active == 1 ? true : false;
            $purchase->save();

            $user = $purchase->user;
            $package = $purchase->package;

            if ($purchase->payment_method == 'wallet') {
                if ($request->payment_status && $request->payment_status == 'Completed') {

                    if ($user->referrer) {
                        $referrer = $user->referrer();
                        if ($referrer) {
                            $referralBonus = $package->referral_bonus ?? 0;

                            if ($referralBonus > 0) {
                                // credit referrer's balance
                                $referrerUser = $referrer->lockForUpdate()->first();
                                $referrerUser->balance = bcadd($referrerUser->balance, $referralBonus, 2);
                                $referrerUser->save();

                                // create transaction record
                                UserTransaction::create([
                                    'user_id'           => $referrerUser->id,
                                    'date'              => now(),
                                    'credit'            => $referralBonus,
                                    'debit'             => 0,
                                    'transaction_id'    => uniqid('txn_'),
                                    'status'            => 'success',
                                    'naration'          => 'Referral bonus for referring user #' . $user->id,
                                    'referral_id'       => $referrerUser->id,
                                    'package_id'        => $package->id,
                                    'type'              => 'reffer',
                                ]);
                            }
                        }
                    }
                }
            } else {
                if ($request->payment_status && $request->payment_status == 'Completed') {

                    $superadmin = Admin::role('superadmin')->first();
                    $superadmin->increment('balance', $purchase->amount);

                    if ($purchase->amount > 0) {
                        // create transaction record
                        UserTransaction::create([
                            // 'user_id' => $referrerUser->id,
                            'date'              => now(),
                            'credit'            => $purchase->amount,
                            'debit'             => 0,
                            'transaction_id'    =>  uniqid('txn_'),
                            'status'            => 'success',
                            'naration'          => 'Buy a Package for user #' . $user->id,
                            'package_id'        => $package->id,
                            'admin_id'          => $superadmin->id,
                            'type'              => 'purchase',

                        ]);
                    }

                    if ($user->referrer) {
                        $referrer = $user->referrer();
                        if ($referrer) {
                            $referralBonus = $package->referral_bonus ?? 0;

                            if ($referralBonus > 0) {
                                // credit referrer's balance
                                $referrerUser = $referrer->lockForUpdate()->first();
                                $referrerUser->balance = bcadd($referrerUser->balance, $referralBonus, 2);
                                $referrerUser->save();

                                // create transaction record
                                UserTransaction::create([
                                    'user_id'       => $referrerUser->id,
                                    'date'          => now(),
                                    'credit'        => $referralBonus,
                                    'debit'         => 0,
                                    'transaction_id' => uniqid('txn_'),
                                    'status'        => 'success',
                                    'naration'      => 'Referral bonus for referring user #' . $user->id,
                                    'referral_id'   => $referrerUser->id,
                                    'package_id'    => $package->id,
                                    'type'          => 'reffer',
                                ]);
                            }
                        }
                    }
                }
            }
            DB::commit();
            return redirect()->route('purchasepackages.index')->with('success', 'Purchase updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
    public function destroy($id)
    {
        $purchase = PurchasePackage::findOrFail($id);
        $purchase->delete();

        return redirect()->route('purchasepackages.index')->with('success', 'Purchase deleted successfully.');
    }


    public function userPackages()
    {
        $user = auth()->user();
        $purchases = PurchasePackage::with('package')
            ->where('user_id', $user->id)
            ->get();

        return view('auth.user_packages', compact('purchases'));
    }

    // show package details + tasks summary + tasks list
    // public function userPackageDetails($id)
    // {
    //     $user = auth()->user();

    //     $purchase = PurchasePackage::with(['package', 'dailyTasks'])->where('user_id', $user->id)->where('id', $id)->firstOrFail();

    //     // map tasks with statuses
    //     $tasks = $purchase->dailyTasks()->orderBy('task_index')->get();

    //     // calculate counts
    //     $total = $purchase->package->task_limit ?? 0;
    //     $completed = $tasks->where('is_completed', true)->count();
    //     $inProgress = $tasks->filter(function ($t) {
    //         return !$t->is_completed && now()->lt($t->expired_at);
    //     })->count();
    //     $expired = $tasks->filter(function ($t) {
    //         return !$t->is_completed && now()->gte($t->expired_at);
    //     })->count();
    //     $availableToStart = 0;

    //     // eligibility: can start if package active, not complete, there is no currently in-progress task, and not reached task_limit
    //     $canStart = $purchase->is_active && !$purchase->isComplete() && !$tasks->where('is_completed', false)->where('expired_at', '>', now())->count();

    //     return view('auth.user_package_details', compact('purchase', 'tasks', 'total', 'completed', 'inProgress', 'expired', 'canStart'));
    // }


    public function userPackageDetails($encryptedId)
    {
        $user = auth()->user();
        $id = Crypt::decrypt($encryptedId);
        $purchase = PurchasePackage::with(['package', 'dailyTasks'])->where('user_id', $user->id)->where('id', $id)->firstOrFail();

        // Get tasks ordered by index
        $tasks = $purchase->dailyTasks()->orderBy('task_index')->get();

        // Calculate counts
        $total = $purchase->package->task_limit ?? 0;
        $completed = $tasks->where('is_completed', true)->count();
        $inProgress = $tasks->filter(function ($t) {
            return !$t->is_completed && now()->lt($t->expired_at);
        })->count();
        $expired = $tasks->filter(function ($t) {
            return !$t->is_completed && now()->gte($t->expired_at);
        })->count();

        // Check if user can start next task
        $lastCompletedTask = $tasks->where('is_completed', true)->sortByDesc('complete_at')->first();
        $canStart = $purchase->is_active &&
            !$purchase->isComplete() &&
            !$tasks->where('is_completed', false)->where('expired_at', '>', now())->count();

        // If there's a completed task, check if 24 hours have passed
        if ($lastCompletedTask && $canStart) {
            $nextAvailableTime = $lastCompletedTask->complete_at->copy()->addDay();
            $canStart = now()->gte($nextAvailableTime);
        }

        return view('auth.user_package_details', compact(
            'purchase',
            'tasks',
            'total',
            'completed',
            'inProgress',
            'expired',
            'canStart'
        ));
    }


    // optional endpoint to return tasks via AJAX
    public function userPackageTasks($encryptedId)
    {
        $user = auth()->user();
        $id = Crypt::decrypt($encryptedId);
        $purchase = PurchasePackage::with('dailyTasks')->where('user_id', $user->id)->where('id', $id)->firstOrFail();
        return response()->json($purchase->dailyTasks()->orderBy('task_index')->get());
    }
    /**
     * Optionally used to "open" the task screen (not strictly necessary since tasks are assigned by scheduler).
     * Keeps server-side check; returns assigned task if exists.
     */
    public function startTask(Request $request, $id)
    {
        $user = auth()->user();
        $purchase = PurchasePackage::where('id', $id)->where('user_id', $user->id)->firstOrFail();

        // find active assigned task
        $now = Carbon::now();
        $task = $purchase->dailyTasks()
            ->whereNull('complete_at')
            ->where('expired_at', '>', $now)
            ->orderBy('assigned_at', 'desc')
            ->first();

        if (!$task) {
            return response()->json(['error' => 'No active task to start.'], 422);
        }

        // return task info (assigned_at, expired_at) so frontend can start timer
        return response()->json([
            'task_id' => $task->id,
            'assigned_at' => $task->assigned_at->toDateTimeString(),
            'expired_at' => $task->expired_at->toDateTimeString(),
            'task_amount' => $task->task_amount,
            'task_index' => $task->task_index
        ]);
    }

    /**
     * Complete a task. Must be completed before expired_at.
     */
    public function completeTask(Request $request, $id)
    {
        $user = auth()->user();

        // $id = task id
        $task = DailyTask::where('id', $id)->where('user_id', $user->id)->firstOrFail();

        $now = Carbon::now();

        DB::transaction(function () use ($task, $user, $now) {
            // lock the task row
            $task = DailyTask::where('id', $task->id)->lockForUpdate()->first();

            if ($task->complete_at) {
                throw new \Exception('Task already completed.');
            }

            if ($now->greaterThan($task->expired_at)) {
                // mark expired
                $task->save(); // nothing to change except we'll handle expiry outside
                throw new \Exception('Task has expired.');
            }

            // mark completed
            $task->complete_at = $now;
            $task->save();

            // credit user balance (use integer cents/paisa in real system for safety)
            // assume User model has 'balance' decimal column
            $userModel = $task->user()->lockForUpdate()->first();
            $userModel->balance = bcadd($userModel->balance, $task->task_amount, 2);
            $userModel->save();

            // ledger entry (implement Transaction model as you prefer)
            // UserTransaction::create([
            //     'user_id' => $userModel->id,
            //     'type' => 'daily_profit',
            //     'amount' => $task->task_amount,
            //     'balance_after' => $userModel->balance,
            //     'reference_id' => $task->id,
            //     'notes' => 'Daily task completed for purchase #' . $task->purchase_package_id
            // ]);

            // update purchase_package totals and advance index and next_task_at
            $purchase = PurchasePackage::where('id', $task->purchase_package_id)->lockForUpdate()->first();
            $purchase->total_earn = bcadd($purchase->total_earn, $task->task_amount, 2);

            // if withdraw limit reached -> mark inactive
            if ($purchase->package && bccomp($purchase->total_earn, $purchase->package->withdraw_amount ?? 0, 2) >= 0) {
                $purchase->is_active = false;
                $purchase->completed_at = now();
                $purchase->next_task_at = null;
            } else {
                // advance to next task: increment index, set next_task_at = now +24h
                $purchase->current_task_index = $purchase->current_task_index + 1;
                $purchase->next_task_at = now()->addDay();
            }
            $purchase->save();
        });

        return response()->json(['success' => true, 'message' => 'Task completed and profit credited.']);
    }
}
