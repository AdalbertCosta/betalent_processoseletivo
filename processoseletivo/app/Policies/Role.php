<?php

namespace App\Policies;

use App\Models\User;

class Role
{
    public static function isAdmin(?User $u): bool { return $u && $u->role === 'admin'; }
    public static function isOperator(?User $u): bool { return $u && in_array($u->role, ['admin','operator']); }
}
