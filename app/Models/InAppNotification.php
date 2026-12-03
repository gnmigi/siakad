<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InAppNotification extends Model
{
    protected $table = 'in_app_notifications';

    protected $fillable = [
        'user_id',
        'user_type',
        'target_role',
        'type',
        'title',
        'message',
        'url',
        'icon',
        'color',
        'data',
        'read_at',
        'read_by',
        'cleared_at',
        'cleared_by',
    ];

    protected $casts = [
        'data' => 'array',
        'read_by' => 'array',
        'cleared_by' => 'array',
        'read_at' => 'datetime',
        'cleared_at' => 'datetime',
    ];

    /**
     * Check if notification is read by the given user
     */
    public function isReadBy($userKey): bool
    {
        if ($this->read_at !== null) {
            return true;
        }

        $readBy = $this->read_by ?? [];
        return in_array((string) $userKey, array_map('strval', $readBy));
    }

    /**
     * Check if notification is cleared/dismissed by the given user
     */
    public function isClearedBy($userKey): bool
    {
        if ($this->cleared_at !== null) {
            return true;
        }

        $clearedBy = $this->cleared_by ?? [];
        return in_array((string) $userKey, array_map('strval', $clearedBy));
    }

    /**
     * Mark notification as read by user
     */
    public function markAsRead($userKey): void
    {
        if ($this->user_id !== null) {
            $this->read_at = now();
        } else {
            $readBy = $this->read_by ?? [];
            if (!in_array((string) $userKey, array_map('strval', $readBy))) {
                $readBy[] = (string) $userKey;
                $this->read_by = $readBy;
            }
        }
        $this->save();
    }

    /**
     * Mark notification as cleared/dismissed by user
     */
    public function markAsCleared($userKey): void
    {
        if ($this->user_id !== null) {
            $this->cleared_at = now();
        } else {
            $clearedBy = $this->cleared_by ?? [];
            if (!in_array((string) $userKey, array_map('strval', $clearedBy))) {
                $clearedBy[] = (string) $userKey;
                $this->cleared_by = $clearedBy;
            }
        }
        $this->save();
    }
}
