<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortalNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'message',
        'action_url',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function sendToUser(User $user, string $title, string $message, ?string $actionUrl = null): self
    {
        return self::create([
            'user_id' => $user->id,
            'title' => $title,
            'message' => $message,
            'action_url' => $actionUrl,
        ]);
    }

    public static function sendToRole(string $role, string $title, string $message, ?string $actionUrl = null): void
    {
        User::query()
            ->where('role', $role)
            ->orWhere(fn ($query) => $role === User::ROLE_ADMIN ? $query->where('is_admin', true) : $query->whereRaw('1 = 0'))
            ->get()
            ->each(fn (User $user) => self::sendToUser($user, $title, $message, $actionUrl));
    }
}
