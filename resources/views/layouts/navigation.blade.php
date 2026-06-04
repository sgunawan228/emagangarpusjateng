<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('asset/images/Logo_Provinsi_Jawa_Tengah.png') }}" alt="E-Magang Logo" class="h-12 w-auto block">
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden sm:flex sm:space-x-8 sm:ml-10">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('absensi.index')" :active="request()->routeIs('absensi.*')">
                        {{ __('Absensi') }}
                    </x-nav-link>
                    <x-nav-link :href="route('logbooks.index')" :active="request()->routeIs('logbooks.*')">
                        {{ __('Logbook') }}
                    </x-nav-link>
                    <x-nav-link :href="route('laporan-akhir.index')" :active="request()->routeIs('laporan-akhir.*')">
                        {{ __('Laporan Akhir') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Notification & Settings -->
            <div class="hidden sm:flex sm:items-center sm:ml-6 sm:space-x-4">
                <!-- Notification Icon -->
                <a href="{{ route('notifications.index') }}" class="relative p-2 text-gray-500 hover:text-gray-700 transition-colors rounded-lg hover:bg-gray-100">
                    <i class="fas fa-bell text-xl"></i>
                    @php
                        $unreadCount = Auth::check() ? \App\Models\Notification::where('user_id', Auth::id())->where('dibaca', false)->count() : 0;
                    @endphp
                    @if($unreadCount > 0)
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-bold">
                            {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                        </span>
                    @endif
                </a>
                
                <!-- Settings Dropdown -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition">
                            @if(Auth::user()->mahasiswaDetail && Auth::user()->mahasiswaDetail->foto_profil)
                                <img src="{{ asset('storage/' . Auth::user()->mahasiswaDetail->foto_profil) }}" alt="Profile" class="h-12 w-12 rounded-full object-cover mr-3">
                            @else
                                <div class="h-12 w-12 rounded-full bg-gray-300 flex items-center justify-center mr-3">
                                    <svg class="h-7 w-7 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            @endif
                            <div>{{ Auth::user()->name ?? 'Guest' }}</div>
                            <div class="ml-1">
                                <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        @auth
                        <x-dropdown-link :href="route('mahasiswa.profile')">
                            {{ __('Data Mahasiswa') }}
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
                        @endauth
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger Menu -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = !open" class="p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none transition">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Menu -->
    <div :class="{'block': open, 'hidden': !open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('absensi.index')" :active="request()->routeIs('absensi.*')">
                {{ __('Absensi') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('logbooks.index')" :active="request()->routeIs('logbooks.*')">
                {{ __('Logbook') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('laporan-akhir.index')" :active="request()->routeIs('laporan-akhir.*')">
                {{ __('Laporan Akhir') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('notifications.index')" :active="request()->routeIs('notifications.*')">
                <div class="flex items-center">
                    {{ __('Notifikasi') }}
                    @php
                        $unreadCount = Auth::check() ? \App\Models\Notification::where('user_id', Auth::id())->where('dibaca', false)->count() : 0;
                    @endphp
                    @if($unreadCount > 0)
                        <span class="ml-2 bg-red-500 text-white text-xs rounded-full px-2 py-1">
                            {{ $unreadCount }}
                        </span>
                    @endif
                </div>
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            @auth
            <div class="px-4 flex items-center">
                @if(Auth::user()->mahasiswaDetail && Auth::user()->mahasiswaDetail->foto_profil)
                    <img src="{{ asset('storage/' . Auth::user()->mahasiswaDetail->foto_profil) }}" alt="Profile" class="h-12 w-12 rounded-full object-cover mr-3">
                @else
                    <div class="h-12 w-12 rounded-full bg-gray-300 flex items-center justify-center mr-3">
                        <svg class="h-7 w-7 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                        </svg>
                    </div>
                @endif
                <div>
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>
            </div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('mahasiswa.profile')">
                    {{ __('Data Mahasiswa') }}
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
            @else
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('login')">
                    {{ __('Login') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('register')">
                    {{ __('Register') }}
                </x-responsive-nav-link>
            </div>
            @endauth
        </div>
    </div>
</nav>