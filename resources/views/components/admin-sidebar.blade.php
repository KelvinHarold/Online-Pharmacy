<div class="sidebar bg-white w-64 shadow-lg fixed h-full z-30 md:translate-x-0 -translate-x-full" 
     id="sidebar">
 <div class="p-6 border-b border-blue-100/50">
    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 group">
        <!-- Logo with Pharmacy Name -->
        <div class="relative">
            <div class="w-14 h-14 rounded-full overflow-hidden border-4 border-white shadow-xl group-hover:scale-105 transition-transform duration-300">
                <img src="{{ asset('logo.png') }}" alt="BF SUMA Pharmacy Logo" 
                     class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
            </div>
            <div class="absolute -inset-2 rounded-full border-2 border-blue-100 opacity-50 group-hover:border-blue-200 transition-colors duration-300"></div>
            <div class="absolute -inset-3 rounded-full border border-blue-50 opacity-25 group-hover:opacity-50 transition-opacity duration-300"></div>
        </div>
        <div class="transform group-hover:translate-x-1 transition-transform duration-300">
            <h1 class="text-xl font-bold bg-gradient-to-r from-blue-700 to-blue-900 bg-clip-text text-transparent">
                BF SUMA
            </h1>
            <p class="text-xs text-gray-600 tracking-wider">Admin Panel</p>
        </div>
    </a>
