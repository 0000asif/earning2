@extends('webview.master')

@section('title', 'Package Details')

@section('maincontent')
<div class="container py-5">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h4>{{ $purchase->package->name }}</h4>
      <div>
        {{-- @if($purchase->isComplete())
        <span class="badge bg-danger">Package Completed</span> --}}
        @if($purchase->is_active)
        <span class="badge bg-success">Active</span>
        @else
        <span class="badge bg-warning">Inactive</span>
        @endif
      </div>
    </div>

    <div class="card-body">
      <div class="row mb-3">
        <div class="col-md-3"><b>Price:</b> {{ number_format($purchase->amount,2) }} Tk</div>
        <div class="col-md-3"><b>Daily Profit:</b> {{ number_format($purchase->package->daily_profit,2) }} Tk</div>
        <div class="col-md-3"><b>Withdraw Limit:</b> {{ number_format($purchase->package->withdraw_amount,2) }} Tk</div>
        <div class="col-md-3"><b>Tasks:</b> {{ $total }}</div>
      </div>

      <div class="row mb-3">
        <div class="col-md-3"><b>Completed:</b> {{ $completed }}</div>
        <div class="col-md-3"><b>In Progress:</b> {{ $inProgress }}</div>
        <div class="col-md-3"><b>Expired:</b> {{ $expired }}</div>
        <div class="col-md-3"><b>Remaining:</b> {{ max(0, $total - $completed) }}</div>
      </div>

      <div class="mb-4">
        @if($canStart)
        <a href="{{ route('user.task.start', ['id' => Crypt::encrypt($purchase->id)]) }}" class="btn btn-primary">Start
          Today's Task</a>
        @else
        @php
        $lastTask = $purchase->dailyTasks()->latest()->first();
        $nextAvailable = null;
        if ($lastTask) {
        if ($lastTask->is_completed) {
        $nextAvailable = $lastTask->complete_at->copy()->addDay();
        } else if (!$lastTask->is_completed && now()->gte($lastTask->expired_at)) {
        $nextAvailable = $lastTask->assigned_at->copy()->addDay();
        }
        }
        @endphp

        @if($nextAvailable && now()->lt($nextAvailable))
        <button class="btn btn-secondary" disabled>
          Next Task Available: {{ $nextAvailable->format('Y-m-d H:i') }}
        </button>

        <small class="text-muted d-block mt-1" id="countdown" data-end="{{ $nextAvailable->timestamp }}">
          ({{ now()->diffForHumans($nextAvailable, true) }} remaining)
        </small>

        <script>
          document.addEventListener('DOMContentLoaded', function () {
            const el = document.getElementById('countdown');
            const endTime = parseInt(el.dataset.end) * 1000; // Convert to ms
        
            function updateCountdown() {
                const now = Date.now();
                let diff = Math.max(0, endTime - now);
        
                const hours = Math.floor(diff / (1000 * 60 * 60));
                diff -= hours * (1000 * 60 * 60);
                const minutes = Math.floor(diff / (1000 * 60));
                diff -= minutes * (1000 * 60);
                const seconds = Math.floor(diff / 1000);
        
                el.textContent = `(${hours.toString().padStart(2, '0')}:` +
                                 `${minutes.toString().padStart(2, '0')}:` +
                                 `${seconds.toString().padStart(2, '0')} remaining)`;
        
                if (endTime <= now) {
                    el.textContent = "(Available now)";
                    clearInterval(timer);
                }
            }
        
            updateCountdown();
            const timer = setInterval(updateCountdown, 1000);
        });
        </script>
        @else
        <button class="btn btn-secondary" disabled>Start Today's Task</button>
        @endif
        @endif
      </div>

      <hr />

      <h5>Task History</h5>
      <div class="table-responsive">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>#</th>
              <th>Task Index</th>
              <th>Assigned At</th>
              <th>Expired At</th>
              <th>Completed At</th>
              <th>Amount</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            @forelse($tasks as $t)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td>{{ $t->task_index }}</td>
              <td>{{ $t->assigned_at ? $t->assigned_at->format('Y-m-d H:i:s') : '-' }}</td>
              <td>{{ $t->expired_at ? $t->expired_at->format('Y-m-d H:i:s') : '-' }}</td>
              <td>{{ $t->complete_at ? $t->complete_at->format('Y-m-d H:i:s') : '-' }}</td>
              <td>{{ number_format($t->task_amount,2) }} Tk</td>
              <td>
                @if($t->is_completed)
                <span class="badge bg-success">Completed</span>
                @elseif(now()->lt($t->expired_at))
                <span class="badge bg-info">In Progress</span>
                @else
                <span class="badge bg-warning text-dark">Expired</span>
                @endif
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="7" class="text-center">No tasks yet</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>
@endsection