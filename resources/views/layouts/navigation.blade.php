<nav x-data="{ open: false }" class="border-b border-white/10 bg-slate-950/70 backdrop-blur-xl">
    <div class="ef-container">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl border border-cyan-400/30 bg-cyan-400/10">
                            <x-application-logo class="block h-7 w-7 fill-current text-cyan-300" />
                        </span>
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-[0.28em] text-cyan-200">EventFlow</p>
                            <p class="text-xs text-slate-400">Events, roles, reports</p>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-2 sm:ms-10 sm:flex sm:items-center">
                    @auth
                        @role('admin')
                            <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                                Admin Dashboard
                            </x-nav-link>
                            <x-nav-link :href="route('admin.events.index')" :active="request()->routeIs('admin.events.*')">
                                Events
                            </x-nav-link>
                            <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                                Users
                            </x-nav-link>
                            <x-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')">
                                Reports
                            </x-nav-link>
                        @endrole

                        @role('organizer')
                            <x-nav-link :href="route('organizer.dashboard')" :active="request()->routeIs('organizer.dashboard')">
                                Organizer Dashboard
                            </x-nav-link>
                            <x-nav-link :href="route('organizer.events.index')" :active="request()->routeIs('organizer.events.*')">
                                My Events
                            </x-nav-link>
                            <x-nav-link :href="route('organizer.reports.index')" :active="request()->routeIs('organizer.reports.*')">
                                Reports
                            </x-nav-link>
                        @endrole

                        @role('attendee')
                            <x-nav-link :href="route('attendee.dashboard')" :active="request()->routeIs('attendee.dashboard')">
                                My Dashboard
                            </x-nav-link>
                            <x-nav-link :href="route('attendee.events.index')" :active="request()->routeIs('attendee.events.*')">
                                Browse Events
                            </x-nav-link>
                            <x-nav-link :href="route('attendee.registrations.index')" :active="request()->routeIs('attendee.registrations.*')">
                                My Registrations
                            </x-nav-link>
                        @endrole
                    @else
                        <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                            Home
                        </x-nav-link>
                    @endauth
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center gap-3 rounded-full border border-white/10 bg-white/5 px-3 py-2 text-sm font-medium text-slate-200 transition hover:bg-white/10 focus:outline-none">
                                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-cyan-400 to-amber-400 text-xs font-bold text-slate-950">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                Profile
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    Log Out
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-slate-300 transition hover:text-white">Log in</a>
                    <a href="{{ route('register') }}" class="ml-4 rounded-full border border-cyan-400/30 bg-cyan-400/10 px-4 py-2 text-sm font-semibold text-cyan-100 transition hover:bg-cyan-400/20">Register</a>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center rounded-2xl border border-white/10 p-2 text-slate-300 transition hover:bg-white/5 hover:text-white focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-white/10 sm:hidden">
        <div class="ef-container space-y-2 py-4">
            @auth
                @role('admin')
                    <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                        Admin Dashboard
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.events.index')" :active="request()->routeIs('admin.events.*')">
                        Events
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                        Users
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')">
                        Reports
                    </x-responsive-nav-link>
                @endrole

                @role('organizer')
                    <x-responsive-nav-link :href="route('organizer.dashboard')" :active="request()->routeIs('organizer.dashboard')">
                        Organizer Dashboard
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('organizer.events.index')" :active="request()->routeIs('organizer.events.*')">
                        My Events
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('organizer.reports.index')" :active="request()->routeIs('organizer.reports.*')">
                        Reports
                    </x-responsive-nav-link>
                @endrole

                @role('attendee')
                    <x-responsive-nav-link :href="route('attendee.dashboard')" :active="request()->routeIs('attendee.dashboard')">
                        My Dashboard
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('attendee.events.index')" :active="request()->routeIs('attendee.events.*')">
                        Browse Events
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('attendee.registrations.index')" :active="request()->routeIs('attendee.registrations.*')">
                        My Registrations
                    </x-responsive-nav-link>
                @endrole
            @else
                <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                    Home
                </x-responsive-nav-link>
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        <div class="border-t border-white/10 pb-4 pt-4">
            @auth
                <div class="ef-container">
                    <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-slate-400">{{ Auth::user()->email }}</div>
                </div>

                <div class="ef-container mt-3 space-y-2">
                    <x-responsive-nav-link :href="route('profile.edit')">
                        Profile
                    </x-responsive-nav-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();">
                            Log Out
                        </x-responsive-nav-link>
                    </form>
                </div>
            @endauth
        </div>
    </div>
</nav>
