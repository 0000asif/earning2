@extends('webview.master')

@section('title', 'Task')

@section('maincontent')

@php
// normalize both variable names
$task = $task ?? $activeTask ?? null;
@endphp

@if(!$task)
<div class="alert alert-danger text-center my-5">Task not found or already expired.</div>
@else

<div class="container py-5">
  <div class="card mx-auto" style="max-width:720px;">
    <div class="card-body text-center">
      <h4>Task #{{ $task->task_index }} for {{ $purchase->package->name }}</h4>
      <p>Stay on this page for <strong>5 minutes</strong>. After 5 minutes your task will complete and you get
        <strong>{{ number_format($task->task_amount,2) }} Tk</strong>.
      </p>

      <div class="display-4 my-3" id="timer">05:00</div>
      <div id="visibleMsg" class="mb-2 text-muted">Page must remain visible while timer runs.</div>

      <div id="controls" class="mt-3">
        <button id="completeBtn" class="btn btn-success" disabled>Complete (will auto-enable after 5 min)</button>
      </div>

      <div id="status" class="mt-3"></div>
      <div class="mt-2"><small>Assigned at: {{ $task->assigned_at->format('Y-m-d H:i:s') }} / Expires at: {{
          $task->expired_at->format('Y-m-d H:i:s') }}</small></div>
    </div>
  </div>
</div>



<script>
  (function(){
  // server-provided times
  const expiresAt = new Date("{{ $task->expired_at->toDateTimeString() }}");
  const assignedAt = new Date("{{ $task->assigned_at->toDateTimeString() }}");
  const taskId = {{ $task->id }};
  const completeBtn = document.getElementById('completeBtn');
  const timerEl = document.getElementById('timer');
  const statusEl = document.getElementById('status');
  const visibleMsg = document.getElementById('visibleMsg');

  // required visible seconds
  const REQUIRED_VISIBLE_SECONDS = 5*60; // 300
  let visibleSeconds = 0;
  let localStart = Date.now();
  let lastVisibilityChange = Date.now();
  let isVisible = !document.hidden;

  // update timer by remaining seconds to server expiry
  function serverSecondsLeft() {
    return Math.max(0, Math.floor((expiresAt - new Date())/1000));
  }

  // countdown displayed: show min of serverSecondsLeft and remaining required visible seconds
  function updateDisplay() {
    const serverLeft = serverSecondsLeft();
    const visibleLeft = Math.max(0, REQUIRED_VISIBLE_SECONDS - visibleSeconds);
    // show the larger of visibleLeft and serverLeft? We show timer towards 5 minutes, but if server expiry sooner hide.
    // We'll show both: main is visibleLeft, and small note for server expiry
    const m = Math.floor(visibleLeft / 60).toString().padStart(2,'0');
    const s = (visibleLeft % 60).toString().padStart(2,'0');
    timerEl.textContent = `${m}:${s}`;
    if (serverLeft <= 0) {
      statusEl.innerHTML = '<span class="text-danger">Task expired on server. You cannot complete it.</span>';
      completeBtn.disabled = true;
      visibleMsg.innerText = 'Task expired.';
    } else {
      visibleMsg.innerText = `You must keep this page visible for ${Math.ceil(visibleLeft/60)} minutes. Server task expiry in ${Math.ceil(serverLeft/60)} minutes.`;
    }
  }

  // visibility handling
  document.addEventListener('visibilitychange', function() {
    if (!document.hidden) {
      // resumed
      lastVisibilityChange = Date.now();
      isVisible = true;
    } else {
      // hidden -> accumulate visible time interval
      if (isVisible) {
        const now = Date.now();
        const elapsed = Math.floor((now - lastVisibilityChange)/1000);
        visibleSeconds += Math.max(0, elapsed);
      }
      isVisible = false;
      lastVisibilityChange = Date.now();
    }
    updateDisplay();
  });

  // interval to update every 1s
  const tick = setInterval(() => {
    // accumulate visible seconds if currently visible
    if (!document.hidden) {
      const now = Date.now();
      const elapsed = Math.floor((now - lastVisibilityChange)/1000);
      if (elapsed >= 1) {
        visibleSeconds += elapsed;
        lastVisibilityChange = now;
      }
    }
    updateDisplay();

    // Enable completeBtn only if visibleSeconds >= required AND server hasn't expired
    if (visibleSeconds >= REQUIRED_VISIBLE_SECONDS && serverSecondsLeft() > 0) {
      completeBtn.disabled = false;
      statusEl.innerHTML = '<span class="text-success">You satisfied the 5-minute visible time. You may complete the task now.</span>';
      // Optionally auto-submit:
      // autoComplete();
    } else {
      completeBtn.disabled = true;
    }

    // If server expiry happens, stop
    if (serverSecondsLeft() <= 0) {
      clearInterval(tick);
      completeBtn.disabled = true;
      statusEl.innerHTML = '<span class="text-danger">Task expired.</span>';
    }

  }, 1000);

  // click handler: call server complete
  completeBtn.addEventListener('click', function() {
    completeBtn.disabled = true;
    statusEl.innerHTML = 'Completing...';
    fetch("{{ url('/user/task/complete') }}/" + taskId, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Accept': 'application/json',
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({})
    }).then(async resp => {
      const data = await resp.json();
      if (!resp.ok) {
        statusEl.innerHTML = `<span class="text-danger">${data.error || data.message || 'Could not complete.'}</span>`;
        // allow retry if not expired
        if (resp.status !== 422) completeBtn.disabled = false;
      } else {
        statusEl.innerHTML = `<span class="text-success">${data.message || 'Task completed.'}</span>`;
        // redirect back to package details after short delay
        setTimeout(() => window.location.href = "{{ route('user.package.details', ['id' => Crypt::encrypt($purchase->id)]) }}", 1200);
        setTimeout(() => window.location.href = "{{ route('user.package.details', ['id' => Crypt::encrypt($purchase->id)]) }}", 1200);
      }
    }).catch(err => {
      statusEl.innerHTML = '<span class="text-danger">Network error.</span>';
      completeBtn.disabled = false;
    });
  });
})();
</script>
@endif
@endsection