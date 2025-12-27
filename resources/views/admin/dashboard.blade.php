@extends('layouts.admin')

@section('title', 'Dashboard - Admin Panel')
@section('page-title', 'Dashboard')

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
        <!-- Welcome Header -->
        <div class="mb-10 slide-in-down" style="--slide-delay: 0.1s">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-4xl font-bold text-gray-900">Welcome back, Admin!</h1>
                    <p class="text-gray-600 mt-2">Here's what's happening with your pharmacy today.</p>
                </div>
                <div class="flex items-center gap-3 px-4 py-2 bg-gradient-to-r from-blue-100 to-purple-100 rounded-full">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                        <i class="fas fa-chart-line text-white text-sm"></i>
                    </div>
                    <span class="font-medium text-gray-800">Real-time Dashboard</span>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
            <!-- Total Orders Card -->
            <div class="bg-gradient-to-br from-white to-blue-50 rounded-2xl shadow-xl p-6 border border-blue-100 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 slide-in-left" style="--slide-delay: 0.2s">
                <div class="flex items-center">
                    <div class="p-4 rounded-xl bg-gradient-to-r from-blue-500 to-blue-600 mr-5">
                        <i class="fas fa-shopping-cart text-2xl text-white"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-600">Total Orders</p>
                        <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total_orders'] }}</h3>
                    </div>
                    <div class="text-right">
                        <div class="text-xs font-medium text-blue-600 bg-blue-100 px-2 py-1 rounded-full">
                            All Time
                        </div>
                        <div class="text-xs text-gray-500 mt-2">Today: {{ $stats['today_orders'] ?? 0 }}</div>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-blue-100">
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-arrow-up text-green-500 mr-2"></i>
                        <span>From last month</span>
                    </div>
                </div>
            </div>

            <!-- Pending Orders Card -->
            <div class="bg-gradient-to-br from-white to-yellow-50 rounded-2xl shadow-xl p-6 border border-yellow-100 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 slide-in-left" style="--slide-delay: 0.3s">
                <div class="flex items-center">
                    <div class="p-4 rounded-xl bg-gradient-to-r from-yellow-500 to-orange-600 mr-5">
                        <i class="fas fa-clock text-2xl text-white"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-600">Pending Orders</p>
                        <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['pending_orders'] }}</h3>
                    </div>
                    <div class="text-right">
                        <div class="text-xs font-medium text-yellow-600 bg-yellow-100 px-2 py-1 rounded-full animate-pulse">
                            Requires Action
                        </div>
                        <div class="text-xs text-gray-500 mt-2">Needs approval</div>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-yellow-100">
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-exclamation-triangle text-yellow-500 mr-2 animate-pulse"></i>
                        <span>Requires immediate attention</span>
                    </div>
                </div>
            </div>

            <!-- Total Customers Card -->
            <div class="bg-gradient-to-br from-white to-green-50 rounded-2xl shadow-xl p-6 border border-green-100 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 slide-in-left" style="--slide-delay: 0.4s">
                <div class="flex items-center">
                    <div class="p-4 rounded-xl bg-gradient-to-r from-green-500 to-emerald-600 mr-5">
                        <i class="fas fa-users text-2xl text-white"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-600">Total Customers</p>
                        <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total_customers'] }}</h3>
                    </div>
                    <div class="text-right">
                        <div class="text-xs font-medium text-green-600 bg-green-100 px-2 py-1 rounded-full">
                            Active Users
                        </div>
                        <div class="text-xs text-gray-500 mt-2">This month: {{ $stats['new_customers'] ?? 0 }}</div>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-green-100">
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-user-plus text-blue-500 mr-2"></i>
                        <span>New customers this month</span>
                    </div>
                </div>
            </div>

            <!-- Total Medicines Card -->
            <div class="bg-gradient-to-br from-white to-purple-50 rounded-2xl shadow-xl p-6 border border-purple-100 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 slide-in-right" style="--slide-delay: 0.2s">
                <div class="flex items-center">
                    <div class="p-4 rounded-xl bg-gradient-to-r from-purple-500 to-pink-600 mr-5">
                        <i class="fas fa-pills text-2xl text-white"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-600">Total Medicines</p>
                        <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total_medicines'] }}</h3>
                    </div>
                    <div class="text-right">
                        <div class="text-xs font-medium text-purple-600 bg-purple-100 px-2 py-1 rounded-full">
                            Inventory
                        </div>
                        <div class="text-xs text-gray-500 mt-2">Active products</div>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-purple-100">
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-capsules text-purple-500 mr-2"></i>
                        <span>Available in stock</span>
                    </div>
                </div>
            </div>

            <!-- Categories Card -->
            <div class="bg-gradient-to-br from-white to-indigo-50 rounded-2xl shadow-xl p-6 border border-indigo-100 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 slide-in-right" style="--slide-delay: 0.3s">
                <div class="flex items-center">
                    <div class="p-4 rounded-xl bg-gradient-to-r from-indigo-500 to-blue-600 mr-5">
                        <i class="fas fa-tags text-2xl text-white"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-600">Categories</p>
                        <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total_categories'] }}</h3>
                    </div>
                    <div class="text-right">
                        <div class="text-xs font-medium text-indigo-600 bg-indigo-100 px-2 py-1 rounded-full">
                            Product Groups
                        </div>
                        <div class="text-xs text-gray-500 mt-2">Medicine types</div>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-indigo-100">
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-layer-group text-indigo-500 mr-2"></i>
                        <span>Active categories</span>
                    </div>
                </div>
            </div>

            <!-- Low Stock Medicines Card -->
            <div class="bg-gradient-to-br from-white to-red-50 rounded-2xl shadow-xl p-6 border border-red-100 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 slide-in-right" style="--slide-delay: 0.4s">
                <div class="flex items-center">
                    <div class="p-4 rounded-xl bg-gradient-to-r from-red-500 to-pink-600 mr-5">
                        <i class="fas fa-exclamation-triangle text-2xl text-white"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-600">Low Stock Medicines</p>
                        <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['low_stock_medicines'] }}</h3>
                    </div>
                    <div class="text-right">
                        <div class="text-xs font-medium text-red-600 bg-red-100 px-2 py-1 rounded-full animate-pulse">
                            Urgent
                        </div>
                        <div class="text-xs text-gray-500 mt-2">Needs restocking</div>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-red-100">
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-bell text-red-500 mr-2 animate-pulse"></i>
                        <span class="text-red-600 font-medium">Immediate action required</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts & Recent Data -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-10">
            <!-- Recent Orders -->
            <div class="bg-gradient-to-b from-white to-gray-50 rounded-2xl shadow-xl overflow-hidden border border-gray-200 slide-in-left" style="--slide-delay: 0.5s">
                <div class="px-8 py-6 bg-gradient-to-r from-blue-50 to-white border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                                <i class="fas fa-shopping-bag text-white"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-900">Recent Orders</h3>
                                <p class="text-gray-600">Latest customer orders</p>
                            </div>
                        </div>
                        <div class="text-sm font-medium text-blue-600 bg-blue-100 px-3 py-1 rounded-full">
                            Live Updates
                        </div>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="overflow-x-auto rounded-xl">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gradient-to-r from-gray-50 to-gray-100">
                                    <th class="py-4 px-6 text-left text-sm font-bold text-gray-700">Order ID</th>
                                    <th class="py-4 px-6 text-left text-sm font-bold text-gray-700">Customer</th>
                                    <th class="py-4 px-6 text-left text-sm font-bold text-gray-700">Status</th>
                                    <th class="py-4 px-6 text-left text-sm font-bold text-gray-700">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($recent_orders as $order)
                                <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-white transition-colors duration-150">
                                    <td class="py-4 px-6">
                                        <a href="{{ route('admin.orders.show', $order) }}" 
                                           class="font-bold text-blue-600 hover:text-blue-800 hover:underline group">
                                            #{{ $order->id }}
                                            <i class="fas fa-external-link-alt ml-2 text-xs opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                        </a>
                                    </td>
                                    <td class="py-4 px-6">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-100 to-blue-200 flex items-center justify-center mr-3">
                                                <i class="fas fa-user text-blue-600 text-xs"></i>
                                            </div>
                                            <span class="font-medium text-gray-800">{{ $order->user->name ?? 'N/A' }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="px-3 py-1.5 text-xs font-bold rounded-full {{ $order->status == 'completed' ? 'bg-gradient-to-r from-green-400 to-green-600 text-white' : '' }}
                                            {{ $order->status == 'pending' ? 'bg-gradient-to-r from-yellow-400 to-yellow-600 text-white' : '' }}
                                            {{ $order->status == 'cancelled' ? 'bg-gradient-to-r from-red-400 to-red-600 text-white' : '' }}
                                            {{ $order->status == 'processing' ? 'bg-gradient-to-r from-blue-400 to-blue-600 text-white' : '' }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-sm text-gray-600">
                                        {{ $order->created_at->format('M d, Y') }}
                                        <div class="text-xs text-gray-400">{{ $order->created_at->format('h:i A') }}</div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center">
                                        <div class="flex flex-col items-center">
                                            <div class="w-16 h-16 rounded-full bg-gradient-to-r from-gray-100 to-gray-200 flex items-center justify-center mb-4">
                                                <i class="fas fa-shopping-cart text-gray-400 text-2xl"></i>
                                            </div>
                                            <p class="text-gray-500 font-medium">No orders found</p>
                                            <p class="text-gray-400 text-sm mt-1">New orders will appear here</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-6 pt-4 border-t border-gray-200">
                        <a href="{{ route('admin.orders.index') }}" 
                           class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium group">
                            View all orders
                            <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Medicines -->
            <div class="bg-gradient-to-b from-white to-gray-50 rounded-2xl shadow-xl overflow-hidden border border-gray-200 slide-in-right" style="--slide-delay: 0.5s">
                <div class="px-8 py-6 bg-gradient-to-r from-green-50 to-white border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-green-500 to-emerald-600 flex items-center justify-center">
                                <i class="fas fa-pills text-white"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-900">Recent Medicines</h3>
                                <p class="text-gray-600">Latest added products</p>
                            </div>
                        </div>
                        <div class="text-sm font-medium text-green-600 bg-green-100 px-3 py-1 rounded-full">
                            Inventory
                        </div>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="overflow-x-auto rounded-xl">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gradient-to-r from-gray-50 to-gray-100">
                                    <th class="py-4 px-6 text-left text-sm font-bold text-gray-700">Name</th>
                                    <th class="py-4 px-6 text-left text-sm font-bold text-gray-700">Category</th>
                                    <th class="py-4 px-6 text-left text-sm font-bold text-gray-700">Price</th>
                                    <th class="py-4 px-6 text-left text-sm font-bold text-gray-700">Stock</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($recent_medicines as $medicine)
                                <tr class="hover:bg-gradient-to-r hover:from-green-50 hover:to-white transition-colors duration-150">
                                    <td class="py-4 px-6">
                                        <a href="{{ route('admin.medicines.show', $medicine) }}" 
                                           class="font-bold text-blue-600 hover:text-blue-800 hover:underline group">
                                            {{ Str::limit($medicine->name, 20) }}
                                            <i class="fas fa-external-link-alt ml-2 text-xs opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                        </a>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="px-3 py-1 text-xs font-medium bg-gradient-to-r from-purple-50 to-purple-100 text-purple-700 rounded-full">
                                            {{ $medicine->category->name ?? 'Uncategorized' }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <div class="text-lg font-bold text-green-600">
                                            ${{ number_format($medicine->price, 2) }}
                                        </div>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="px-3 py-1.5 text-xs font-bold rounded-full 
                                            {{ $medicine->stock_quantity > 50 ? 'bg-gradient-to-r from-green-400 to-green-600 text-white' : 
                                               ($medicine->stock_quantity > 10 ? 'bg-gradient-to-r from-yellow-400 to-yellow-600 text-white' : 
                                               'bg-gradient-to-r from-red-400 to-red-600 text-white') }}">
                                            {{ $medicine->stock_quantity }} units
                                        </span>
                                        @if($medicine->stock_quantity <= 10)
                                            <div class="text-xs text-red-500 mt-1 flex items-center">
                                                <i class="fas fa-exclamation-circle mr-1 animate-pulse"></i>
                                                Low stock warning
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center">
                                        <div class="flex flex-col items-center">
                                            <div class="w-16 h-16 rounded-full bg-gradient-to-r from-gray-100 to-gray-200 flex items-center justify-center mb-4">
                                                <i class="fas fa-pills text-gray-400 text-2xl"></i>
                                            </div>
                                            <p class="text-gray-500 font-medium">No medicines found</p>
                                            <p class="text-gray-400 text-sm mt-1">Add medicines to see them here</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-6 pt-4 border-t border-gray-200">
                        <a href="{{ route('admin.medicines.index') }}" 
                           class="inline-flex items-center text-green-600 hover:text-green-800 font-medium group">
                            View all medicines
                            <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-2xl shadow-xl p-8 mb-10 slide-in-up" style="--slide-delay: 0.6s">
            <h3 class="text-2xl font-bold text-gray-900 mb-6">Quick Actions</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Removed: Create Order link since route doesn't exist -->
                
                <a href="{{ route('admin.medicines.create') }}" 
                   class="bg-white rounded-xl p-6 border border-green-200 hover:border-green-400 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 group">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-green-500 to-emerald-600 flex items-center justify-center mr-4">
                            <i class="fas fa-pills text-white"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">Add Medicine</h4>
                            <p class="text-sm text-gray-600">New product entry</p>
                        </div>
                    </div>
                    <div class="flex items-center text-green-600 group-hover:text-green-800">
                        <span>Add Product</span>
                        <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </a>
                
                <a href="{{ route('admin.categories.create') }}" 
                   class="bg-white rounded-xl p-6 border border-blue-200 hover:border-blue-400 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 group">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center mr-4">
                            <i class="fas fa-tag text-white"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">Add Category</h4>
                            <p class="text-sm text-gray-600">New category entry</p>
                        </div>
                    </div>
                    <div class="flex items-center text-blue-600 group-hover:text-blue-800">
                        <span>Create Category</span>
                        <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </a>
                
                <a href="{{ route('admin.orders.index') }}" 
                   class="bg-white rounded-xl p-6 border border-purple-200 hover:border-purple-400 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 group">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-purple-500 to-pink-600 flex items-center justify-center mr-4">
                            <i class="fas fa-shopping-bag text-white"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">Manage Orders</h4>
                            <p class="text-sm text-gray-600">View all orders</p>
                        </div>
                    </div>
                    <div class="flex items-center text-purple-600 group-hover:text-purple-800">
                        <span>View Orders</span>
                        <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </a>
            </div>
        </div>

        <!-- System Status -->
        <div class="bg-gradient-to-b from-white to-gray-50 rounded-2xl shadow-xl p-8 slide-in-up" style="--slide-delay: 0.7s">
            <h3 class="text-2xl font-bold text-gray-900 mb-6">System Status</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-gradient-to-r from-green-50 to-green-100 p-6 rounded-xl border border-green-200">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h4 class="font-bold text-gray-900">Server Status</h4>
                            <p class="text-sm text-gray-600">System health</p>
                        </div>
                        <div class="w-8 h-8 rounded-full bg-gradient-to-r from-green-400 to-green-600 flex items-center justify-center">
                            <i class="fas fa-check text-white"></i>
                        </div>
                    </div>
                    <div class="text-green-600 font-bold">Online</div>
                </div>
                
                <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-6 rounded-xl border border-blue-200">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h4 class="font-bold text-gray-900">Database</h4>
                            <p class="text-sm text-gray-600">Records count</p>
                        </div>
                        <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-400 to-blue-600 flex items-center justify-center">
                            <i class="fas fa-database text-white"></i>
                        </div>
                    </div>
                    <div class="text-blue-600 font-bold">Healthy</div>
                </div>
                
                <div class="bg-gradient-to-r from-yellow-50 to-yellow-100 p-6 rounded-xl border border-yellow-200">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h4 class="font-bold text-gray-900">Pending Tasks</h4>
                            <p class="text-sm text-gray-600">Actions required</p>
                        </div>
                        <div class="w-8 h-8 rounded-full bg-gradient-to-r from-yellow-400 to-yellow-600 flex items-center justify-center">
                            <i class="fas fa-tasks text-white"></i>
                        </div>
                    </div>
                    <div class="text-yellow-600 font-bold">{{ $stats['pending_orders'] }}</div>
                </div>
                
                <div class="bg-gradient-to-r from-purple-50 to-purple-100 p-6 rounded-xl border border-purple-200">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h4 class="font-bold text-gray-900">Response Time</h4>
                            <p class="text-sm text-gray-600">System performance</p>
                        </div>
                        <div class="w-8 h-8 rounded-full bg-gradient-to-r from-purple-400 to-purple-600 flex items-center justify-center">
                            <i class="fas fa-bolt text-white"></i>
                        </div>
                    </div>
                    <div class="text-purple-600 font-bold">Optimal</div>
                </div>
            </div>
        </div>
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
    
    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.5;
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
    
    .animate-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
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
        
        // Real-time updates simulation
        setInterval(() => {
            const stats = document.querySelectorAll('.text-3xl.font-bold');
            stats.forEach(stat => {
                const originalValue = parseInt(stat.textContent);
                if (originalValue > 0 && Math.random() > 0.7) {
                    const newValue = originalValue + Math.floor(Math.random() * 3);
                    stat.style.color = '#10b981';
                    setTimeout(() => {
                        stat.style.color = '';
                    }, 1000);
                }
            });
        }, 5000);
    });
</script>
@endsection