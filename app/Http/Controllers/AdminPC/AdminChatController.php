<?php

namespace App\Http\Controllers\AdminPC;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\ChatMessage;
use Illuminate\Http\Request;

class AdminChatController extends Controller
{
    /**
     * Danh sách tất cả các cuộc hội thoại
     */
    public function index()
    {
        $chats = Chat::with(['user', 'latestMessage'])
                     ->orderBy('last_message_at', 'desc')
                     ->paginate(20);

        $totalUnread = ChatMessage::where('sender', 'user')->where('is_read', false)->count();

        return view('admin_pc.chats.index', compact('chats', 'totalUnread'));
    }

    /**
     * Xem chi tiết một cuộc hội thoại & trả lời
     */
    public function show($id)
    {
        $chat = Chat::with(['user', 'messages'])->findOrFail($id);

        // Đánh dấu tất cả tin nhắn của khách là đã đọc
        ChatMessage::where('chat_id', $id)
                   ->where('sender', 'user')
                   ->where('is_read', false)
                   ->update(['is_read' => true]);

        return view('admin_pc.chats.show', compact('chat'));
    }

    /**
     * Admin gửi tin nhắn trả lời (AJAX)
     */
    public function reply(Request $request, $id)
    {
        $request->validate(['message' => 'required|string|max:1000']);

        $chat = Chat::findOrFail($id);

        $msg = ChatMessage::create([
            'chat_id' => $chat->id,
            'sender'  => 'admin',
            'message' => $request->message,
            'is_read' => false,
        ]);

        $chat->update(['last_message_at' => now()]);

        return response()->json(['success' => true, 'message' => $msg]);
    }

    /**
     * Lấy tin nhắn mới nhất (AJAX polling)
     */
    public function getMessages($id)
    {
        $chat = Chat::findOrFail($id);

        ChatMessage::where('chat_id', $id)
                   ->where('sender', 'user')
                   ->where('is_read', false)
                   ->update(['is_read' => true]);

        $messages = ChatMessage::where('chat_id', $id)
                               ->orderBy('created_at')
                               ->get(['id', 'sender', 'message', 'created_at']);

        return response()->json(['messages' => $messages]);
    }

    /**
     * Đóng cuộc hội thoại
     */
    public function close($id)
    {
        Chat::findOrFail($id)->update(['status' => 'closed']);
        return back()->with('success', 'Đã đóng cuộc hội thoại.');
    }

    /**
     * Xóa cuộc hội thoại
     */
    public function destroy($id)
    {
        Chat::findOrFail($id)->delete();
        return redirect()->route('pc_admin.chats.index')->with('success', 'Đã xóa cuộc hội thoại.');
    }

    /**
     * Số tin nhắn chưa đọc (AJAX - dùng để hiển thị badge ở sidebar)
     */
    public function unreadCount()
    {
        $count = ChatMessage::where('sender', 'user')->where('is_read', false)->count();
        return response()->json(['count' => $count]);
    }
}
