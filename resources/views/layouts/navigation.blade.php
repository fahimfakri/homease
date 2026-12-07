@php
    use App\Models\ListingReport;
    use App\Models\Property;
    use App\Models\RentalRequest;

    $user = auth()->user();
    $listingsToVerifyCount = 0;
    $openReportsCount = 0;
    $pendingRequestsCount = 0;

    if ($user?->isAdmin()) {
        $listingsToVerifyCount = Property::where('is_verified', false)->count();
        $openReportsCount = ListingReport::where('status', ListingReport::STATUSES[0])->count();
    } elseif ($user?->isLandlord()) {
        $pendingRequestsCount = RentalRequest::whereHas('property', fn ($query) => $query->where('landlord_id', $user->id))
            ->where('status', RentalRequest::STATUSES[0])
            ->count();
    }
@endphp

<nav x-data="{ open: false }" class="bg-brand-navy/95 backdrop-blur-md sticky top-0 z-40 shadow-lg shadow-brand-navy/20">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ $user ? route(App\Support\Roles::dashboardRoute($user->role)) : route('home') }}" class="flex items-center gap-2">
                        <svg class="w-8 h-8 text-brand-teal-light" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.95-8.25c.46-.42 1.14-.42 1.6 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75" />
                        </svg>
                        <span class="text-xl font-extrabold text-white">{{ config('app.name', 'HomeEase') }}</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-1 sm:-my-px sm:ms-8 sm:flex sm:items-center h-16">
                    <x-nav-link :href="route('properties.index')" :active="request()->routeIs('properties.index')" icon="search">
                        {{ __('Find a home') }}
                    </x-nav-link>

                    @if ($user)
                        <x-nav-link :href="route(App\Support\Roles::dashboardRoute($user->role))" :active="request()->routeIs('*dashboard')" icon="home">
                            {{ __('Dashboard') }}
                        </x-nav-link>

                        @if ($user->isTenant())
                            <x-nav-link :href="route('tenant.requests.index')" :active="request()->routeIs('tenant.requests.*')" icon="inbox">
                                {{ __('My Requests') }}
                            </x-nav-link>
                        @endif

                        @if ($user->isLandlord())
                            <x-nav-link :href="route('landlord.properties.index')" :active="request()->routeIs('landlord.properties.*')" icon="building">
                                {{ __('My Listings') }}
                            </x-nav-link>

                            <x-nav-link :href="route('landlord.requests.index')" :active="request()->routeIs('landlord.requests.*')" icon="inbox" :badge="$pendingRequestsCount">
                                {{ __('Requests') }}
                            </x-nav-link>
                        @endif

                        @if ($user->isAdmin())
                            <x-nav-link :href="route('admin.verifications.index')" :active="request()->routeIs('admin.verifications.*')" icon="shield-check" :badge="$listingsToVerifyCount">
                                {{ __('Listings to Verify') }}
                            </x-nav-link>

                            <x-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')" icon="flag" :badge="$openReportsCount">
                                {{ __('Reports') }}
                            </x-nav-link>
                        @endif
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @if ($user)
                    <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-2 py-1.5 border border-transparent text-sm leading-4 font-medium rounded-full text-white/90 hover:bg-white/10 focus:outline-none transition ease-in-out duration-150">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-brand-teal text-white font-semibold text-sm me-2">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            <span class="hidden lg:inline max-w-[140px] truncate">{{ $user->name }}</span>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-3 py-2 text-xs text-gray-500 uppercase tracking-wider">
                                {{ __(ucfirst($user->role)) }}
                            </div>

                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center min-h-[44px] px-4 py-2.5 rounded-full text-sm font-semibold text-white/90 hover:text-white hover:bg-white/10 transition">
                        {{ __('Log in') }}
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center min-h-[44px] px-5 py-2.5 rounded-full text-sm font-semibold text-white bg-brand-orange hover:bg-brand-orange-dark shadow-lg shadow-brand-orange/25 transition">
                        {{ __('Sign up') }}
                    </a>
                @endif
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-white/80 hover:text-white hover:bg-white/10 focus:outline-none focus:bg-white/10 focus:text-white transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open }" class="hidden sm:hidden bg-brand-navy border-t border-white/10">
        <div class="pt-2 pb-3 px-2 space-y-1">
            <x-responsive-nav-link :href="route('properties.index')" :active="request()->routeIs('properties.index')" icon="search">
                {{ __('Find a home') }}
            </x-responsive-nav-link>

            @if ($user)
                <x-responsive-nav-link :href="route(App\Support\Roles::dashboardRoute($user->role))" :active="request()->routeIs('*dashboard')" icon="home">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>

                @if ($user->isTenant())
                    <x-responsive-nav-link :href="route('tenant.requests.index')" :active="request()->routeIs('tenant.requests.*')" icon="inbox">
                        {{ __('My Requests') }}
                    </x-responsive-nav-link>
                @endif

                @if ($user->isLandlord())
                    <x-responsive-nav-link :href="route('landlord.properties.index')" :active="request()->routeIs('landlord.properties.*')" icon="building">
                        {{ __('My Listings') }}
                    </x-responsive-nav-link>

                    <x-responsive-nav-link :href="route('landlord.requests.index')" :active="request()->routeIs('landlord.requests.*')" icon="inbox" :badge="$pendingRequestsCount">
                        {{ __('Requests') }}
                    </x-responsive-nav-link>
                @endif

                @if ($user->isAdmin())
                    <x-responsive-nav-link :href="route('admin.verifications.index')" :active="request()->routeIs('admin.verifications.*')" icon="shield-check" :badge="$listingsToVerifyCount">
                        {{ __('Listings to Verify') }}
                    </x-responsive-nav-link>

                    <x-responsive-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')" icon="flag" :badge="$openReportsCount">
                        {{ __('Reports') }}
                    </x-responsive-nav-link>
                @endif
            @endif
        </div>

        @if ($user)
            <!-- Responsive Settings Options -->
            <div class="pt-4 pb-1 border-t border-white/10">
                <div class="px-4 flex items-center gap-3">
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-brand-teal text-white font-semibold">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    <div>
                        <div class="font-semibold text-base text-white">{{ $user->name }}</div>
                        <div class="font-medium text-sm text-brand-teal-light">{{ __(ucfirst($user->role)) }}</div>
                    </div>
                </div>

                <div class="mt-3 px-2 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')" icon="users">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <x-responsive-nav-link :href="route('logout')" icon="x"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        @else
            <div class="pt-4 pb-3 border-t border-white/10 px-4 flex flex-col gap-3">
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-full text-sm font-semibold text-white border border-white/30 hover:bg-white/10 transition">
                    {{ __('Log in') }}
                </a>
                <a href="{{ route('register') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-full text-sm font-semibold text-white bg-brand-orange hover:bg-brand-orange-dark transition">
                    {{ __('Sign up') }}
                </a>
            </div>
        @endif
    </div>
</nav>
