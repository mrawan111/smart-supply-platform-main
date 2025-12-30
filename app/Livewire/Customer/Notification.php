<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class Notification extends Component
{
    public $notifications = [];
    public $unreadCount = 0;

    public function mount()
    {
        $this->loadNotifications();
    }

    public function loadNotifications()
    {
        $userId = Auth::id();
        
        // Get activities for the current user
        $this->notifications = DB::table('activities')
            ->where('user_id', $userId)
            ->whereNull('deleted_at')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($activity) {
                $data = json_decode($activity->data, true);
                return [
                    'id' => $activity->id,
                    'action' => $activity->action,
                    'description' => $activity->description,
                    'data' => $data,
                    'created_at' => $activity->created_at,
                    'icon' => $this->getIconForAction($activity->action),
                    'color' => $this->getColorForAction($activity->action),
                ];
            })
            ->toArray();

        // Count unread (you can add a 'read' column to activities table for this)
        $this->unreadCount = count($this->notifications);
    }

    public function getIconForAction($action)
    {
        return match($action) {
            'order_created' => 'shopping-bag',
            'wishlist_added' => 'heart',
            'order_updated' => 'refresh',
            'order_cancelled' => 'x-circle',
            default => 'bell',
        };
    }

    public function getColorForAction($action)
    {
        return match($action) {
            'order_created' => 'blue',
            'wishlist_added' => 'pink',
            'order_updated' => 'green',
            'order_cancelled' => 'red',
            default => 'gray',
        };
    }

    public function getTimeAgo($datetime)
    {
        $time = strtotime($datetime);
        $diff = time() - $time;
        
        if ($diff < 60) {
            return translate_inc('just_now');
        } elseif ($diff < 3600) {
            $mins = floor($diff / 60);
            return translate_inc('minutes_ago', ['count' => $mins]);
        } elseif ($diff < 86400) {
            $hours = floor($diff / 3600);
            return translate_inc('hours_ago', ['count' => $hours]);
        } elseif ($diff < 604800) {
            $days = floor($diff / 86400);
            return translate_inc('days_ago', ['count' => $days]);
        } else {
            return date('M d, Y', $time);
        }
    }

    public function markAsRead($notificationId)
    {
        // Add logic to mark notification as read
        // You'll need to add a 'read_at' column to activities table
        DB::table('activities')
            ->where('id', $notificationId)
            ->update(['updated_at' => now()]);
        
        $this->loadNotifications();
    }

    public function markAllAsRead()
    {
        $userId = Auth::id();
        
        DB::table('activities')
            ->where('user_id', $userId)
            ->whereNull('deleted_at')
            ->update(['updated_at' => now()]);
        
        $this->loadNotifications();
    }

    public function render()
    {
        return view('livewire.customer.notification')
            ->layout('components.layouts.customer');
    }
}