<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class ChatController extends Controller
{
    private function ensureTablesExist()
    {
        if (!Schema::hasTable('chats')) {
            Schema::create('chats', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('guest_name')->nullable();
                $table->string('guest_email')->nullable();
                $table->string('session_id')->nullable();
                $table->enum('status', ['open', 'closed'])->default('open');
                $table->timestamp('last_message_at')->nullable();
                $table->timestamps();
            });
        }
        if (!Schema::hasTable('chat_messages')) {
            Schema::create('chat_messages', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('chat_id');
                $table->string('sender')->default('user');
                $table->text('message');
                $table->boolean('is_read')->default(false);
                $table->timestamps();
            });
        }
    }

    /**
     * Lấy hoặc tạo phiên chat cho người dùng hiện tại
     */
    private function getOrCreateChat(Request $request)
    {
        if (Auth::check()) {
            $chat = Chat::where('user_id', Auth::id())
                        ->where('status', 'open')
                        ->latest()
                        ->first();
            if (!$chat) {
                $chat = Chat::create([
                    'user_id' => Auth::id(),
                    'status' => 'open',
                    'last_message_at' => now(),
                ]);
            }
        } else {
            $sessionId = $request->session()->getId();
            $chat = Chat::where('session_id', $sessionId)
                        ->where('status', 'open')
                        ->latest()
                        ->first();
            if (!$chat) {
                $chat = Chat::create([
                    'session_id' => $sessionId,
                    'guest_name' => $request->session()->get('chat_guest_name', 'Khách vãng lai'),
                    'status' => 'open',
                    'last_message_at' => now(),
                ]);
            }
        }
        return $chat;
    }
    
    /**
     * Hiển thị giao diện trang chat chuyên dụng (Messenger like)
     */
    public function index(Request $request)
    {
        $this->ensureTablesExist();
        $chat = $this->getOrCreateChat($request);
        return view('pc_store.chat.messenger', compact('chat'));
    }

    /**
     * Lấy danh sách tin nhắn (AJAX polling)
     */
    public function getMessages(Request $request)
    {
        $this->ensureTablesExist();
        $chat = $this->getOrCreateChat($request);

        // Đánh dấu tin nhắn admin là đã đọc
        ChatMessage::where('chat_id', $chat->id)
                   ->where('sender', 'admin')
                   ->where('is_read', false)
                   ->update(['is_read' => true]);

        $messages = ChatMessage::where('chat_id', $chat->id)
                               ->orderBy('created_at')
                               ->get(['id', 'sender', 'message', 'created_at']);

        return response()->json([
            'chat_id' => $chat->id,
            'messages' => $messages,
        ]);
    }

    /**
     * Gửi tin nhắn từ phía khách hàng
     */
    public function sendMessage(Request $request)
    {
        $this->ensureTablesExist();
        $request->validate(['message' => 'required|string|max:1000']);

        // Lưu tên khách nếu có
        if (!Auth::check() && $request->filled('guest_name')) {
            $request->session()->put('chat_guest_name', $request->guest_name);
        }

        $chat = $this->getOrCreateChat($request);

        // Cập nhật tên khách nếu chưa có
        if (!$chat->user_id && !$chat->guest_name && $request->filled('guest_name')) {
            $chat->update(['guest_name' => $request->guest_name]);
        }

        $msg = ChatMessage::create([
            'chat_id' => $chat->id,
            'sender'  => 'user',
            'message' => $request->message,
            'is_read' => false,
        ]);

        $chat->update(['last_message_at' => now()]);

        return response()->json(['success' => true, 'message' => $msg]);
    }

    /**
     * Kiểm tra có tin nhắn mới từ Admin không
     */
    public function checkNew(Request $request)
    {
        $this->ensureTablesExist();
        $chat = $this->getOrCreateChat($request);
        $count = ChatMessage::where('chat_id', $chat->id)
                            ->where('sender', 'admin')
                            ->where('is_read', false)
                            ->count();
        return response()->json(['new_count' => $count]);
    }
}
