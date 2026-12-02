<?php

namespace App\Support;

use App\Models\Notice;
use App\Models\User;

class Notify
{
    /** إشعار داخل المنصة لمستخدم أو أكثر */
    public static function send(User|iterable|null $users, string $title, ?string $body = null, ?string $link = null): void
    {
        foreach ($users instanceof User ? [$users] : ($users ?? []) as $user) {
            if ($user) {
                Notice::create(['user_id' => $user->id, 'title' => $title, 'body' => $body, 'link' => $link]);
            }
        }
    }

    public static function admins(string $title, ?string $body = null, ?string $link = null): void
    {
        self::send(User::where('role', 'admin')->get(), $title, $body, $link);
    }
}
