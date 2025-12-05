<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{

    // 🧭 USER: view inbox with admin
    public function userInbox()
    {
        $user = Auth::guard('web')->user();

        $messages = Message::where('user_id', $user->id)
            ->orderBy('created_at', 'asc')
            ->get();

        return view('frontend.inbox', compact('messages'));
    }

    // 📨 USER: send message to admin
    public function userSend(Request $request)
    {
        $request->validate(['message' => 'required|string|max:1000']);

        $admin = Admin::first();

        Message::create([
            'user_id' => Auth::guard('web')->id(),
            'admin_id' => $admin->id,
            'sender_type' => 'user',
            'message' => $request->message,
        ]);

        return back()->with('success', 'Message sent successfully!');
    }

    // 🧭 ADMIN: show all users who messaged
    public function adminInbox()
    {
        $users = Message::select('user_id')
            ->distinct()
            ->with('user')
            ->get()
            ->pluck('user');

        return view('backend.messages.index', compact('users'));
    }

    // 💬 ADMIN: view chat with one user
    public function adminShow($userId)
    {
        $messages = Message::where('user_id', $userId)
            ->orderBy('created_at', 'asc')
            ->get();

        // mark unread user messages as read
        Message::where('user_id', $userId)
            ->where('sender_type', 'user')
            ->update(['is_read' => true]);

        $user = User::findOrFail($userId);

        return view('backend.messages.show', compact('messages', 'user'));
    }

    // 📨 ADMIN: reply to user
    public function adminReply(Request $request, $userId)
    {
        $request->validate(['message' => 'required|string|max:1000']);

        Message::create([
            'user_id' => $userId,
            'admin_id' => Auth::guard('admin')->id(),
            'sender_type' => 'admin',
            'message' => $request->message,
        ]);

        return back()->with('success', 'Reply sent successfully!');
    }
}
