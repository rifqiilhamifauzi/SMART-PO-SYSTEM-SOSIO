<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Store;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ChatController extends Controller
{
    public function index(Request $request): Response
    {
        $userId = $request->user()->id;

        $conversations = Conversation::where('buyer_id', $userId)
            ->orWhere('seller_id', $userId)
            ->with(['store.campusLocation', 'buyer', 'seller'])
            ->orderByDesc('last_message_at')
            ->get()
            ->map(function ($conv) use ($userId) {
                $conv->unread_count = $conv->unreadCountFor($userId);
                return $conv;
            });

        return Inertia::render('Chat/Index', [
            'conversations' => $conversations,
            'activeConversation' => null,
        ]);
    }

    public function start(Request $request, Store $store): RedirectResponse
    {
        $user = $request->user();

        // Cannot chat with your own store
        if ($store->user_id === $user->id) {
            return back()->with('warning', 'Anda tidak dapat memulai percakapan dengan toko milik Anda sendiri.');
        }

        $conversation = Conversation::firstOrCreate(
            [
                'store_id' => $store->id,
                'buyer_id' => $user->id,
            ],
            [
                'seller_id' => $store->user_id,
                'last_message' => null,
                'last_message_at' => now(),
            ]
        );

        return redirect()->route('chat.show', $conversation->id);
    }

    public function show(Request $request, Conversation $conversation): Response
    {
        $user = $request->user();

        // Authorization check
        if ($conversation->buyer_id !== $user->id && $conversation->seller_id !== $user->id && !$user->isAdmin()) {
            abort(403, 'Anda tidak memiliki hak akses ke percakapan ini.');
        }

        // Mark incoming messages as read
        Message::where('conversation_id', $conversation->id)
            ->where('sender_id', '!=', $user->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        $conversation->load(['store.campusLocation', 'buyer', 'seller']);

        $messages = $conversation->messages()
            ->with('sender')
            ->get();

        $allConversations = Conversation::where('buyer_id', $user->id)
            ->orWhere('seller_id', $user->id)
            ->with(['store.campusLocation', 'buyer', 'seller'])
            ->orderByDesc('last_message_at')
            ->get()
            ->map(function ($conv) use ($user) {
                $conv->unread_count = $conv->unreadCountFor($user->id);
                return $conv;
            });

        return Inertia::render('Chat/Index', [
            'conversations' => $allConversations,
            'activeConversation' => $conversation,
            'messages' => $messages,
        ]);
    }

    public function sendMessage(Request $request, Conversation $conversation): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        if ($conversation->buyer_id !== $user->id && $conversation->seller_id !== $user->id && !$user->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $user->id,
            'message' => $validated['message'],
            'is_read' => false,
        ]);

        $conversation->update([
            'last_message' => $validated['message'],
            'last_message_at' => now(),
        ]);

        // Notify recipient
        $recipientId = ($conversation->buyer_id === $user->id) ? $conversation->seller_id : $conversation->buyer_id;
        AppNotification::create([
            'user_id' => $recipientId,
            'title' => 'Pesan Baru Masuk',
            'message' => "{$user->name}: " . substr($validated['message'], 0, 80) . (strlen($validated['message']) > 80 ? '...' : ''),
            'link' => "/chat/{$conversation->id}",
            'type' => 'chat',
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message->load('sender'),
            ]);
        }

        return back();
    }

    public function poll(Request $request, Conversation $conversation): JsonResponse
    {
        $user = $request->user();

        if ($conversation->buyer_id !== $user->id && $conversation->seller_id !== $user->id && !$user->isAdmin()) {
            abort(403);
        }

        $afterId = $request->query('after_id', 0);

        $newMessages = $conversation->messages()
            ->where('id', '>', $afterId)
            ->with('sender')
            ->get();

        // Mark as read if user is recipient
        Message::where('conversation_id', $conversation->id)
            ->where('id', '>', $afterId)
            ->where('sender_id', '!=', $user->id)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return response()->json([
            'messages' => $newMessages,
        ]);
    }
}

