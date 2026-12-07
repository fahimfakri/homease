<nav x-data="{ open: false }" class="bg-white/80 backdrop-blur-md border-b border-gray-100/80 sticky top-0 z-40">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ auth()->check() ? route(App\Support\Roles::dashboardRoute(auth()->user()->role)) : route('home') }}" class="flex items-center gap-2">
                        <svg class="w-8 h-8 text-brand-teal" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.95-8.25c.46-.42 1.14-.42 1.6 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75" />
                        </svg>
                        <span class="text-xl font-extrabold text-brand-teal">{{ config('app.name', 'HomeEase') }}</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('properties.index')" :active="request()->routeIs('properties.index')">
                        {{ __('Find a home') }}
                    </x-nav-link>

                    @if (auth()->check())
                        <x-nav-link :href="route(App\Support\Roles::dashboardRoute(auth()->user()->role))" :active="request()->routeIs('*dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>

                        @if (auth()->user()->isTenant())
                            <x-nav-link :href="route('tenant.requests.index')" :active="request()->routeIs('tenant.requests.*')">
                                {{ __('My Requests') }}
                            </x-nav-link>
                        @endif

                        @if (auth()->user()->isLandlord())
                            <x-nav-link :href="route('landlord.properties.index')" :active="request()->routeIs('landlord.properties.*')">
                                {{ __('My Listings') }}
                            </x-nav-link>

                            <x-nav-link :href="route('landlord.requests.index')" :active="request()->routeIs('landlord.requests.*')">
                                {{ __('Requests') }}
                            </x-nav-link>
                        @endif

                        @if (auth()->user()->isAdmin())
                            <x-nav-link :href="route('admin.verifications.index')" :active="request()->routeIs('admin.verifications.*')">
                                {{ __('Listings to Verify') }}
                            </x-nav-link>

                            <x-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')">
                                {{ __('Reports') }}
                            </x-nav-link>
                        @endif
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @if (auth()->check())
                    <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-full text-gray-600 bg-white hover:text-brand-teal focus:outline-none transition ease-in-out duration-150">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-brand-teal text-white font-semibold text-sm me-2">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-3 py-2 text-xs text-gray-500 uppercase tracking-wider">
                                {{ __(ucfirst(Auth::user()->role)) }}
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
                    <a href="{{ route('login') }}" class="inline-flex items-center min-h-[44px] px-4 py-2.5 rounded-lg text-sm font-semibold text-brand-teal hover:text-brand-teal-dark transition">
                        {{ __('Log in') }}
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center min-h-[44px] px-5 py-2.5 rounded-lg text-sm font-semibold text-white bg-brand-orange hover:bg-brand-orange-dark transition">
                        {{ __('Sign up') }}
                    </a>
                @endif
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-500 hover:text-brand-navy hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-brand-navy transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open }" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('properties.index')" :active="request()->routeIs('properties.index')">
                {{ __('Find a home') }}
            </x-responsive-nav-link>

            @if (auth()->check())
                <x-responsive-nav-link :href="route(App\Support\Roles::dashboardRoute(auth()->user()->role))" :active="request()->routeIs('*dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>

                    @if (auth()->user()->isTenant())
                        <x-responsive-nav-link :href="route('tenant.requests.index')" :active="request()->routeIs('tenant.requests.*')">
                            {{ __('My Requests') }}
                        </x-responsive-nav-link>
                    @endif

                    @if (auth()->user()->isLandlord())
                        <x-responsive-nav-link :href="route('landlord.properties.index')" :active="request()->routeIs('landlord.properties.*')">
                            {{ __('My Listings') }}
                        </x-responsive-nav-link>

                        <x-responsive-nav-link :href="route('landlord.requests.index')" :active="request()->routeIs('landlord.requests.*')">
                            {{ __('Requests') }}
                        </x-responsive-nav-link>
                    @endif

                @if (auth()->user()->isAdmin())
                    <x-responsive-nav-link :href="route('admin.verifications.index')" :active="request()->routeIs('admin.verifications.*')">
                        {{ __('Listings to Verify') }}
                    </x-responsive-nav-link>

                    <x-responsive-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')">
                        {{ __('Reports') }}
                    </x-responsive-nav-link>
                @endif
            @endif
        </div>

        @if (auth()->check())
            <!-- Responsive Settings Options -->
            <div class="pt-4 pb-1 border-t border-gray-200">
                <div class="px-4">
                    <div class="font-medium text-base text-brand-navy">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-brand-teal">{{ __(ucfirst(Auth::user()->role)) }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        @else
            <div class="pt-4 pb-3 border-t border-gray-200 px-4 flex flex-col gap-3">
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-lg text-sm font-semibold text-brand-teal border border-brand-teal/30 hover:bg-teal-50 transition">
                    {{ __('Log in') }}
                </a>
                <a href="{{ route('register') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-lg text-sm font-semibold text-white bg-brand-orange hover:bg-brand-orange-dark transition">
                    {{ __('Sign up') }}
                </a>
            </div>
        @endif
    </div>
</nav>
