@extends('layouts.admin')

@section('title', 'Orders Management')
@section('page-title', 'Orders Management')

@section('content')
<!-- Animated Background -->
<div class="relative min-h-screen overflow-hidden">
    <!-- Gradient Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50"></div>
    
    <!-- Floating Elements -->
    <div class="absolute top-10 left-10 w-72 h-72 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    <div class="absolute bottom-10 right-10 w-72 h-72 bg-purple-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    <div class="absolute top-1/2 left-1/4 w-64 h-64 bg-indigo-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    
    <div class="relative z-10">
        <!-- Header Section -->
        <section class="py-8">
            <div class="container mx-auto px-4">
                <div class="mb-8 slide-in-down" style="--slide-delay: 0.1s">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-6">
                        <div class="flex items-center gap-4">
                            <div class="relative">
                                <div class="w-16 h-16 rounded-2xl bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg">
                                    <i class="fas fa-shopping-cart text-white text-2xl"></i>
                                </div>
                                <div class="absolute -top-2 -right-2 w-8 h-8 bg-gradient-to-r from-green-500 to-teal-600 rounded-full flex items-center justify-center text-white text-xs font-bold shadow-lg">
                                    {{ App\Models\Order::count() }}
                                </div>
                            </div>
                            <div>
                                <h1 class="text-3xl md:text-4xl font-bold text-gray-900">Orders Management</h1>
                                <p class="text-gray-600 mt-2">Manage all customer orders and track order status</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('admin.orders.index') }}?status=pending" 
                               class="group relative overflow-hidden px-6 py-3 bg-gradient-to-r from-yellow-500 to-orange-600 text-white font-bold rounded-xl hover:from-yellow-600 hover:to-orange-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                                <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-1000"></div>
                                <i class="fas fa-clock mr-2"></i>
                                Pending: {{ App\Models\Order::where('status', 'pending')->count() }}
                            </a>
                            <a href="{{ route('admin.orders.index') }}?status=approved" 
                               class="group relative overflow-hidden px-6 py-3 bg-gradient-to-r from-green-500 to-teal-600 text-white font-bold rounded-xl hover:from-green-600 hover:to-teal-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                                <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-1000"></div>
                                <i class="fas fa-check-circle mr-2"></i>
                                Approved: {{ App\Models\Order::where('status', 'approved')->count() }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Order Statistics Cards -->
        <section class="mb-8">
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Total Orders -->
                    <div class="bg-gradient-to-br from-white to-blue-50 rounded-2xl shadow-lg overflow-hidden border border-blue-100 transform hover:-translate-y-2 transition-all duration-300 slide-in-left" style="--slide-delay: 0.2s">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                    <i class="fas fa-shopping-cart text-white text-xl"></i>
                                </div>
                                <div class="text-right">
                                    <span class="text-3xl font-bold text-blue-700">{{ App\Models\Order::count() }}</span>
                                </div>
                            </div>
                            <p class="text-sm font-medium text-gray-700">Total Orders</p>
                            <p class="text-xs text-gray-500 mt-1">All customer orders</p>
                        </div>
                        <div class="h-1 bg-gradient-to-r from-blue-500 to-blue-600"></div>
                    </div>
                    
                    <!-- Pending Orders -->
                    <div class="bg-gradient-to-br from-white to-yellow-50 rounded-2xl shadow-lg overflow-hidden border border-yellow-100 transform hover:-translate-y-2 transition-all duration-300 slide-in-left" style="--slide-delay: 0.3s">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-yellow-500 to-orange-600 flex items-center justify-center">
                                    <i class="fas fa-clock text-white text-xl"></i>
                                </div>
                                <div class="text-right">
                                    <span class="text-3xl font-bold text-yellow-700">{{ App\Models\Order::where('status', 'pending')->count() }}</span>
                                </div>
                            </div>
                            <p class="text-sm font-medium text-gray-700">Pending Orders</p>
                            <p class="text-xs text-gray-500 mt-1">Awaiting approval</p>
                        </div>
                        <div class="h-1 bg-gradient-to-r from-yellow-500 to-orange-600"></div>
                    </div>
                    
                    <!-- Approved Orders -->
                    <div class="bg-gradient-to-br from-white to-green-50 rounded-2xl shadow-lg overflow-hidden border border-green-100 transform hover:-translate-y-2 transition-all duration-300 slide-in-left" style="--slide-delay: 0.4s">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-green-500 to-teal-600 flex items-center justify-center">
                                    <i class="fas fa-check-circle text-white text-xl"></i>
                                </div>
                                <div class="text-right">
                                    <span class="text-3xl font-bold text-green-700">{{ App\Models\Order::where('status', 'approved')->count() }}</span>
                                </div>
                            </div>
                            <p class="text-sm font-medium text-gray-700">Approved Orders</p>
                            <p class="text-xs text-gray-500 mt-1">Ready for processing</p>
                        </div>
                        <div class="h-1 bg-gradient-to-r from-green-500 to-teal-600"></div>
                    </div>
                    
                    <!-- Cancelled Orders -->
                    <div class="bg-gradient-to-br from-white to-red-50 rounded-2xl shadow-lg overflow-hidden border border-red-100 transform hover:-translate-y-2 transition-all duration-300 slide-in-left" style="--slide-delay: 0.5s">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-red-500 to-pink-600 flex items-center justify-center">
                                    <i class="fas fa-times-circle text-white text-xl"></i>
                                </div>
                                <div class="text-right">
                                    <span class="text-3xl font-bold text-red-700">{{ App\Models\Order::where('status', 'cancelled')->count() }}</span>
                                </div>
                            </div>
                            <p class="text-sm font-medium text-gray-700">Cancelled Orders</p>
                            <p class="text-xs text-gray-500 mt-1">Cancelled by users</p>
                        </div>
                        <div class="h-1 bg-gradient-to-r from-red-500 to-pink-600"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Content -->
        <section>
            <div class="container mx-auto px-4">
                <!-- Search and Filter Card -->
                <div class="bg-gradient-to-b from-white to-gray-50 rounded-2xl shadow-xl overflow-hidden border border-gray-200 mb-8 slide-in-up" style="--slide-delay: 0.6s">
                    <div class="px-8 py-6 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                <i class="fas fa-search text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-lg font-bold text-gray-900">Search & Filter Orders</h2>
                                <p class="text-gray-600">Find orders quickly with advanced filters</p>
                            </div>
                        </div>
                    </div>
                    
                    <form action="{{ route('admin.orders.index') }}" method="GET" class="p-8">
                        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 mb-6">
                            <!-- Search Input -->
                            <div class="lg:col-span-2">
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-search mr-2 text-blue-500"></i>
                                    Search Orders
                                </label>
                                <div class="relative">
                                    <input type="text" name="search" value="{{ request('search') }}" 
                                           placeholder="Search by order number, customer name..."
                                           class="w-full px-5 py-3 pl-12 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300">
                                    <div class="absolute left-4 top-3">
                                        <i class="fas fa-search text-gray-400"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Status Filter -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-tag mr-2 text-green-500"></i>
                                    Status
                                </label>
                                <select name="status" 
                                        class="w-full px-5 py-3 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-300 appearance-none">
                                    <option value="">All Status</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                            </div>
                            
                            <!-- Date Filter -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-calendar mr-2 text-purple-500"></i>
                                    Date
                                </label>
                                <div class="relative">
                                    <input type="date" name="date" value="{{ request('date') }}"
                                           class="w-full px-5 py-3 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all duration-300">
                                    <div class="absolute right-4 top-3">
                                        <i class="fas fa-calendar-alt text-gray-400"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Customer Filter -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-user mr-2 text-indigo-500"></i>
                                    Customer
                                </label>
                                <select name="user" 
                                        class="w-full px-5 py-3 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-300 appearance-none">
                                    <option value="">All Customers</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ request('user') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
                        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                            <div class="flex gap-3">
                                <button type="submit"
                                        class="group px-8 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-bold rounded-xl hover:from-blue-600 hover:to-indigo-700 transition-all duration-300 shadow-lg transform hover:-translate-y-1">
                                    <i class="fas fa-filter mr-2 group-hover:rotate-90 transition-transform"></i>
                                    Apply Filters
                                </button>
                                <a href="{{ route('admin.orders.index') }}" 
                                   class="px-8 py-3 border-2 border-gray-300 text-gray-700 font-bold rounded-xl hover:bg-gray-50 hover:border-gray-400 transition-all duration-300 transform hover:-translate-y-1">
                                    <i class="fas fa-redo mr-2"></i>
                                    Reset Filters
                                </a>
                            </div>
                            
                            <div class="px-4 py-2 bg-gradient-to-r from-gray-100 to-gray-200 text-gray-800 font-bold rounded-full">
                                <i class="fas fa-hashtag mr-2"></i>
                                {{ $orders->total() }} orders found
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Orders Table Card -->
                @if($orders->count() > 0)
                    <div class="bg-gradient-to-b from-white to-blue-50 rounded-2xl shadow-xl overflow-hidden border border-blue-100 slide-in-up" style="--slide-delay: 0.7s">
                        <div class="px-8 py-6 bg-gradient-to-r from-blue-50 to-white border-b border-blue-200">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                    <i class="fas fa-list text-white"></i>
                                </div>
                                <div>
                                    <h2 class="text-lg font-bold text-gray-900">Orders List</h2>
                                    <p class="text-gray-600">Showing {{ $orders->firstItem() }}-{{ $orders->lastItem() }} of {{ $orders->total() }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="bg-gradient-to-r from-blue-50 to-indigo-50">
                                        <th class="px-8 py-4 text-left">
                                            <div class="flex items-center text-sm font-bold text-gray-700 uppercase">
                                                <i class="fas fa-hashtag mr-2 text-blue-600"></i>
                                                Order #
                                            </div>
                                        </th>
                                        <th class="px-8 py-4 text-left">
                                            <div class="flex items-center text-sm font-bold text-gray-700 uppercase">
                                                <i class="fas fa-user mr-2 text-green-600"></i>
                                                Customer
                                            </div>
                                        </th>
                                        <th class="px-8 py-4 text-left">
                                            <div class="flex items-center text-sm font-bold text-gray-700 uppercase">
                                                <i class="fas fa-calendar mr-2 text-purple-600"></i>
                                                Date & Time
                                            </div>
                                        </th>
                                        <th class="px-8 py-4 text-left">
                                            <div class="flex items-center text-sm font-bold text-gray-700 uppercase">
                                                <i class="fas fa-boxes mr-2 text-orange-600"></i>
                                                Items
                                            </div>
                                        </th>
                                        <th class="px-8 py-4 text-left">
                                            <div class="flex items-center text-sm font-bold text-gray-700 uppercase">
                                                <i class="fas fa-money-bill-wave mr-2 text-yellow-600"></i>
                                                Amount
                                            </div>
                                        </th>
                                        <th class="px-8 py-4 text-left">
                                            <div class="flex items-center text-sm font-bold text-gray-700 uppercase">
                                                <i class="fas fa-tag mr-2 text-teal-600"></i>
                                                Status
                                            </div>
                                        </th>
                                        <th class="px-8 py-4 text-left">
                                            <div class="flex items-center text-sm font-bold text-gray-700 uppercase">
                                                <i class="fas fa-cogs mr-2 text-gray-600"></i>
                                                Actions
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($orders as $order)
                                    <tr class="group hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-white transition-all duration-300">
                                        <td class="px-8 py-6">
                                            <div class="flex items-center">
                                                <div class="w-10 h-10 rounded-xl bg-gradient-to-r from-gray-100 to-gray-200 flex items-center justify-center mr-3">
                                                    <span class="font-bold text-gray-700">#{{ $order->order_number }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <div class="flex items-center">
                                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-green-100 to-green-200 flex items-center justify-center mr-3">
                                                    <i class="fas fa-user text-green-600"></i>
                                                </div>
                                                <div>
                                                    <div class="font-bold text-gray-900">{{ $order->user->name }}</div>
                                                    <div class="text-sm text-gray-500">{{ $order->user->phone ?? 'No phone' }}</div>
                                                    <div class="text-xs text-gray-400">{{ $order->user->email }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <div class="space-y-1">
                                                <div class="font-bold text-gray-900">{{ $order->created_at->format('M d, Y') }}</div>
                                                <div class="text-sm text-gray-500">{{ $order->created_at->format('h:i A') }}</div>
                                                <div class="text-xs text-gray-400">{{ $order->created_at->diffForHumans() }}</div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <div class="flex items-center">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800">
                                                    <i class="fas fa-box mr-2"></i>
                                                    {{ $order->items->count() }} items
                                                </span>
                                                @if($order->requires_prescription)
                                                    <span class="ml-2 inline-flex items-center px-2 py-1 rounded-full text-xs font-bold bg-gradient-to-r from-purple-100 to-purple-200 text-purple-800">
                                                        <i class="fas fa-prescription mr-1"></i>
                                                        Rx
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <div class="font-bold text-2xl text-blue-600 bg-gradient-to-r from-blue-50 to-blue-100 py-2 px-4 rounded-xl inline-block">
                                                {{ $order->formatted_total }}
                                            </div>
                                            <div class="text-xs text-gray-500 mt-1">
                                                {{ $order->items->sum('quantity') }} units total
                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <div class="space-y-2">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold 
                                                    @if($order->status == 'completed') bg-gradient-to-r from-green-100 to-green-200 text-green-800
                                                    @elseif($order->status == 'approved') bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800
                                                    @elseif($order->status == 'pending') bg-gradient-to-r from-yellow-100 to-yellow-200 text-yellow-800
                                                    @else bg-gradient-to-r from-red-100 to-red-200 text-red-800 @endif">
                                                    <i class="fas 
                                                        @if($order->status == 'completed') fa-check-circle
                                                        @elseif($order->status == 'approved') fa-check-circle
                                                        @elseif($order->status == 'pending') fa-clock
                                                        @else fa-times-circle @endif mr-2"></i>
                                                    {{ ucfirst($order->status) }}
                                                </span>
                                                @if($order->isPending())
                                                    <div class="text-xs text-yellow-600 font-bold">
                                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                                        Awaiting approval
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <div class="flex items-center gap-2">
                                                <!-- View Button -->
                                                <a href="{{ route('admin.orders.show', $order) }}" 
                                                   class="group relative p-3 rounded-xl bg-gradient-to-r from-blue-50 to-blue-100 text-blue-600 hover:from-blue-100 hover:to-blue-200 transition-all duration-300 transform hover:scale-110 hover:-translate-y-1"
                                                   data-tooltip="View Details">
                                                    <i class="fas fa-eye"></i>
                                                    <span class="tooltip-text">View Details</span>
                                                </a>
                                                
                                                <!-- Edit Button -->
                                                <a href="{{ route('admin.orders.edit', $order) }}" 
                                                   class="group relative p-3 rounded-xl bg-gradient-to-r from-green-50 to-green-100 text-green-600 hover:from-green-100 hover:to-green-200 transition-all duration-300 transform hover:scale-110 hover:-translate-y-1"
                                                   data-tooltip="Edit Order">
                                                    <i class="fas fa-edit"></i>
                                                    <span class="tooltip-text">Edit Order</span>
                                                </a>
                                                
                                                <!-- Delete Button -->
                                                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" 
                                                      class="inline delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" 
                                                            class="group relative p-3 rounded-xl bg-gradient-to-r from-red-50 to-red-100 text-red-600 hover:from-red-100 hover:to-red-200 transition-all duration-300 transform hover:scale-110 hover:-translate-y-1 delete-btn"
                                                            data-tooltip="Delete Order"
                                                            data-order="{{ $order->order_number }}">
                                                        <i class="fas fa-trash"></i>
                                                        <span class="tooltip-text">Delete Order</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        @if($orders->hasPages())
                        <div class="px-8 py-6 border-t border-blue-200">
                            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                                <div class="text-sm text-gray-600">
                                    <i class="fas fa-info-circle mr-2 text-blue-500"></i>
                                    Showing {{ $orders->firstItem() }}-{{ $orders->lastItem() }} of {{ $orders->total() }} orders
                                </div>
                                <div class="flex items-center gap-2">
                                    {{ $orders->links('vendor.pagination.custom') }}
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="bg-gradient-to-b from-white to-blue-50 rounded-2xl shadow-xl overflow-hidden border border-blue-100 text-center py-16 slide-in-up" style="--slide-delay: 0.7s">
                        <div class="max-w-md mx-auto">
                            <div class="w-24 h-24 mx-auto mb-6 rounded-2xl bg-gradient-to-r from-blue-100 to-blue-200 flex items-center justify-center">
                                <i class="fas fa-shopping-cart text-blue-600 text-4xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-3">No Orders Found</h3>
                            <p class="text-gray-600 mb-8">No orders match your current filters</p>
                            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                                <a href="{{ route('admin.orders.index') }}" 
                                   class="px-6 py-3 border-2 border-gray-300 text-gray-700 font-bold rounded-xl hover:bg-gray-50 hover:border-gray-400 transition-all duration-300">
                                    <i class="fas fa-redo mr-2"></i>
                                    Clear Filters
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Quick Status Update Section -->
                @php
                    $pendingOrders = App\Models\Order::where('status', 'pending')
                        ->with('user')
                        ->latest()
                        ->take(3)
                        ->get();
                @endphp

                @if($pendingOrders->count() > 0)
                    <div class="mt-8 bg-gradient-to-b from-white to-yellow-50 rounded-2xl shadow-xl overflow-hidden border border-yellow-100 slide-in-up" style="--slide-delay: 0.8s">
                        <div class="px-8 py-6 bg-gradient-to-r from-yellow-50 to-white border-b border-yellow-200">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-yellow-500 to-orange-600 flex items-center justify-center">
                                    <i class="fas fa-exclamation-triangle text-white"></i>
                                </div>
                                <div>
                                    <h2 class="text-lg font-bold text-gray-900">Pending Orders Requiring Attention</h2>
                                    <p class="text-gray-600">Orders awaiting approval</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-8">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                @foreach($pendingOrders as $pendingOrder)
                                <div class="bg-gradient-to-r from-yellow-50 to-white rounded-xl border-2 border-yellow-200 p-6 transform hover:-translate-y-2 transition-all duration-300">
                                    <div class="flex items-center justify-between mb-4">
                                        <div>
                                            <div class="font-bold text-gray-900">{{ $pendingOrder->order_number }}</div>
                                            <div class="text-sm text-gray-500">{{ $pendingOrder->user->name }}</div>
                                        </div>
                                        <div class="text-2xl font-bold text-yellow-600">{{ $pendingOrder->formatted_total }}</div>
                                    </div>
                                    <div class="text-sm text-gray-600 mb-4">
                                        {{ $pendingOrder->items->count() }} items • {{ $pendingOrder->created_at->diffForHumans() }}
                                    </div>
                                    <div class="flex gap-2">
                                        <form action="{{ route('admin.orders.update', $pendingOrder) }}" method="POST" class="flex-1">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" 
                                                    class="w-full px-4 py-2 bg-gradient-to-r from-green-500 to-teal-600 text-white font-bold rounded-lg hover:from-green-600 hover:to-teal-700 transition-all duration-300">
                                                <i class="fas fa-check mr-2"></i>Approve
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.orders.update', $pendingOrder) }}" method="POST" class="flex-1">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit" 
                                                    class="w-full px-4 py-2 bg-gradient-to-r from-red-500 to-pink-600 text-white font-bold rounded-lg hover:from-red-600 hover:to-pink-700 transition-all duration-300">
                                                <i class="fas fa-times mr-2"></i>Cancel
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>

<!-- Font Awesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Custom Pagination View -->
@if(!view()->exists('vendor.pagination.custom'))
<div class="hidden">
    This is a placeholder for custom pagination. Create resources/views/vendor/pagination/custom.blade.php for custom styling.
</div>
@endif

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
        background: linear-gradient(to bottom, #3b82f6, #6366f1);
        border-radius: 4px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(to bottom, #2563eb, #4f46e5);
    }
    
    /* Table styling */
    table {
        border-collapse: separate;
        border-spacing: 0;
    }
    
    table thead tr th:first-child {
        border-top-left-radius: 12px;
    }
    
    table thead tr th:last-child {
        border-top-right-radius: 12px;
    }
    
    /* Tooltip styling */
    [data-tooltip] {
        position: relative;
    }
    
    .tooltip-text {
        position: absolute;
        bottom: 125%;
        left: 50%;
        transform: translateX(-50%);
        background: linear-gradient(to right, #1e3a8a, #1e40af);
        color: white;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 500;
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        z-index: 1000;
    }
    
    .tooltip-text::after {
        content: '';
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        border-width: 6px;
        border-style: solid;
        border-color: #1e3a8a transparent transparent transparent;
    }
    
    [data-tooltip]:hover .tooltip-text {
        opacity: 1;
        visibility: visible;
    }
    
    /* Hover effects */
    .hover-lift {
        transition: transform 0.3s ease;
    }
    
    .hover-lift:hover {
        transform: translateY(-4px);
    }
    
    /* Status animation for pending orders */
    .status-pending {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.7; }
    }
</style>

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Delete confirmation with SweetAlert
        const deleteButtons = document.querySelectorAll('.delete-btn');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('.delete-form');
                const orderNumber = this.getAttribute('data-order');
                
                Swal.fire({
                    title: 'Delete Order?',
                    html: `You are about to delete order <strong>${orderNumber}</strong>. This action cannot be undone.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel',
                    background: 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                    color: 'white',
                    backdrop: 'rgba(0,0,0,0.5)'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
        
        // Quick approve/cancel form submission
        const quickActionForms = document.querySelectorAll('form[action*="orders.update"]');
        quickActionForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const button = this.querySelector('button[type="submit"]');
                const originalText = button.innerHTML;
                const isApprove = this.querySelector('input[name="status"]').value === 'approved';
                
                button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processing...';
                button.disabled = true;
                
                // Show confirmation for cancel
                if (!isApprove) {
                    Swal.fire({
                        title: 'Cancel Order?',
                        text: 'Are you sure you want to cancel this order?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Yes, cancel it!',
                        cancelButtonText: 'No, keep it'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.submit();
                        } else {
                            button.innerHTML = originalText;
                            button.disabled = false;
                        }
                    });
                } else {
                    this.submit();
                }
            });
        });
        
        // Real-time status updates
        function updateOrderStatusColors() {
            const statusBadges = document.querySelectorAll('span[class*="bg-gradient-to-r"]');
            statusBadges.forEach(badge => {
                const status = badge.textContent.trim().toLowerCase();
                let newClass = badge.className.split(' ').filter(c => !c.includes('bg-gradient-to-r')).join(' ');
                
                switch(status) {
                    case 'completed':
                        newClass += ' bg-gradient-to-r from-green-100 to-green-200 text-green-800';
                        break;
                    case 'approved':
                        newClass += ' bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800';
                        break;
                    case 'pending':
                        newClass += ' bg-gradient-to-r from-yellow-100 to-yellow-200 text-yellow-800 status-pending';
                        break;
                    case 'cancelled':
                        newClass += ' bg-gradient-to-r from-red-100 to-red-200 text-red-800';
                        break;
                    default:
                        newClass += ' bg-gradient-to-r from-gray-100 to-gray-200 text-gray-800';
                }
                
                badge.className = newClass;
            });
        }
        
        updateOrderStatusColors();
        
        // Search input focus effect
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput) {
            searchInput.addEventListener('focus', function() {
                this.parentElement.classList.add('ring-2', 'ring-blue-500');
            });
            
            searchInput.addEventListener('blur', function() {
                this.parentElement.classList.remove('ring-2', 'ring-blue-500');
            });
        }
        
        // Date picker enhancement
        const dateInput = document.querySelector('input[type="date"]');
        if (dateInput) {
            dateInput.addEventListener('change', function() {
                if (this.value) {
                    this.classList.add('border-blue-500');
                } else {
                    this.classList.remove('border-blue-500');
                }
            });
        }
        
        // Table row hover effects
        const tableRows = document.querySelectorAll('tbody tr');
        tableRows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.boxShadow = '0 10px 25px rgba(0,0,0,0.1)';
                this.style.transform = 'translateY(-2px)';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.boxShadow = '';
                this.style.transform = '';
            });
        });
        
        // Filter select styling
        const selectElements = document.querySelectorAll('select');
        selectElements.forEach(select => {
            select.addEventListener('change', function() {
                if (this.value) {
                    this.classList.add('border-blue-500');
                } else {
                    this.classList.remove('border-blue-500');
                }
            });
            
            // Set initial state
            if (select.value) {
                select.classList.add('border-blue-500');
            }
        });
        
        // Loading animation for filter buttons
        const filterButtons = document.querySelectorAll('button[type="submit"], a[href*="index"]');
        filterButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                if (this.type === 'submit') {
                    const originalText = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Loading...';
                    this.disabled = true;
                    
                    setTimeout(() => {
                        this.innerHTML = originalText;
                        this.disabled = false;
                    }, 2000);
                }
            });
        });
        
        // Pending order countdown
        function updatePendingOrderCountdown() {
            const pendingOrders = document.querySelectorAll('.text-xs.text-gray-400');
            pendingOrders.forEach(element => {
                if (element.textContent.includes('ago')) {
                    const timeText = element.textContent;
                    // Update every minute
                    setInterval(() => {
                        // This would need server-side timestamp to be accurate
                        // For demo, we'll just add a visual indicator
                        if (timeText.includes('minute') || timeText.includes('hour')) {
                            element.classList.add('text-yellow-600', 'font-bold');
                        }
                    }, 60000);
                }
            });
        }
        
        updatePendingOrderCountdown();
        
        // Scroll animations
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
        
        // Add keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + F for search focus
            if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
                e.preventDefault();
                const searchInput = document.querySelector('input[name="search"]');
                if (searchInput) {
                    searchInput.focus();
                }
            }
            
            // Ctrl/Cmd + P for pending filter
            if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
                e.preventDefault();
                window.location.href = "{{ route('admin.orders.index') }}?status=pending";
            }
        });
    });
</script>

<!-- SweetAlert2 for beautiful alerts -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    .swal2-popup {
        border-radius: 20px !important;
        overflow: hidden;
    }
    
    .swal2-confirm {
        border-radius: 10px !important;
        padding: 10px 30px !important;
        font-weight: bold !important;
    }
    
    .swal2-cancel {
        border-radius: 10px !important;
        padding: 10px 30px !important;
        font-weight: bold !important;
    }
</style>
@endsection