@extends('webview.master')

@section('maincontent')
<style>
  .chat-card {
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
    overflow: hidden;
  }

  .chat-header {
    background: #4e73df;
    color: #fff;
    padding: 15px 20px;
    font-weight: 600;
    font-size: 18px;
    border-bottom: 1px solid #ddd;
  }

  .chat-body {
    background: #f8f9fc;
    max-height: 450px;
    overflow-y: auto;
    padding: 20px;
  }

  .message {
    margin-bottom: 15px;
    display: flex;
    flex-direction: column;
    max-width: 80%;
  }

  .message.user {
    align-self: flex-end;
  }

  .message.admin {
    align-self: flex-start;
  }

  .bubble {
    border-radius: 15px;
    padding: 10px 15px;
    word-wrap: break-word;
  }

  .bubble.user {
    background-color: #4e73df;
    color: white;
    border-bottom-right-radius: 0;
  }

  .bubble.admin {
    background-color: #e0e0e0;
    color: #333;
    border-bottom-left-radius: 0;
  }

  .timestamp {
    font-size: 12px;
    color: #888;
    margin-top: 3px;
  }

  .chat-footer {
    background: #fff;
    border-top: 1px solid #ddd;
    padding: 15px;
  }

  textarea.form-control {
    resize: none;
  }

  .send-btn {
    background-color: #4e73df;
    border: none;
    color: #fff;
    padding: 10px 25px;
    border-radius: 8px;
    transition: background 0.3s;
  }

  .send-btn:hover {
    background-color: #375ab8;
  }

  /* Scrollbar styling */
  .chat-body::-webkit-scrollbar {
    width: 8px;
  }

  .chat-body::-webkit-scrollbar-thumb {
    background-color: #ccc;
    border-radius: 4px;
  }

  @media (max-width: 768px) {
    .message {
      max-width: 100%;
    }
  }
</style>

<div class="outer-top-xs outer-bottom-xs">
  <div class="container py-4">
    <div class="row justify-content-center">
      @include('auth.sidebar')

      <div class="col-md-9">
        <div class="chat-card">
          <div class="chat-header">
            <i class="bi bi-chat-dots-fill"></i> Conversation with Admin
          </div>

          <div class="chat-body" id="chatBox">
            @forelse($messages as $msg)
            <div class="message {{ $msg->sender_type == 'user' ? 'user' : 'admin' }}">
              <div class="bubble {{ $msg->sender_type == 'user' ? 'user' : 'admin' }}">
                {{ $msg->message }}
              </div>
              <span class="timestamp">{{ $msg->created_at->diffForHumans() }}</span>
            </div>
            @empty
            <p class="text-center text-muted mt-3">No messages yet. Start the conversation below 👇</p>
            @endforelse
          </div>

          <div class="chat-footer">
            <form action="{{ route('user.message.send') }}" method="POST">
              @csrf
              <div class="input-group">
                <textarea class="form-control" rows="2" name="message" placeholder="Type your message..."
                  required></textarea>
                <button type="submit" class="send-btn ms-2">
                  <i class="bi bi-send-fill"></i> Send
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  // Auto-scroll to bottom on load
  const chatBox = document.getElementById('chatBox');
  chatBox.scrollTop = chatBox.scrollHeight;
</script>
@endsection