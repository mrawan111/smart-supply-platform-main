<?php

namespace App\Livewire\Customer\Partials;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class Notifications extends Component
{
    public $notifications = [];
    public $unreadCount = 0;

    protected $listeners = ['refreshNotifications' => 'loadNotifications'];

    public function mount()
    {
        $this->loadNotifications();
    }

    public function loadNotifications()
    {
        if (!Auth::check()) {
            return;
        }

        $userId = Auth::id();
        
        // Get latest 5 notifications for dropdown
        $activities = DB::table('activities')
            ->where('user_id', $userId)
            ->whereNull('deleted_at')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $this->notifications = $activities->map(function ($activity) {
            $data = json_decode($activity->data, true);
            return [
                'id' => $activity->id,
                'action' => $activity->action,
                'description' => $activity->description,
                'data' => $data,
                'created_at' => $activity->created_at,
                'time_ago' => $this->getTimeAgo($activity->created_at),
                'icon_type' => $this->getIconType($activity->action),
                'icon_color' => $this->getIconColor($activity->action),
                'bg_color' => $this->getBgColor($activity->action),
                'title' => $this->getTitle($activity->action),
            ];
        })->toArray();

        // Count total unread notifications
        $this->unreadCount = DB::table('activities')
            ->where('user_id', $userId)
            ->whereNull('deleted_at')
            ->count();
    }

    private function getTimeAgo($datetime)
    {
        $time = strtotime($datetime);
        $diff = time() - $time;
        
        if ($diff < 60) {
            return translate_inc('just_now');
        } elseif ($diff < 3600) {
            $mins = floor($diff / 60);
            return $mins == 1 ? translate_inc('hour_ago') : translate_inc('minutes_ago', ['count' => $mins]);
        } elseif ($diff < 86400) {
            $hours = floor($diff / 3600);
            return $hours == 1 ? translate_inc('hour_ago') : translate_inc('hours_ago', ['count' => $hours]);
        } elseif ($diff < 604800) {
            $days = floor($diff / 86400);
            return $days == 1 ? translate_inc('day_ago') : translate_inc('days_ago', ['count' => $days]);
        } else {
            return date('M d, Y', $time);
        }
    }

    private function getIconType($action)
    {
        return match($action) {
            'order_created' => 'shopping-bag',
            'order_updated' => 'refresh',
            'order_cancelled' => 'x-circle',
            'wishlist_added' => 'heart',
            'payment_completed' => 'check',
            default => 'bell',
        };
    }

    private function getIconColor($action)
    {
        return match($action) {
            'order_created' => 'text-blue-600',
            'order_updated' => 'text-green-600',
            'order_cancelled' => 'text-red-600',
            'wishlist_added' => 'text-pink-600',
            'payment_completed' => 'text-green-600',
            default => 'text-gray-600',
        };
    }

    private function getBgColor($action)
    {
        return match($action) {
            'order_created' => 'bg-blue-100',
            'order_updated' => 'bg-green-100',
            'order_cancelled' => 'bg-red-100',
            'wishlist_added' => 'bg-pink-100',
            'payment_completed' => 'bg-green-100',
            default => 'bg-gray-100',
        };
    }

    private function getTitle($action)
    {
        return match($action) {
            'order_created' => translate_inc('order_created'),
            'order_updated' => translate_inc('order_updated'),
            'order_cancelled' => translate_inc('order_cancelled'),
            'wishlist_added' => translate_inc('wishlist_added'),
            'payment_completed' => translate_inc('payment_completed'),
            default => ucfirst(str_replace('_', ' ', $action)),
        };
    }

    public function render()
    {
        return view('livewire.customer.partials.notifications');
    }
}