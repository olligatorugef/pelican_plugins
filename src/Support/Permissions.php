<?php

namespace Xolli\SystemStatusMonitor\Support;

use App\Models\Role;
use App\Models\User;

/**
 * Admin role permission of the plugin, in Admin → Roles next to the panel's own.
 * Root admins always have it. Node cards also need the panel's "View list" node permission.
 */
final class Permissions
{
    public const MODEL = 'systemStatus';

    public const VIEW = 'view systemStatus';

    public static function register(): void
    {
        Role::registerCustomPermissions([self::MODEL => ['view']]);
        Role::registerCustomModelIcon(self::MODEL, 'tabler-cpu');
    }

    public static function canView(?User $user): bool
    {
        return $user !== null && $user->can(self::VIEW);
    }

    public static function canViewNodes(?User $user): bool
    {
        return self::canView($user) && $user->can('viewList node');
    }
}
