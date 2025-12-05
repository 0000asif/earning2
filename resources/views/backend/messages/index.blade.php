@extends('backend.master')

@section('maincontent')
@section('title')
    {{ env('APP_NAME') }} - Messages
@endsection

<style>
    div#messageinfo_length {
        color: red;
    }

    div#messageinfo_filter {
        color: red;
    }

    div#messageinfo_info {
        color: red;
    }

    .badge-unread {
        background: #b90b0b;
        color: #fff;
        font-size: 12px;
        padding: 5px 10px;
        border-radius: 5px;
    }
</style>

<div class="container-fluid pt-4 px-4">
    <div class="row">
        <div class="col-sm-12 col-md-12 col-xl-12">
            <div class="h-100 bg-secondary rounded p-4 pb-0">
                <div class="d-flex align-items-center justify-content-between" style="width: 50%;float:left;">
                    <h6 class="mb-0">User Messages</h6>
                </div>
            </div>
        </div>

        <div class="col-sm-12 col-md-12 col-xl-12">
            <div class="bg-secondary rounded h-100 p-4">
                <div class="data-tables">
                    <table class="table table-dark" id="messageinfo" width="100%" style="text-align: center;">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Date</th>
                                <th>UID</th>
                                <th>User Name</th>
                                <th>Email</th>
                                <th>Last Message</th>
                                <th>Unread</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                @php
                                    $lastMessage = \App\Models\Message::where('user_id', $user->id)->latest()->first();

                                    $unreadCount = \App\Models\Message::where('user_id', $user->id)
                                        ->where('sender_type', 'user')
                                        ->where('is_read', false)
                                        ->count();
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ date('d/m/Y', strtotime($user->created_at)) }}</td>
                                    <td>{{ $user->uid }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @if ($lastMessage)
                                            <small>{{ Str::limit($lastMessage->message, 50) }}</small><br>
                                            <small
                                                class="text-muted">{{ $lastMessage->created_at->diffForHumans() }}</small>
                                        @else
                                            <span class="text-muted">No messages</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($unreadCount > 0)
                                            <span class="badge badge-unread">{{ $unreadCount }} New</span>
                                        @else
                                            <span class="text-muted">None</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.messages.show', $user->id) }}"
                                            class="btn btn-primary btn-sm mt-2">
                                            <i class="bi bi-chat-left-text"></i> View
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No user messages found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#messageinfo').DataTable();
    });
</script>
@endsection
