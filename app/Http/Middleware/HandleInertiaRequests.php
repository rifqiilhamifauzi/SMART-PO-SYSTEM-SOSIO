<?php

namespace App\Http\Middleware;

use App\Models\Conversation;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();
        $userData = null;
        $cartCount = 0;
        $unreadNotificationsCount = 0;
        $unreadMessagesCount = 0;

        if ($user) {
            $user->load('store');
            $userData = [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'avatar' => $user->avatar,
                'role' => $user->role,
                'nim' => $user->nim,
                'major' => $user->major,
                'is_admin' => $user->isSuperAdmin(),
                'is_super_admin' => $user->isSuperAdmin(),
                'is_seller' => $user->isSeller(),
                'is_seller_store' => $user->isSellerStore(),
                'is_seller_student' => $user->isSellerStudent(),
                'is_user' => $user->isUser(),
                'is_active' => $user->isActive(),
                'has_pending_application' => $user->sellerApplications()->where('status', 'pending')->exists(),
                'store' => $user->store,
            ];

            if ($user->cart) {
                $cartCount = $user->cart->totalItems();
            }

            $unreadNotificationsCount = $user->appNotifications()->where('is_read', false)->count();

            // Total unread messages
            $unreadMessagesCount = \App\Models\Message::whereHas('conversation', function ($q) use ($user) {
                $q->where('buyer_id', $user->id)->orWhere('seller_id', $user->id);
            })->where('sender_id', '!=', $user->id)
              ->where('is_read', false)
              ->count();
        }

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $userData,
            ],
            'cartCount' => $cartCount,
            'unreadNotificationsCount' => $unreadNotificationsCount,
            'unreadMessagesCount' => $unreadMessagesCount,
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'info' => fn () => $request->session()->get('info'),
                'warning' => fn () => $request->session()->get('warning'),
            ],
        ];
    }
}
