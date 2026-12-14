<?php

namespace App\Enums;

enum UserRole: string
{
    case User = 'user';
    case Staff = 'staff';

    /**
     * Get the name of the route to show after login.
     */
    public function homeRouteName(): string
    {
        return match ($this) {
            self::User => 'mypage',
            self::Staff => 'staff.dashboard',
        };
    }
}
