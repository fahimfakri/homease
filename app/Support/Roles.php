<?php

namespace App\Support;

class Roles
{
    public const TENANT = 'tenant';

    public const LANDLORD = 'landlord';

    public const ADMIN = 'admin';

    public const ALL = [self::TENANT, self::LANDLORD, self::ADMIN];

    /**
     * Registerable roles (admin can never self-register).
     */
    public const REGISTERABLE = [self::TENANT, self::LANDLORD];

    /**
     * Dashboard route name for each role.
     */
    public const DASHBOARD_ROUTES = [
        self::TENANT => 'tenant.dashboard',
        self::LANDLORD => 'landlord.dashboard',
        self::ADMIN => 'admin.dashboard',
    ];

    public static function dashboardRoute(?string $role): ?string
    {
        return self::DASHBOARD_ROUTES[$role] ?? null;
    }
}
