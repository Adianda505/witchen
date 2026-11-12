<?php

namespace App\Http\Controllers;

use App\Models\ChatRoom;
use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function pelangganChat()
    {
        $user = Auth::user();

        $room = ChatRoom::firstOrCreate([
            'pelanggan_id' => $user->id,
        ]);

        $messages = $room->messages()
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('pelanggan.chat.index', compact('room', 'messages'));
    }

    public function adminIndex()
    {
        $rooms = ChatRoom::with(['pelanggan', 'latestMessage'])
            ->latest()
            ->get();

        return view('admin.chat.index', compact('rooms'));
    }

    public function adminShow(ChatRoom $room)
    {
        $messages = $room->messages()
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('admin.chat.show', compact('room', 'messages'));
    }

    public function store(Request $request, ChatRoom $room)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        ChatMessage::create([
            'chat_room_id' => $room->id,
            'sender_id' => Auth::id(),
            'message' => $request->message,
        ]);

        return back();
    }
}