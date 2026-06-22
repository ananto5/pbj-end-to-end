<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class NotificationService
{
    public function getUserNotifications(int $userId, bool $unreadOnly = false, int $perPage = 20)
    {
        $query = Notification::where('user_id', $userId);

        if ($unreadOnly) {
            $query->where('is_read', false);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function create(int $userId, string $type, string $title, string $message, ?string $actionUrl = null): Notification
    {
        return Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'action_url' => $actionUrl,
            'is_read' => false,
        ]);
    }

    public function createForMultipleUsers(array $userIds, string $type, string $title, string $message, ?string $actionUrl = null): void
    {
        $now = now();
        $records = array_map(fn($userId) => [
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'action_url' => $actionUrl,
            'is_read' => false,
            'created_at' => $now,
            'updated_at' => $now,
        ], $userIds);

        Notification::insert($records);
    }

    public function createForRole(string $role, string $type, string $title, string $message, ?string $actionUrl = null): void
    {
        $userIds = User::whereHas('roles', function ($q) use ($role) {
            $q->where('name', $role);
        })->pluck('id')->toArray();

        $this->createForMultipleUsers($userIds, $type, $title, $message, $actionUrl);
    }

    public function markAsRead(Notification $notification): Notification
    {
        $notification->markAsRead();
        return $notification->fresh();
    }

    public function markAllAsRead(int $userId): int
    {
        return Notification::where('user_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);
    }

    public function getUnreadCount(int $userId): int
    {
        return Notification::where('user_id', $userId)
            ->where('is_read', false)
            ->count();
    }

    public function getUnreadSummary(int $userId): array
    {
        $unread = Notification::where('user_id', $userId)
            ->where('is_read', false)
            ->get();

        return [
            'total_unread' => $unread->count(),
            'by_type' => $unread->groupBy('type')->map(fn($group) => $group->count())->toArray(),
        ];
    }

    public function delete(Notification $notification): void
    {
        $notification->delete();
    }

    public function clearAll(int $userId): int
    {
        return Notification::where('user_id', $userId)->delete();
    }

    public function clearOlderThan(int $days): int
    {
        return Notification::where('created_at', '<', now()->subDays($days))->delete();
    }
}
