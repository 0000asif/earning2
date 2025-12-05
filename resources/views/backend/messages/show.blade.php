@extends('backend.master')

@section('maincontent')
@section('title')
{{ env('APP_NAME') }} - Messages with {{ $user->name }} #{{ $user->uid }}
@endsection

<style>
  .chat-container {
    background: #1f1f1f;
    border-radius: 10px;
    padding: 20px;
    height: 70vh;
    overflow-y: auto;
  }

  .message {
    margin-bottom: 15px;
    padding: 10px 15px;
    border-radius: 10px;
    max-width: 70%;
    word-wrap: break-word;
  }

  .message.user {
    background: #2c2c2c;
    color: #f1f1f1;
    margin-right: auto;
  }

  .message.admin {
    background: #790707;
    color: #fff;
    margin-left: auto;
    text-align: right;
  }

  .chat-input {
    background: #2b2b2b;
    border: none;
    color: #fff;
    padding: 10px;
    border-radius: 8px;
    width: 100%;
  }

  .send-btn {
    background: #790707;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
  }

  .send-btn:hover {
    background: #a30b0b;
  }

  .timestamp {
    font-size: 11px;
    color: #aaa;
    margin-top: 5px;
  }
</style>

<div class="container-fluid pt-4 px-4">
  <div class="bg-secondary rounded p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h6 class="mb-0">Conversation with {{ $user->name }} #{{ $user->uid }}</h6>
      <a href="{{ route('admin.messages.index') }}" class="btn btn-dark btn-sm" style="color:red">
        ← Back to Inbox
      </a>
    </div>

    <div class="chat-container" id="chatBox">
      @forelse ($messages as $msg)
      <div class="message {{ $msg->sender_type === 'admin' ? 'admin' : 'user' }}">
        {{ $msg->message }}
        <div class="timestamp">
          {{ $msg->created_at->format('d M, h:i A') }}
        </div>
      </div>
      @empty
      <p class="text-center text-muted">No messages yet.</p>
      @endforelse
    </div>

    <form action="{{ route('admin.messages.reply', $user->id) }}" method="POST" class="mt-3">
      @csrf
      <div class="d-flex">
        <input type="text" name="message" class="chat-input" placeholder="Type your message..." required>
        <button type="submit" class="send-btn ms-2">
          <i class="bi bi-send"></i> Send
        </button>
      </div>
    </form>
  </div>
</div>

<script>
  // Scroll to bottom on load
    const chatBox = document.getElementById('chatBox');
    chatBox.scrollTop = chatBox.scrollHeight;
</script>

@endsection