</div>
    
    <div class="p-4">
        <!-- User Info -->
        <div class="flex items-center mb-6 p-3 bg-gradient-to-r from-blue-50 to-blue-100/30 rounded-lg border border-blue-100">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-100 to-blue-200 text-blue-600 flex items-center justify-center mr-3 border-2 border-white shadow-sm">
                <i class="fas fa-user-circle"></i>
            </div>
            <div>
                <p class="font-semibold text-gray-800 truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-600">Administrator</p>
            </div>
        </div>
        
        <!-- Navigation -->
        <nav class="space-y-1">
            <a href="{{ route('admin.dashboard') }}" 
               class="group flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gradient-to-r hover:from-blue-50 hover:to-blue-100/30 hover:text-blue-600 transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-blue-50 to-blue-100/30 text-blue-600 border-r-2 border-blue-600' : '' }}">
                <div class="relative">
                    <i class="fas fa-tachometer-alt mr-3 w-5 {{ request()->routeIs('admin.dashboard') ? 'text-blue-600' : 'text-gray-500 group-hover:text-blue-600' }}"></i>
                    @if(request()->routeIs('admin.dashboard'))
                    <div class="absolute -right-1 -top-1 w-2 h-2 bg-blue-500 rounded-full animate-ping"></div>
                    @endif
                </div>
                <span>Dashboard</span>
                @if(request()->routeIs('admin.dashboard'))
                <div class="ml-auto w-2 h-2 bg-blue-500 rounded-full animate-pulse"></div>
                @endif
            </a>
            
            <div class="px-4 pt-4 pb-2">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Management</p>
            </div>
            
            <a href="{{ route('admin.users.index') }}" 
               class="group flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gradient-to-r hover:from-blue-50 hover:to-blue-100/30 hover:text-blue-600 transition-all duration-200 {{ request()->routeIs('admin.users.*') ? 'bg-gradient-to-r from-blue-50 to-blue-100/30 text-blue-600 border-r-2 border-blue-600' : '' }}">
                <div class="relative">
                    <i class="fas fa-users mr-3 w-5 {{ request()->routeIs('admin.users.*') ? 'text-blue-600' : 'text-gray-500 group-hover:text-blue-600' }}"></i>
                    @php
                        $newUsersCount = \App\Models\User::whereDate('created_at', today())->count();
                    @endphp
                    @if($newUsersCount > 0)
                    <span class="absolute -right-2 -top-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center animate-bounce text-[10px]">
                        {{ $newUsersCount }}
                    </span>
                    @endif
                </div>
                <span>Users</span>
                @if($newUsersCount > 0)
                <span class="ml-auto text-xs font-bold text-red-500 animate-pulse">New</span>
                @endif
            </a>
            
            <a href="{{ route('admin.roles.index') }}" 
               class="group flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gradient-to-r hover:from-blue-50 hover:to-blue-100/30 hover:text-blue-600 transition-all duration-200 {{ request()->routeIs('admin.roles.*') ? 'bg-gradient-to-r from-blue-50 to-blue-100/30 text-blue-600 border-r-2 border-blue-600' : '' }}">
                <i class="fas fa-user-tag mr-3 w-5 {{ request()->routeIs('admin.roles.*') ? 'text-blue-600' : 'text-gray-500 group-hover:text-blue-600' }}"></i>
                <span>Roles & Permissions</span>
            </a>
            
            <a href="{{ route('admin.categories.index') }}" 
               class="group flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gradient-to-r hover:from-blue-50 hover:to-blue-100/30 hover:text-blue-600 transition-all duration-200 {{ request()->routeIs('admin.categories.*') ? 'bg-gradient-to-r from-blue-50 to-blue-100/30 text-blue-600 border-r-2 border-blue-600' : '' }}">
                <i class="fas fa-tags mr-3 w-5 {{ request()->routeIs('admin.categories.*') ? 'text-blue-600' : 'text-gray-500 group-hover:text-blue-600' }}"></i>
                <span>Categories</span>
            </a>
            
            <a href="{{ route('admin.medicines.index') }}" 
               class="group flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gradient-to-r hover:from-blue-50 hover:to-blue-100/30 hover:text-blue-600 transition-all duration-200 {{ request()->routeIs('admin.medicines.*') ? 'bg-gradient-to-r from-blue-50 to-blue-100/30 text-blue-600 border-r-2 border-blue-600' : '' }}">
                <div class="relative">
                    <i class="fas fa-pills mr-3 w-5 {{ request()->routeIs('admin.medicines.*') ? 'text-blue-600' : 'text-gray-500 group-hover:text-blue-600' }}"></i>
                    @php
                 $lowStockCount = \App\Models\Medicine::where('stock_quantity', '<', 10)->count();
                    @endphp
                    @if($lowStockCount > 0)
                    <span class="absolute -right-2 -top-2 bg-amber-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center animate-pulse text-[10px]">
                        {{ $lowStockCount }}
                    </span>
                    @endif
                </div>
                <span>Medicines</span>
                @if($lowStockCount > 0)
                <span class="ml-auto text-xs font-bold text-amber-600 animate-pulse">Low</span>
                @endif
            </a>
            
            <a href="{{ route('admin.orders.index') }}" 
               class="group flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gradient-to-r hover:from-blue-50 hover:to-blue-100/30 hover:text-blue-600 transition-all duration-200 {{ request()->routeIs('admin.orders.*') ? 'bg-gradient-to-r from-blue-50 to-blue-100/30 text-blue-600 border-r-2 border-blue-600' : '' }}">
                <div class="relative">
                    <i class="fas fa-shopping-cart mr-3 w-5 {{ request()->routeIs('admin.orders.*') ? 'text-blue-600' : 'text-gray-500 group-hover:text-blue-600' }}"></i>
                    @php
                        $pendingOrdersCount = \App\Models\Order::where('status', 'pending')->count();
                    @endphp
                    @if($pendingOrdersCount > 0)
                    <span class="absolute -right-2 -top-2 bg-green-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center animate-bounce text-[10px]">
                        {{ $pendingOrdersCount }}
                    </span>
                    @endif
                </div>
                <span>Orders</span>
                @if($pendingOrdersCount > 0)
                <span class="ml-auto text-xs font-bold text-green-600 animate-pulse">{{ $pendingOrdersCount }}</span>
                @endif
            </a>
        </nav>
    </div>
    
    <!-- Logout -->
    <div class="absolute bottom-0 w-full p-4 border-t bg-gradient-to-r from-white to-blue-50/30">
        <form action="{{ route('logout') }}" method="POST" id="logout-form">
            @csrf
            <button type="submit" 
                    class="group flex items-center w-full px-4 py-3 text-gray-700 rounded-lg hover:bg-gradient-to-r hover:from-red-50 hover:to-red-100/30 hover:text-red-600 transition-all duration-200 border border-red-100 hover:border-red-200">
                <i class="fas fa-sign-out-alt mr-3 w-5 text-red-500 group-hover:text-red-600"></i>
                <span>Logout</span>
                <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                    <i class="fas fa-arrow-right text-xs text-red-400"></i>
                </div>
            </button>
        </form>
        
        <!-- Version Info -->
        <div class="text-center text-gray-500 text-xs mt-3">
            <p>PharmaCare v2.1.0</p>
            <p class="text-[10px] mt-1">{{ date('Y') }} © All rights reserved</p>
        </div>
    </div>
</div>

<style>
    #sidebar {
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    /* Custom scrollbar for sidebar */
    .sidebar nav {
        max-height: calc(100vh - 320px);
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: #dbeafe #f1f5f9;
    }
    
    .sidebar nav::-webkit-scrollbar {
        width: 4px;
    }
    
    .sidebar nav::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }
    
    .sidebar nav::-webkit-scrollbar-thumb {
        background: #dbeafe;
        border-radius: 10px;
    }
    
    /* Active link indicator */
    .sidebar a.active {
        position: relative;
    }
    
    .sidebar a.active::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 4px;
        height: 70%;
        background: linear-gradient(to bottom, #3b82f6, #1d4ed8);
        border-radius: 0 4px 4px 0;
    }
</style>