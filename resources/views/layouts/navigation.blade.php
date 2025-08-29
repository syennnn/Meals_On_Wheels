<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bitcount+Grid+Double:wght@100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

<!-- Scripts -->
@vite(['resources/css/app.css', 'resources/js/app.js'])

<nav x-data="{ open: false }" class=" border-b" style="background-color:#ADC178;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- ✅ Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <img src="{{ asset('logo/logo.png') }}" class="h-20 w-auto" alt="MerryMeal Logo" />
                    </a>
                </div>

                <!-- ✅ Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                @php 
$linkClasses = 'font-Montserrat font-bold text-[1rem] text-black'; 
@endphp

                    <x-nav-link :href="url('/')" :active="request()->is('/')" class="{{ $linkClasses }}">
                        {{ __('Home') }}
                    </x-nav-link>
                    <x-nav-link :href="url('/donor')" :active="request()->is('donor')" class="{{ $linkClasses }}">
                        {{ __('Donate') }}
                    </x-nav-link>
                    <x-nav-link :href="url('/orders')" :active="request()->is('orders')" class="{{ $linkClasses }}">
                        {{ __('Meals') }}
                    </x-nav-link>
                    <x-nav-link :href="url('/about')" :active="request()->is('about')" class="{{ $linkClasses }}">
                        {{ __('About Us') }}
                    </x-nav-link>
                    <x-nav-link :href="url('/contact')" :active="request()->is('contact')" class="{{ $linkClasses }}">
                        {{ __('Contact Us') }}
                    </x-nav-link>

                    @if (Auth::check())
                        @php
                            $role = Auth::user()->role;
                            $dashboardRoute = match($role) {
                                'member' => route('member.dashboard'),
                                'caregiver' => route('caregiver.dashboard'),
                                'volunteer' => route('volunteer.dashboard'),
                                'partner' => route('partner.dashboard'),
                                'admin' => route('admin.dashboard'),
                                default => '#',
                            };
                        @endphp
                        <x-nav-link :href="$dashboardRoute" class="{{ $linkClasses }}">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- ✅ Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 text-sm font-bold text-black bg-white focus:outline-none transition duration-150 rounded-full">
                            <div>{{ Auth::check() ? Auth::user()->name : 'Guest' }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 1 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        @if (Auth::check())
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        @else
                            <x-dropdown-link :href="route('login')">
                                {{ __('Login') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('register')">
                                {{ __('Register') }}
                            </x-dropdown-link>
                        @endif
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- ✅ Hamburger (Mobile) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 border border-black text-black hover:bg-black hover:text-white rounded-md focus:outline-none transition duration-150">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- ✅ Responsive Mobile Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-black">
        <div class="pt-2 pb-3 space-y-1 bg-[#A3B95F]">
            @php $mobileLink = 'text-black font-bold hover:underline hover:text-white'; @endphp

            <x-responsive-nav-link :href="url('/')" class="{{ $mobileLink }}">{{ __('Home') }}</x-responsive-nav-link>
            <x-responsive-nav-link :href="url('/donor')" class="{{ $mobileLink }}">{{ __('Donate') }}</x-responsive-nav-link>
            <x-responsive-nav-link :href="url('/orders')" class="{{ $mobileLink }}">{{ __('Meals') }}</x-responsive-nav-link>
            <x-responsive-nav-link :href="url('/about')" class="{{ $mobileLink }}">{{ __('About Us') }}</x-responsive-nav-link>
            <x-responsive-nav-link :href="url('/contact')" class="{{ $mobileLink }}">{{ __('Contact Us') }}</x-responsive-nav-link>

            @if (Auth::check())
                <x-responsive-nav-link :href="$dashboardRoute" class="{{ $mobileLink }}">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- ✅ Responsive User Section -->
        <div class="pt-4 pb-1 px-4 border-t border-black bg-[#A3B95F]">
            @if (Auth::check())
                <div class="font-bold text-black">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-black">{{ Auth::user()->email }}</div>
                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')" class="{{ $mobileLink }}">{{ __('Profile') }}</x-responsive-nav-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="{{ $mobileLink }}">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            @else
                <x-responsive-nav-link :href="route('login')" class="{{ $mobileLink }}">{{ __('Login') }}</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('register')" class="{{ $mobileLink }}">{{ __('Register') }}</x-responsive-nav-link>
            @endif
        </div>
    </div>
</nav>
