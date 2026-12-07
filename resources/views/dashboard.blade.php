@php
    $user = auth()->user();

    $view = match (true) {
        $user->isAdmin() => 'admin.dashboard',
        $user->isLandlord() => 'landlord.dashboard',
        default => 'tenant.dashboard',
    };
@endphp

@include($view)
