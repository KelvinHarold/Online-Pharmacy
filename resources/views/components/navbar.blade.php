<nav class="bg-white shadow-lg sticky top-0 z-50 border-b border-gray-100" x-data="{ mobileMenuOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20 items-center">
            <!-- Logo with Pharmacy Name -->
            <div class="flex items-center space-x-3">
                <div class="relative">
                    <div class="w-14 h-14 rounded-full overflow-hidden border-4 border-white shadow-xl">
                        <img src="{{ asset('logo.png') }}" alt="Pharmacy Logo" class="w-full h-full object-cover">
                    </div>
                    <div class="absolute -inset-2 rounded-full border-2 border-blue-100 opacity-50"></div>
                </div>
                <div class="hidden md:block">
                    <h1 class="text-xl font-bold text-blue-800">BF SUMA</h1>
                    <p class="text-xs text-gray-500">Trusted Healthcare Solutions</p>
                </div>
            </div>

            <!-- Desktop Navigation Links -->
            <div class="hidden md:flex items-center space-x-1">
                <a href="{{ route('home') }}" 
                   class="group flex items-center space-x-2 px-4 py-2 text-sm font-medium text-gray-700 hover:text-blue-600 transition-all duration-200 rounded-lg {{ request()->routeIs('home') ? 'bg-blue-50 text-blue-600' : 'hover:bg-blue-50' }}">
                    <i class="fas fa-home text-sm"></i>
                    <span>Home</span>
                    @if(request()->routeIs('home'))
                    <div class="w-2 h-2 bg-blue-600 rounded-full ml-1"></div>
                    @endif
                </a>
                
                <a href="{{ route('customer.medicines.index') }}" 
                   class="group flex items-center space-x-2 px-4 py-2 text-sm font-medium text-gray-700 hover:text-blue-600 transition-all duration-200 rounded-lg {{ request()->routeIs('customer.medicines.*') ? 'bg-blue-50 text-blue-600' : 'hover:bg-blue-50' }}">
                    <i class="fas fa-pills text-sm"></i>
                    <span>Medicines</span>
                    @if(request()->routeIs('customer.medicines.*'))
                    <div class="w-2 h-2 bg-blue-600 rounded-full ml-1"></div>
                    @endif
                </a>
                
                <a href="{{ route('about') }}" 
                   class="group flex items-center space-x-2 px-4 py-2 text-sm font-medium text-gray-700 hover:text-blue-600 transition-all duration-200 rounded-lg {{ request()->routeIs('about') ? 'bg-blue-50 text-blue-600' : 'hover:bg-blue-50' }}">
                    <i class="fas fa-info-circle text-sm"></i>
                    <span>About</span>
                    @if(request()->routeIs('about'))
                    <div class="w-2 h-2 bg-blue-600 rounded-full ml-1"></div>
                    @endif
                </a>
                
                <a href="{{ route('contact') }}" 
                   class="group flex items-center space-x-2 px-4 py-2 text-sm font-medium text-gray-700 hover:text-blue-600 transition-all duration-200 rounded-lg {{ request()->routeIs('contact') ? 'bg-blue-50 text-blue-600' : 'hover:bg-blue-50' }}">
                    <i class="fas fa-phone-alt text-sm"></i>
                    <span>Contact</span>
                    @if(request()->routeIs('contact'))
                    <div class="w-2 h-2 bg-blue-600 rounded-full ml-1"></div>
                    @endif
                </a>
                
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" 
                           class="group flex items-center space-x-2 px-4 py-2 text-sm font-medium text-gray-700 hover:text-blue-600 transition-all duration-200 rounded-lg hover:bg-blue-50">
                            <i class="fas fa-tachometer-alt text-sm"></i>
                            <span>Dashboard</span>
                        </a>
                    @endif
                @endauth
            </div>

            <!-- Right Side Actions -->
            <div class="flex items-center space-x-3">
                <!-- Search Icon -->
                <button class="hidden md:flex items-center justify-center w-10 h-10 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-full transition-colors duration-200">
                    <i class="fas fa-search"></i>
                </button>

                <!-- Cart Icon with Badge -->
                <a href="{{ route('customer.cart.index') }}" 
                   class="relative flex items-center justify-center w-10 h-10 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-full transition-colors duration-200 group">
                    <i class="fas fa-shopping-cart text-lg"></i>
                    @php
                        $cartCount = count(session('cart', []));
                    @endphp
                    @if($cartCount > 0)
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center shadow-sm">
                            {{ $cartCount }}
                        </span>
                    @endif
                    <span class="absolute -bottom-8 left-1/2 transform -translate-x-1/2 bg-gray-900 text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity duration-200 whitespace-nowrap">
                        Cart
                    </span>
                </a>

                @guest
                    <!-- Login/Register Buttons -->
                    <div class="hidden md:flex items-center space-x-3">
                        <a href="{{ route('login') }}" 
                           class="flex items-center space-x-2 px-4 py-2.5 text-sm font-medium text-blue-600 hover:text-blue-700 hover:bg-blue-50 rounded-lg transition-colors duration-200 border border-blue-200">
                            <i class="fas fa-sign-in-alt"></i>
                            <span>Sign In</span>
                        </a>
                        <a href="{{ route('register') }}" 
                           class="flex items-center space-x-2 px-4 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 rounded-lg shadow-sm transition-all duration-200">
                            <i class="fas fa-user-plus"></i>
                            <span>Get Started</span>
                        </a>
                    </div>
                @else
                    <!-- User Dropdown -->
                    <div class="relative" x-data="{ open: false }" @click.away="open = false">
                        <button @click="open = !open" 
                                class="flex items-center space-x-2 p-1.5 hover:bg-gray-50 rounded-full transition-colors duration-200 border border-gray-200">
                            <div class="relative">
                                <div class="h-9 w-9 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white font-semibold shadow-sm">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                                <div class="absolute -inset-1 rounded-full border-2 border-blue-100 opacity-50"></div>
                            </div>
                            <span class="hidden md:inline text-sm font-medium text-gray-700 mr-1">
                                {{ auth()->user()->name }}
                            </span>
                            <i class="fas fa-chevron-down text-xs text-gray-500"></i>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-100" 
                             x-transition:enter-start="transform opacity-0 scale-95" 
                             x-transition:enter-end="transform opacity-100 scale-100" 
                             x-transition:leave="transition ease-in duration-75" 
                             x-transition:leave-start="transform opacity-100 scale-100" 
                             x-transition:leave-end="transform opacity-0 scale-95" 
                             class="absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-xl py-2 border border-gray-100 z-50"
                             style="display: none;">
                            
                            <!-- User Info -->
                            <div class="px-4 py-3 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-white rounded-t-xl">
                                <p class="text-sm font-semibold text-gray-900">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
                            </div>
                            
                            <!-- Dropdown Items -->
                            <a href="{{ route('customer.profile.index') }}" 
                               class="flex items-center space-x-3 px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 transition-colors duration-150">
                                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center">
                                    <i class="fas fa-user text-blue-600 text-sm"></i>
                                </div>
                                <div>
                                    <p class="font-medium">My Profile</p>
                                    <p class="text-xs text-gray-500">View & edit profile</p>
                                </div>
                            </a>
                            
                            <a href="{{ route('customer.orders.index') }}" 
                               class="flex items-center space-x-3 px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 transition-colors duration-150">
                                <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
                                    <i class="fas fa-shopping-bag text-green-600 text-sm"></i>
                                </div>
                                <div>
                                    <p class="font-medium">My Orders</p>
                                    <p class="text-xs text-gray-500">Track your orders</p>
                                </div>
                            </a>

                            <!-- Divider -->
                            <div class="border-t border-gray-100 my-2"></div>
                            
                            <!-- Logout -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" 
                                        class="flex items-center space-x-3 w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-red-50 transition-colors duration-150 rounded-b-xl">
                                    <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center">
                                        <i class="fas fa-sign-out-alt text-red-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium">Sign Out</p>
                                        <p class="text-xs text-red-500">Logout from account</p>
                                    </div>
                                </button>
                            </form>
                        </div>
                    </div>
                @endguest

                <!-- Mobile menu button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" 
                        class="md:hidden flex items-center justify-center w-10 h-10 rounded-md text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-colors duration-200">
                    <i class="fas fa-bars text-lg" x-show="!mobileMenuOpen"></i>
                    <i class="fas fa-times text-lg" x-show="mobileMenuOpen" style="display: none;"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div x-show="mobileMenuOpen" 
         x-transition:enter="transition ease-out duration-100" 
         x-transition:enter-start="transform opacity-0 scale-95" 
         x-transition:enter-end="transform opacity-100 scale-100" 
         x-transition:leave="transition ease-in duration-75" 
         x-transition:leave-start="transform opacity-100 scale-100" 
         x-transition:leave-end="transform opacity-0 scale-95" 
         class="md:hidden border-t border-gray-100 bg-white"
         style="display: none;">
        
        <!-- Mobile User Info -->
        @auth
        <div class="px-4 py-3 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-white">
            <div class="flex items-center space-x-3">
                <div class="h-10 w-10 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white font-semibold shadow-sm">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-900">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                </div>
            </div>
        </div>
        @endauth

        <!-- Mobile Menu Items -->
        <div class="px-2 pt-2 pb-3 space-y-1">
            <a href="{{ route('home') }}" 
               class="flex items-center space-x-3 px-3 py-3 rounded-lg text-base font-medium {{ request()->routeIs('home') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50 hover:text-blue-600' }}"
               @click="mobileMenuOpen = false">
                <i class="fas fa-home text-blue-500 w-6"></i>
                <span>Home</span>
                @if(request()->routeIs('home'))
                <div class="w-2 h-2 bg-blue-600 rounded-full ml-auto"></div>
                @endif
            </a>
            
            <a href="{{ route('customer.medicines.index') }}" 
               class="flex items-center space-x-3 px-3 py-3 rounded-lg text-base font-medium {{ request()->routeIs('customer.medicines.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50 hover:text-blue-600' }}"
               @click="mobileMenuOpen = false">
                <i class="fas fa-pills text-blue-500 w-6"></i>
                <span>Medicines</span>
                @if(request()->routeIs('customer.medicines.*'))
                <div class="w-2 h-2 bg-blue-600 rounded-full ml-auto"></div>
                @endif
            </a>
            
            <a href="{{ route('about') }}" 
               class="flex items-center space-x-3 px-3 py-3 rounded-lg text-base font-medium {{ request()->routeIs('about') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50 hover:text-blue-600' }}"
               @click="mobileMenuOpen = false">
                <i class="fas fa-info-circle text-blue-500 w-6"></i>
                <span>About</span>
                @if(request()->routeIs('about'))
                <div class="w-2 h-2 bg-blue-600 rounded-full ml-auto"></div>
                @endif
            </a>
            
            <a href="{{ route('contact') }}" 
               class="flex items-center space-x-3 px-3 py-3 rounded-lg text-base font-medium {{ request()->routeIs('contact') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50 hover:text-blue-600' }}"
               @click="mobileMenuOpen = false">
                <i class="fas fa-phone-alt text-blue-500 w-6"></i>
                <span>Contact</span>
                @if(request()->routeIs('contact'))
                <div class="w-2 h-2 bg-blue-600 rounded-full ml-auto"></div>
                @endif
            </a>
            
            @auth
                <!-- User Menu Items for Mobile -->
                <a href="{{ route('customer.profile.index') }}" 
                   class="flex items-center space-x-3 px-3 py-3 rounded-lg text-base font-medium text-gray-700 hover:bg-gray-50 hover:text-blue-600"
                   @click="mobileMenuOpen = false">
                    <i class="fas fa-user text-blue-500 w-6"></i>
                    <span>My Profile</span>
                </a>
                
                <a href="{{ route('customer.orders.index') }}" 
                   class="flex items-center space-x-3 px-3 py-3 rounded-lg text-base font-medium text-gray-700 hover:bg-gray-50 hover:text-blue-600"
                   @click="mobileMenuOpen = false">
                    <i class="fas fa-shopping-bag text-blue-500 w-6"></i>
                    <span>My Orders</span>
                </a>

                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" 
                       class="flex items-center space-x-3 px-3 py-3 rounded-lg text-base font-medium text-gray-700 hover:bg-gray-50 hover:text-blue-600"
                       @click="mobileMenuOpen = false">
                        <i class="fas fa-tachometer-alt text-blue-500 w-6"></i>
                        <span>Admin Dashboard</span>
                    </a>
                @endif

                <!-- Logout for Mobile -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" 
                            class="flex items-center space-x-3 w-full px-3 py-3 rounded-lg text-base font-medium text-red-600 hover:bg-red-50"
                            @click="mobileMenuOpen = false">
                        <i class="fas fa-sign-out-alt text-red-500 w-6"></i>
                        <span>Sign Out</span>
                    </button>
                </form>
            @endauth
            
            @guest
                <div class="pt-4 pb-3 border-t border-gray-200">
                    <div class="flex flex-col space-y-3 px-3">
                        <a href="{{ route('login') }}" 
                           class="flex items-center space-x-3 px-4 py-3 text-center text-base font-medium text-blue-600 hover:bg-blue-50 rounded-lg border border-blue-200"
                           @click="mobileMenuOpen = false">
                            <i class="fas fa-sign-in-alt"></i>
                            <span>Sign In</span>
                        </a>
                        <a href="{{ route('register') }}" 
                           class="flex items-center space-x-3 px-4 py-3 text-center text-base font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg"
                           @click="mobileMenuOpen = false">
                            <i class="fas fa-user-plus"></i>
                            <span>Create Account</span>
                        </a>
                    </div>
                </div>
            @endguest
        </div>
    </div>
</nav>

<!-- Add Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Add Alpine.js for interactivity -->
<script src="//unpkg.com/alpinejs" defer></script>