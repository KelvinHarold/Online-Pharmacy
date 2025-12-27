@extends('layouts.admin')

@section('title', 'User Details')
@section('page-title', 'User Details')

@section('content')
<!-- Animated Background -->
<div class="relative min-h-screen overflow-hidden">
    <!-- Gradient Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50"></div>
    
    <!-- Floating Elements -->
    <div class="absolute top-20 left-10 w-72 h-72 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    <div class="absolute bottom-20 right-10 w-72 h-72 bg-green-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    <div class="absolute top-1/2 left-1/4 w-64 h-64 bg-purple-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    
    <div class="relative z-10">
        <!-- Header Section -->
        <section class="py-6">
            <div class="container mx-auto px-4">
                <div class="mb-8 slide-in-down" style="--slide-delay: 0.1s">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-14 h-14 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                                    <i class="fas fa-user-circle text-white text-xl"></i>
                                </div>
                                <div>
                                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900">User Details</h1>
                                    <p class="text-gray-600 mt-2">View user information and activities</p>
                                </div>
                            </div>
                            
                            <!-- User Badge -->
                            <div class="inline-flex items-center gap-3 px-4 py-2 bg-gradient-to-r from-blue-100 to-blue-200 rounded-xl">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                    <i class="fas fa-id-card text-white text-xs"></i>
                                </div>
                                <div>
                                    <span class="font-medium text-blue-800">User ID: #{{ $user->id }}</span>
                                    <span class="text-sm text-blue-600 ml-2">{{ $user->created_at->format('M d, Y') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <a href="{{ route('admin.users.edit', $user) }}" 
                               class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-bold rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 group">
                                <i class="fas fa-edit group-hover:rotate-12 transition-transform"></i>
                                Edit User
                            </a>
                            <a href="{{ route('admin.users.index') }}" 
                               class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 font-bold rounded-xl hover:from-gray-200 hover:to-gray-300 transition-all duration-300 transform hover:-translate-y-1">
                                <i class="fas fa-arrow-left"></i>
                                Back to Users
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Content -->
        <section class="py-6">
            <div class="container mx-auto px-4">
                <div class="max-w-6xl mx-auto">
                    <!-- User Profile Header -->
                    <div class="bg-gradient-to-b from-white to-blue-50 rounded-2xl shadow-xl overflow-hidden border border-blue-100 mb-8 slide-in-up" style="--slide-delay: 0.2s">
                        <div class="p-8">
                            <div class="flex flex-col md:flex-row items-center md:items-start gap-8">
                                <!-- Avatar -->
                                <div class="relative">
                                    <div class="w-32 h-32 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                                        <i class="fas fa-user-circle text-white text-7xl"></i>
                                    </div>
                                    @if($user->is_active)
                                    <div class="absolute -bottom-2 -right-2 w-8 h-8 rounded-full bg-gradient-to-r from-green-400 to-green-600 flex items-center justify-center animate-pulse">
                                        <i class="fas fa-check text-white text-xs"></i>
                                    </div>
                                    @endif
                                </div>
                                
                                <!-- User Info -->
                                <div class="flex-1">
                                    <div class="flex flex-col md:flex-row md:items-center justify-between mb-6">
                                        <div>
                                            <h2 class="text-3xl font-bold text-gray-900 mb-2">{{ $user->name }}</h2>
                                            <div class="flex flex-wrap items-center gap-4">
                                                <div class="flex items-center text-gray-600">
                                                    <i class="fas fa-envelope text-blue-500 mr-2"></i>
                                                    {{ $user->email }}
                                                </div>
                                                @if($user->phone)
                                                <div class="flex items-center text-gray-600">
                                                    <i class="fas fa-phone text-green-500 mr-2"></i>
                                                    {{ $user->phone }}
                                                </div>
                                                @endif
                                                @if($user->gender)
                                                <div class="flex items-center text-gray-600">
                                                    <i class="fas fa-{{ $user->gender == 'male' ? 'mars' : 'venus' }} text-purple-500 mr-2"></i>
                                                    {{ ucfirst($user->gender) }}
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <!-- Status Badge -->
                                        <div class="mt-4 md:mt-0">
                                            @if($user->is_active)
                                            <span class="px-4 py-2 text-sm font-bold rounded-full bg-gradient-to-r from-green-500 to-emerald-600 text-white flex items-center gap-2">
                                                <div class="w-2 h-2 bg-white rounded-full animate-pulse"></div>
                                                Active Account
                                            </span>
                                            @else
                                            <span class="px-4 py-2 text-sm font-bold rounded-full bg-gradient-to-r from-red-500 to-pink-600 text-white flex items-center gap-2">
                                                <i class="fas fa-ban"></i>
                                                Inactive Account
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <!-- Account Meta -->
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-4 rounded-xl">
                                            <div class="text-sm font-medium text-blue-700 mb-1">Member Since</div>
                                            <div class="text-lg font-bold text-blue-800">{{ $user->created_at->format('F d, Y') }}</div>
                                            <div class="text-xs text-blue-600 mt-1">{{ $user->created_at->diffForHumans() }}</div>
                                        </div>
                                        
                                        <div class="bg-gradient-to-r from-green-50 to-green-100 p-4 rounded-xl">
                                            <div class="text-sm font-medium text-green-700 mb-1">Last Updated</div>
                                            <div class="text-lg font-bold text-green-800">{{ $user->updated_at->format('F d, Y') }}</div>
                                            <div class="text-xs text-green-600 mt-1">{{ $user->updated_at->diffForHumans() }}</div>
                                        </div>
                                        
                                        <div class="bg-gradient-to-r from-purple-50 to-purple-100 p-4 rounded-xl">
                                            <div class="text-sm font-medium text-purple-700 mb-1">Email Status</div>
                                            @if($user->email_verified_at)
                                            <div class="text-lg font-bold text-purple-800 flex items-center gap-2">
                                                <i class="fas fa-check-circle"></i>
                                                Verified
                                            </div>
                                            <div class="text-xs text-purple-600 mt-1">{{ $user->email_verified_at->format('M d, Y') }}</div>
                                            @else
                                            <div class="text-lg font-bold text-red-600 flex items-center gap-2">
                                                <i class="fas fa-times-circle"></i>
                                                Not Verified
                                            </div>
                                            <div class="text-xs text-red-600 mt-1">Verification pending</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- User Information Grid -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                        <!-- Personal Information Card -->
                        <div class="bg-gradient-to-b from-white to-blue-50 rounded-2xl shadow-xl overflow-hidden border border-blue-100 slide-in-left" style="--slide-delay: 0.3s">
                            <div class="px-8 py-6 bg-gradient-to-r from-blue-50 to-white border-b border-blue-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                        <i class="fas fa-user text-white"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-900">Personal Information</h3>
                                        <p class="text-gray-600">Basic user details</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-6">
                                <div class="space-y-6">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between p-4 bg-gradient-to-r from-gray-50 to-white rounded-xl border border-gray-200">
                                        <div>
                                            <div class="text-sm font-medium text-gray-500">Full Name</div>
                                            <div class="text-lg font-bold text-gray-900 mt-1">{{ $user->name }}</div>
                                        </div>
                                        <div class="mt-2 sm:mt-0">
                                            <i class="fas fa-user-tag text-blue-500 text-xl"></i>
                                        </div>
                                    </div>
                                    
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between p-4 bg-gradient-to-r from-gray-50 to-white rounded-xl border border-gray-200">
                                        <div>
                                            <div class="text-sm font-medium text-gray-500">Email Address</div>
                                            <div class="text-lg font-bold text-gray-900 mt-1">{{ $user->email }}</div>
                                        </div>
                                        <div class="mt-2 sm:mt-0">
                                            <i class="fas fa-envelope text-blue-500 text-xl"></i>
                                        </div>
                                    </div>
                                    
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between p-4 bg-gradient-to-r from-gray-50 to-white rounded-xl border border-gray-200">
                                        <div>
                                            <div class="text-sm font-medium text-gray-500">Phone Number</div>
                                            <div class="text-lg font-bold text-gray-900 mt-1">{{ $user->phone ?? 'Not provided' }}</div>
                                        </div>
                                        <div class="mt-2 sm:mt-0">
                                            <i class="fas fa-phone text-green-500 text-xl"></i>
                                        </div>
                                    </div>
                                    
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between p-4 bg-gradient-to-r from-gray-50 to-white rounded-xl border border-gray-200">
                                        <div>
                                            <div class="text-sm font-medium text-gray-500">Gender</div>
                                            <div class="text-lg font-bold text-gray-900 mt-1">{{ $user->gender ? ucfirst($user->gender) : 'Not specified' }}</div>
                                        </div>
                                        <div class="mt-2 sm:mt-0">
                                            <i class="fas fa-{{ $user->gender == 'male' ? 'mars' : ($user->gender == 'female' ? 'venus' : 'genderless') }} text-purple-500 text-xl"></i>
                                        </div>
                                    </div>
                                    
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between p-4 bg-gradient-to-r from-gray-50 to-white rounded-xl border border-gray-200">
                                        <div>
                                            <div class="text-sm font-medium text-gray-500">Date of Birth</div>
                                            <div class="text-lg font-bold text-gray-900 mt-1">
                                                @if($user->date_of_birth)
                                                    {{ $user->date_of_birth->format('F d, Y') }}
                                                @else
                                                    Not specified
                                                @endif
                                            </div>
                                        </div>
                                        <div class="mt-2 sm:mt-0">
                                            <i class="fas fa-birthday-cake text-yellow-500 text-xl"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Account Information Card -->
                        <div class="bg-gradient-to-b from-white to-green-50 rounded-2xl shadow-xl overflow-hidden border border-green-100 slide-in-right" style="--slide-delay: 0.3s">
                            <div class="px-8 py-6 bg-gradient-to-r from-green-50 to-white border-b border-green-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-green-500 to-emerald-600 flex items-center justify-center">
                                        <i class="fas fa-chart-line text-white"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-900">Account Statistics</h3>
                                        <p class="text-gray-600">User activity and metrics</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-6">
                                <div class="space-y-6">
                                    @php
                                        $orderCount = $user->orders()->count();
                                        $totalSpent = $user->orders()->where('status', '!=', 'cancelled')->sum('total_amount');
                                        $avgOrder = $orderCount > 0 ? $totalSpent / $orderCount : 0;
                                    @endphp
                                    
                                    <div class="grid grid-cols-2 gap-4">
                                        <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-4 rounded-xl text-center">
                                            <div class="text-3xl font-bold text-blue-600">{{ $orderCount }}</div>
                                            <div class="text-sm text-blue-700 mt-1">Total Orders</div>
                                        </div>
                                        
                                        <div class="bg-gradient-to-r from-green-50 to-green-100 p-4 rounded-xl text-center">
                                            <div class="text-3xl font-bold text-green-600">${{ number_format($totalSpent, 2) }}</div>
                                            <div class="text-sm text-green-700 mt-1">Total Spent</div>
                                        </div>
                                    </div>
                                    
                                    <div class="grid grid-cols-2 gap-4">
                                        <div class="bg-gradient-to-r from-purple-50 to-purple-100 p-4 rounded-xl text-center">
                                            <div class="text-3xl font-bold text-purple-600">${{ number_format($avgOrder, 2) }}</div>
                                            <div class="text-sm text-purple-700 mt-1">Avg. Order</div>
                                        </div>
                                        
                                        <div class="bg-gradient-to-r from-orange-50 to-orange-100 p-4 rounded-xl text-center">
                                            <div class="text-3xl font-bold text-orange-600">
                                                {{ $user->orders()->where('status', 'pending')->count() }}
                                            </div>
                                            <div class="text-sm text-orange-700 mt-1">Pending Orders</div>
                                        </div>
                                    </div>
                                    
                                    <div class="p-4 bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl">
                                        <div class="text-sm font-medium text-gray-700 mb-2">Account Creation</div>
                                        <div class="text-lg font-bold text-gray-900">{{ $user->created_at->format('F d, Y') }}</div>
                                        <div class="text-sm text-gray-600 mt-1">{{ $user->created_at->diffForHumans() }}</div>
                                    </div>
                                    
                                    <div class="p-4 bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl">
                                        <div class="text-sm font-medium text-gray-700 mb-2">Last Activity</div>
                                        <div class="text-lg font-bold text-gray-900">{{ $user->updated_at->format('F d, Y') }}</div>
                                        <div class="text-sm text-gray-600 mt-1">{{ $user->updated_at->diffForHumans() }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Address Card -->
                    @if($user->address)
                    <div class="bg-gradient-to-b from-white to-yellow-50 rounded-2xl shadow-xl overflow-hidden border border-yellow-100 mb-8 slide-in-up" style="--slide-delay: 0.4s">
                        <div class="px-8 py-6 bg-gradient-to-r from-yellow-50 to-white border-b border-yellow-200">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-yellow-500 to-orange-600 flex items-center justify-center">
                                    <i class="fas fa-map-marker-alt text-white"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900">Address Information</h3>
                                    <p class="text-gray-600">User's shipping address</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-8">
                            <div class="bg-gradient-to-r from-yellow-50 to-orange-50 p-6 rounded-xl border border-yellow-200">
                                <div class="flex items-start">
                                    <i class="fas fa-home text-yellow-600 text-2xl mr-4 mt-1"></i>
                                    <div>
                                        <h4 class="font-bold text-gray-900 mb-2">Shipping Address</h4>
                                        <p class="text-gray-800 text-lg leading-relaxed">{{ $user->address }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Roles & Permissions Card -->
                    <div class="bg-gradient-to-b from-white to-purple-50 rounded-2xl shadow-xl overflow-hidden border border-purple-100 mb-8 slide-in-up" style="--slide-delay: 0.5s">
                        <div class="px-8 py-6 bg-gradient-to-r from-purple-50 to-white border-b border-purple-200">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-purple-500 to-pink-600 flex items-center justify-center">
                                    <i class="fas fa-user-shield text-white"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900">Roles & Permissions</h3>
                                    <p class="text-gray-600">User access and permissions</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-8">
                            <!-- Assigned Roles -->
                            <div class="mb-8">
                                <h4 class="text-lg font-bold text-gray-900 mb-4">Assigned Roles</h4>
                                @if($user->roles->count() > 0)
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                    @foreach($user->roles as $role)
                                    <div class="bg-gradient-to-r from-purple-50 to-purple-100 p-5 rounded-xl border-2 border-purple-200">
                                        <div class="flex items-center justify-between mb-3">
                                            <div>
                                                <h5 class="font-bold text-purple-800 text-lg">{{ $role->name }}</h5>
                                                <div class="text-sm text-purple-600 mt-1">
                                                    <i class="fas fa-shield-alt text-xs mr-2"></i>
                                                    {{ $role->permissions->count() }} permissions
                                                </div>
                                            </div>
                                            <div class="text-purple-600">
                                                <i class="fas fa-check-circle text-2xl"></i>
                                            </div>
                                        </div>
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($role->permissions->take(3) as $permission)
                                            <span class="px-2 py-1 bg-purple-200 text-purple-700 text-xs rounded">
                                                {{ Str::limit($permission->name, 15) }}
                                            </span>
                                            @endforeach
                                            @if($role->permissions->count() > 3)
                                            <span class="px-2 py-1 bg-gray-200 text-gray-600 text-xs rounded">
                                                +{{ $role->permissions->count() - 3 }} more
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                @else
                                <div class="p-6 bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl text-center">
                                    <i class="fas fa-user-slash text-gray-400 text-4xl mb-4"></i>
                                    <p class="text-gray-600 font-medium">No roles assigned</p>
                                    <p class="text-gray-500 text-sm mt-1">This user doesn't have any assigned roles</p>
                                </div>
                                @endif
                            </div>
                            
                            <!-- Direct Permissions -->
                            <div>
                                <h4 class="text-lg font-bold text-gray-900 mb-4">Direct Permissions</h4>
                                @if($user->permissions->count() > 0)
                                <div class="p-5 bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl">
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($user->permissions as $permission)
                                        <span class="px-3 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white text-sm font-bold rounded-full flex items-center gap-2">
                                            <i class="fas fa-key text-xs"></i>
                                            {{ $permission->name }}
                                        </span>
                                        @endforeach
                                    </div>
                                </div>
                                @else
                                <div class="p-4 bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl">
                                    <p class="text-gray-600 text-center">No direct permissions assigned. All permissions come from roles.</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Recent Orders Card -->
                    <div class="bg-gradient-to-b from-white to-red-50 rounded-2xl shadow-xl overflow-hidden border border-red-100 slide-in-up" style="--slide-delay: 0.6s">
                        <div class="px-8 py-6 bg-gradient-to-r from-red-50 to-white border-b border-red-200">
                            <div class="flex flex-col md:flex-row md:items-center justify-between">
                                <div class="flex items-center gap-4 mb-4 md:mb-0">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-red-500 to-pink-600 flex items-center justify-center">
                                        <i class="fas fa-shopping-bag text-white"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-900">Recent Orders</h3>
                                        <p class="text-gray-600">User's order history</p>
                                    </div>
                                </div>
                                <a href="{{ route('admin.orders.index') }}?user={{ $user->id }}" 
                                   class="inline-flex items-center gap-2 text-red-600 hover:text-red-800 font-bold group">
                                    View All Orders
                                    <i class="fas fa-arrow-right group-hover:translate-x-2 transition-transform"></i>
                                </a>
                            </div>
                        </div>
                        
                        <div class="p-8">
                            @php
                                $userOrders = $user->orders()->latest()->take(5)->get();
                            @endphp
                            
                            @if($userOrders->count() > 0)
                            <div class="overflow-x-auto rounded-xl">
                                <table class="w-full">
                                    <thead>
                                        <tr class="bg-gradient-to-r from-gray-50 to-gray-100">
                                            <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">Order #</th>
                                            <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">Date</th>
                                            <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">Amount</th>
                                            <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">Items</th>
                                            <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">Status</th>
                                            <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach($userOrders as $order)
                                        <tr class="hover:bg-gradient-to-r hover:from-red-50 hover:to-white transition-colors duration-150">
                                            <td class="px-6 py-4">
                                                <a href="{{ route('admin.orders.show', $order) }}" 
                                                   class="font-bold text-blue-600 hover:text-blue-800 hover:underline group">
                                                    {{ $order->order_number }}
                                                    <i class="fas fa-external-link-alt ml-2 text-xs opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                                </a>
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-900">
                                                {{ $order->created_at->format('M d, Y') }}
                                                <div class="text-xs text-gray-500">{{ $order->created_at->format('h:i A') }}</div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-lg font-bold text-green-600">{{ $order->formatted_total }}</div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm text-gray-900">{{ $order->items->count() }} items</div>
                                                <div class="text-xs text-gray-500">{{ $order->items->sum('quantity') }} units</div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <span class="px-3 py-1.5 text-xs font-bold rounded-full {{ $order->status_badge }}">
                                                    {{ ucfirst($order->status) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <a href="{{ route('admin.orders.show', $order) }}" 
                                                   class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 text-sm">
                                                    <i class="fas fa-eye"></i>
                                                    View
                                                </a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @else
                            <div class="p-8 text-center">
                                <div class="w-20 h-20 rounded-full bg-gradient-to-r from-gray-100 to-gray-200 flex items-center justify-center mx-auto mb-6">
                                    <i class="fas fa-shopping-cart text-gray-300 text-3xl"></i>
                                </div>
                                <h4 class="text-xl font-bold text-gray-700 mb-2">No Orders Yet</h4>
                                <p class="text-gray-500">This user hasn't placed any orders yet.</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- Font Awesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* Animation keyframes */
    @keyframes slideInFromLeft {
        from {
            opacity: 0;
            transform: translateX(-50px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    @keyframes slideInFromRight {
        from {
            opacity: 0;
            transform: translateX(50px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    @keyframes slideInFromUp {
        from {
            opacity: 0;
            transform: translateY(50px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes slideInFromDown {
        from {
            opacity: 0;
            transform: translateY(-50px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* Animation classes */
    .slide-in-left {
        opacity: 0;
        animation: slideInFromLeft 0.8s ease-out forwards;
        animation-delay: var(--slide-delay, 0s);
    }
    
    .slide-in-right {
        opacity: 0;
        animation: slideInFromRight 0.8s ease-out forwards;
        animation-delay: var(--slide-delay, 0s);
    }
    
    .slide-in-up {
        opacity: 0;
        animation: slideInFromUp 0.8s ease-out forwards;
        animation-delay: var(--slide-delay, 0s);
    }
    
    .slide-in-down {
        opacity: 0;
        animation: slideInFromDown 0.8s ease-out forwards;
        animation-delay: var(--slide-delay, 0s);
    }
    
    /* Status badges */
    .bg-pending {
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        color: white;
    }
    
    .bg-approved {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }
    
    .bg-cancelled {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
    }
    
    .bg-processing {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        color: white;
    }
    
    .bg-delivered {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        color: white;
    }
    
    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    
    ::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }
    
    ::-webkit-scrollbar-thumb {
        background: linear-gradient(to bottom, #3b82f6, #8b5cf6);
        border-radius: 4px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(to bottom, #2563eb, #7c3aed);
    }
</style>

<!-- JavaScript for scroll animations -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const element = entry.target;
                    const delay = getComputedStyle(element).getPropertyValue('--slide-delay') || '0s';
                    
                    setTimeout(() => {
                        element.style.opacity = '1';
                        element.style.transform = 'translateY(0)';
                        element.style.transform = 'translateX(0)';
                    }, parseFloat(delay) * 1000);
                    
                    observer.unobserve(element);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        document.querySelectorAll('.slide-in-left, .slide-in-right, .slide-in-up, .slide-in-down').forEach(el => {
            observer.observe(el);
        });
        
        // Add hover effects to cards
        const cards = document.querySelectorAll('.bg-gradient-to-b');
        cards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-8px)';
                this.style.boxShadow = '0 20px 40px rgba(0, 0, 0, 0.1)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = '';
            });
        });
    });
</script>
@endsection