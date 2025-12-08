<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 shadow-sm">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('images/cirslogo2.png') }}" alt="CIRS Logo" class="h-10 w-auto">
                        <span class="ms-2 font-semibold text-gray-800 hidden sm:inline">
                            {{ config('app.name', 'CIRS') }}
                        </span>
                    </a>
                </div>

                <!-- Desktop Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <!-- Home Link -->
                    <x-nav-link :href="route('landing')" :active="request()->routeIs('landing')">
                        {{ __('Home') }}
                    </x-nav-link>

                    @auth
                        <!-- Dashboard Link (different for admin/users) -->
                        @if(auth()->user()->role === 'admin')
                            <x-nav-link :href="route('admin.dashboard')" 
                                       :active="request()->routeIs('admin.dashboard')">
                                <span class="flex items-center">
                                    <i class="fas fa-tachometer-alt me-1"></i>
                                    {{ __('Admin Dashboard') }}
                                    <span class="ms-1 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        Admin
                                    </span>
                                </span>
                            </x-nav-link>

                            <!-- Admin Links -->
                            <x-nav-link :href="route('admin.reports.index')" 
                                       :active="request()->routeIs('admin.reports.*')">
                                <i class="fas fa-clipboard-list me-1"></i>
                                {{ __('Reports') }}
                            </x-nav-link>

                            <x-nav-link :href="route('admin.users.index')" 
                                       :active="request()->routeIs('admin.users.*')">
                                <i class="fas fa-users me-1"></i>
                                {{ __('Users') }}
                            </x-nav-link>
                        @else
                            <x-nav-link :href="route('dashboard')" 
                                       :active="request()->routeIs('dashboard')">
                                <i class="fas fa-tachometer-alt me-1"></i>
                                {{ __('Dashboard') }}
                            </x-nav-link>

                            <x-nav-link :href="route('submit.report')" 
                                       :active="request()->routeIs('submit.report')">
                                <i class="fas fa-plus-circle me-1"></i>
                                {{ __('Submit Report') }}
                            </x-nav-link>

                            <x-nav-link :href="route('reports.track')" 
                                       :active="request()->routeIs('reports.track')">
                                <i class="fas fa-search me-1"></i>
                                {{ __('Track Reports') }}
                            </x-nav-link>
                        @endif
                    @endauth

                    <!-- About & Contact for all -->
                    <x-nav-link :href="route('about')" :active="request()->routeIs('about')">
                        {{ __('About') }}
                    </x-nav-link>
                    
                    <x-nav-link :href="route('contact')" :active="request()->routeIs('contact')">
                        {{ __('Contact') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- RIGHT SIDE MENU -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <!-- Notifications (Optional) -->
                    <div class="relative ms-3">
                        <button class="p-2 text-gray-400 hover:text-gray-500">
                            <i class="fas fa-bell"></i>
                            <span class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-red-400"></span>
                        </button>
                    </div>

                    <!-- Logged-in dropdown -->
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition">
                                <!-- User Avatar -->
                                <div class="w-8 h-8 rounded-full bg-primary-500 text-white flex items-center justify-center me-2">
                                    {{ strtoupper(substr(Auth::user()->first_name, 0, 1)) }}
                                </div>
                                
                                <div class="text-left">
                                    <div class="font-medium text-base text-gray-800">
                                        {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
                                    </div>
                                    <div class="font-medium text-xs text-gray-500">
                                        @if(Auth::user()->role === 'admin')
                                            <span class="text-red-600 font-bold">Administrator</span>
                                        @else
                                            {{ Auth::user()->role ? ucfirst(Auth::user()->role) : 'User' }}
                                        @endif
                                    </div>
                                </div>

                                <div class="ms-2">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <!-- Profile -->
                            @if(Auth::user()->role === 'admin')
                                <x-dropdown-link :href="route('admin.profile')">
                                    <i class="fas fa-user-cog me-2 text-gray-400"></i>
                                    {{ __('Admin Profile') }}
                                </x-dropdown-link>
                            @else
                                <x-dropdown-link :href="route('profile.edit')">
                                    <i class="fas fa-user me-2 text-gray-400"></i>
                                    {{ __('My Profile') }}
                                </x-dropdown-link>
                            @endif

                            <!-- Settings -->
                            <x-dropdown-link :href="route('settings')">
                                <i class="fas fa-cog me-2 text-gray-400"></i>
                                {{ __('Settings') }}
                            </x-dropdown-link>

                            <!-- Separator -->
                            <div class="border-t border-gray-100"></div>

                            <!-- Admin Quick Links -->
                            @if(Auth::user()->role === 'admin')
                                <div class="px-4 py-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Admin Tools
                                </div>
                                <x-dropdown-link :href="route('admin.dashboard')">
                                    <i class="fas fa-tachometer-alt me-2 text-gray-400"></i>
                                    {{ __('Dashboard') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('admin.reports.index')">
                                    <i class="fas fa-clipboard-list me-2 text-gray-400"></i>
                                    {{ __('Manage Reports') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('admin.users.index')">
                                    <i class="fas fa-users me-2 text-gray-400"></i>
                                    {{ __('Manage Users') }}
                                </x-dropdown-link>
                                <div class="border-t border-gray-100"></div>
                            @endif

                            <!-- Logout -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();"
                                    class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-sign-out-alt me-2"></i>
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @endauth

                @guest
                    <!-- Guest Buttons -->
                    <a href="{{ route('guest') }}" class="px-3 py-2 text-sm text-gray-600 hover:text-gray-900">
                        <i class="fas fa-user me-1"></i>
                        {{ __('Continue as Guest') }}
                    </a>
                    <a href="{{ route('login') }}" class="px-3 py-2 text-sm text-gray-600 hover:text-gray-900">
                        <i class="fas fa-sign-in-alt me-1"></i>
                        {{ __('Login') }}
                    </a>
                    <a href="{{ route('register') }}" 
                       class="ml-4 px-4 py-2 bg-primary-500 text-white text-sm font-medium rounded-md hover:bg-primary-600">
                        <i class="fas fa-user-plus me-1"></i>
                        {{ __('Register') }}
                    </a>
                @endguest
            </div>

            <!-- Mobile menu button -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                        class="p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }"
                              class="inline-flex" stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden': ! open, 'inline-flex': open }"
                              class="hidden" stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- MOBILE MENU -->
    <div :class="{'block': open, 'hidden': ! open}" class="sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <!-- Home -->
            <x-responsive-nav-link :href="route('landing')" :active="request()->routeIs('landing')">
                <i class="fas fa-home me-2"></i>
                {{ __('Home') }}
            </x-responsive-nav-link>

            @auth
                @if(auth()->user()->role === 'admin')
                    <!-- Admin Mobile Links -->
                    <x-responsive-nav-link :href="route('admin.dashboard')" 
                                         :active="request()->routeIs('admin.dashboard')">
                        <i class="fas fa-tachometer-alt me-2"></i>
                        {{ __('Admin Dashboard') }}
                        <span class="ms-1 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                            Admin
                        </span>
                    </x-responsive-nav-link>

                    <x-responsive-nav-link :href="route('admin.reports.index')" 
                                         :active="request()->routeIs('admin.reports.*')">
                        <i class="fas fa-clipboard-list me-2"></i>
                        {{ __('Reports') }}
                    </x-responsive-nav-link>

                    <x-responsive-nav-link :href="route('admin.users.index')" 
                                         :active="request()->routeIs('admin.users.*')">
                        <i class="fas fa-users me-2"></i>
                        {{ __('Users') }}
                    </x-responsive-nav-link>
                @else
                    <!-- Regular User Mobile Links -->
                    <x-responsive-nav-link :href="route('dashboard')" 
                                         :active="request()->routeIs('dashboard')">
                        <i class="fas fa-tachometer-alt me-2"></i>
                        {{ __('Dashboard') }}
                    </x-responsive-nav-link>

                    <x-responsive-nav-link :href="route('submit.report')" 
                                         :active="request()->routeIs('submit.report')">
                        <i class="fas fa-plus-circle me-2"></i>
                        {{ __('Submit Report') }}
                    </x-responsive-nav-link>

                    <x-responsive-nav-link :href="route('reports.track')" 
                                         :active="request()->routeIs('reports.track')">
                        <i class="fas fa-search me-2"></i>
                        {{ __('Track Reports') }}
                    </x-responsive-nav-link>
                @endif
            @endauth

            <!-- About & Contact -->
            <x-responsive-nav-link :href="route('about')" :active="request()->routeIs('about')">
                <i class="fas fa-info-circle me-2"></i>
                {{ __('About') }}
            </x-responsive-nav-link>
            
            <x-responsive-nav-link :href="route('contact')" :active="request()->routeIs('contact')">
                <i class="fas fa-envelope me-2"></i>
                {{ __('Contact') }}
            </x-responsive-nav-link>

            @guest
                <!-- Guest Links in Mobile -->
                <x-responsive-nav-link :href="route('guest')">
                    <i class="fas fa-user me-2"></i>
                    {{ __('Continue as Guest') }}
                </x-responsive-nav-link>
                
                <x-responsive-nav-link :href="route('login')">
                    <i class="fas fa-sign-in-alt me-2"></i>
                    {{ __('Login') }}
                </x-responsive-nav-link>
                
                <x-responsive-nav-link :href="route('register')">
                    <i class="fas fa-user-plus me-2"></i>
                    {{ __('Register') }}
                </x-responsive-nav-link>
            @endguest
        </div>

        <!-- Mobile User Settings -->
        @auth
            <div class="pt-4 pb-3 border-t border-gray-200">
                <div class="px-4">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-primary-500 text-white flex items-center justify-center me-3">
                            {{ strtoupper(substr(Auth::user()->first_name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="font-medium text-base text-gray-800">
                                {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
                            </div>
                            <div class="font-medium text-sm text-gray-500">
                                {{ Auth::user()->email }}
                            </div>
                            @if(Auth::user()->role === 'admin')
                                <div class="text-xs font-bold text-red-600 mt-1">
                                    <i class="fas fa-shield-alt me-1"></i> Administrator
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mt-3 space-y-1">
                    @if(Auth::user()->role === 'admin')
                        <x-responsive-nav-link :href="route('admin.profile')">
                            <i class="fas fa-user-cog me-2 text-gray-400"></i>
                            {{ __('Admin Profile') }}
                        </x-responsive-nav-link>
                    @else
                        <x-responsive-nav-link :href="route('profile.edit')">
                            <i class="fas fa-user me-2 text-gray-400"></i>
                            {{ __('My Profile') }}
                        </x-responsive-nav-link>
                    @endif

                    <x-responsive-nav-link :href="route('settings')">
                        <i class="fas fa-cog me-2 text-gray-400"></i>
                        {{ __('Settings') }}
                    </x-responsive-nav-link>

                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();"
                            class="text-red-600">
                            <i class="fas fa-sign-out-alt me-2"></i>
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        @endauth
    </div>
</nav>

<!-- Flash Messages -->
@if(session('success') || session('error') || $errors->any())
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <strong class="font-bold">Success!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="absolute top-0 bottom-0 right-0 px-4 py-3">
                    <span class="sr-only">Dismiss</span>
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <strong class="font-bold">Error!</strong>
                <span class="block sm:inline">{{ session('error') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="absolute top-0 bottom-0 right-0 px-4 py-3">
                    <span class="sr-only">Dismiss</span>
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative" role="alert">
                <strong class="font-bold">Please fix the following errors:</strong>
                <ul class="mt-2 list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" onclick="this.parentElement.remove()" class="absolute top-0 bottom-0 right-0 px-4 py-3">
                    <span class="sr-only">Dismiss</span>
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif
    </div>
@endif