<?php

namespace App\Http\Controllers;

use App\Models\ChatConversation;
use App\Models\Merchant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    private function accessible(ChatConversation $conversation): bool
    {
        $userId = (int) Auth::id();
        return (int) $conversation->customer_id === $userId
            || (int) optional($conversation->merchant)->user_id === $userId;
    }

    public function merchants()
    {
        return Merchant::query()
            ->where('status', 'active')
            ->whereNotNull('user_id')
            ->where('user_id', '!=', Auth::id())
            ->orderBy('merchant_name')
            ->get(['id', 'merchant_name'])
            ->map(fn ($merchant) => ['id' => $merchant->id, 'name' => $merchant->merchant_name]);
    }

    public function conversations()
    {
        $userId = Auth::id();
        $items = ChatConversation::with(['merchant:id,merchant_name,user_id', 'customer:id,name', 'messages' => fn ($q) => $q->latest()->limit(1)])
            ->where(function ($q) use ($userId) {
                $q->where('customer_id', $userId)
                  ->orWhereHas('merchant', fn ($m) => $m->where('user_id', $userId));
            })
            ->orderByDesc('last_message_at')
            ->get();

        return $items->map(function ($conversation) use ($userId) {
            $isOwner = (int) $conversation->merchant->user_id === (int) $userId;
            return [
                'id' => $conversation->id,
                'title' => $conversation->merchant->merchant_name . ' · ' . ($isOwner ? $conversation->customer->name : 'Chat dengan merchant'),
                'last_message' => optional($conversation->messages->first())->body ?? 'Mulai percakapan',
            ];
        });
    }

    public function start(Request $request)
    {
        $data = $request->validate(['merchant_id' => 'required|integer|exists:merchants,id']);
        $merchant = Merchant::where('status', 'active')->findOrFail($data['merchant_id']);
        abort_if((int) $merchant->user_id === (int) Auth::id(), 422, 'Kamu tidak dapat memulai chat dengan toko sendiri.');
        abort_if(!$merchant->user_id, 422, 'Merchant ini belum memiliki akun pemilik.');

        $conversation = ChatConversation::firstOrCreate([
            'merchant_id' => $merchant->id,
            'customer_id' => Auth::id(),
        ]);

        return response()->json(['id' => $conversation->id, 'title' => $merchant->merchant_name]);
    }

    public function messages(ChatConversation $conversation)
    {
        abort_unless($this->accessible($conversation), 403);
        $conversation->messages()->where('sender_id', '!=', Auth::id())->whereNull('read_at')->update(['read_at' => now()]);

        return $conversation->messages()->with('sender:id,name')->oldest()->get()->map(fn ($message) => [
            'id' => $message->id,
            'sender_id' => $message->sender_id,
            'sender' => $message->sender->name,
            'body' => $message->body,
            'created_at' => $message->created_at->format('H:i'),
        ]);
    }

    public function send(Request $request, ChatConversation $conversation)
    {
        abort_unless($this->accessible($conversation), 403);
        $data = $request->validate(['body' => 'required|string|max:2000']);
        $message = $conversation->messages()->create([
            'sender_id' => Auth::id(),
            'body' => $data['body'],
        ]);
        $conversation->update(['last_message_at' => now()]);

        return response()->json(['id' => $message->id, 'body' => $message->body, 'sender_id' => $message->sender_id, 'created_at' => $message->created_at->format('H:i')], 201);
    }
}
