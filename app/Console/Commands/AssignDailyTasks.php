<?php

namespace App\Console\Commands;

use App\Models\DailyTask;
use App\Models\PurchasePackage;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class AssignDailyTasks extends Command
{
    protected $signature = 'tasks:assign-daily';
    protected $description = 'Assign daily tasks to eligible purchase packages';

    public function handle()
    {
        // Fetch purchases eligible for assignment
        $now = Carbon::now();

        PurchasePackage::where('is_active', true)
            ->whereNotNull('next_task_at')
            ->where('next_task_at', '<=', $now)
            ->chunk(100, function ($purchases) use ($now) {
                foreach ($purchases as $purchase) {
                    // Skip if user already has a current assigned (not completed and not expired) task
                    $hasAssigned = $purchase->dailyTasks()
                        ->whereNull('complete_at')
                        ->where('expired_at', '>', $now)
                        ->exists();

                    if ($hasAssigned) {
                        continue;
                    }

                    // Optionally check if task already assigned for that index and date
                    $exist = $purchase->dailyTasks()
                        ->where('task_index', $purchase->current_task_index)
                        ->whereDate('task_date', $now->toDateString())
                        ->exists();

                    if ($exist) {
                        continue;
                    }

                    DB::transaction(function () use ($purchase, $now) {
                        $task = DailyTask::create([
                            'user_id' => $purchase->user_id,
                            'purchase_package_id' => $purchase->id,
                            'task_amount' => $purchase->package->daily_profit,
                            'task_date' => $now,
                            'assigned_at' => $now,
                            'expired_at' => $now->copy()->addMinutes(5),
                            'task_index' => $purchase->current_task_index,
                        ]);

                        // Do NOT advance current_task_index here. Advance only on completion.
                        // Keep next_task_at unchanged until complete / expire -> we will update when completion or expiration handled.
                    });
                }
            });

        $this->info('Daily tasks assignment run completed.');
    }
}
