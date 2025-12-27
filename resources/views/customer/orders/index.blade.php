@extends('layouts.app')

@section('title', 'My Orders - Online Pharmacy')

@section('content')
<!-- Animated Background -->
<div class="relative min-h-screen overflow-hidden">
    <!-- Gradient Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50"></div>
    
    <!-- Floating Elements -->
    <div class="absolute top-20 left-10 w-64 h-64 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
    <div class="absolute bottom-20 right-10 w-64 h-64 bg-green-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
    <div class="absolute top-1/2 left-1/3 w-48 h-48 bg-indigo-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
    
    <!-- Main Content -->
    <div class="relative z-10">
        <!-- Breadcrumb -->
        <section class="py-6">
            <div class="container mx-auto px-4">
                <nav class="flex" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3 slide-in-left">
                        <li class="inline-flex items-center">
                            <a href="{{ route('home') }}" 
                               class="group flex items-center text-blue-700 hover:text-blue-600 transition-colors duration-300">
                                <i class="fas fa-home mr-2"></i>
                                Home
                            </a>
                        </li>
                        <li class="slide-in-left" style="--slide-delay: 0.1s">
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right text-blue-400 mx-2 text-sm"></i>
                                <span class="text-blue-600 font-medium">My Orders</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>
        </section>

        <!-- Header Section -->
        <section class="py-6">
            <div class="container mx-auto px-4">
                <div class="text-center mb-12 slide-in-up" style="--slide-delay: 0.2s">
                    <div class="inline-flex items-center gap-3 px-6 py-3 bg-gradient-to-r from-blue-100 to-purple-100 rounded-full mb-6">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                            <i class="fas fa-shopping-bag text-white"></i>
                        </div>
                        <span class="text-lg font-bold text-gray-800">Order Management</span>
                    </div>
                    <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                        My Orders
                        <span class="block text-2xl md:text-3xl font-normal text-gray-600 mt-2">
                            Track and manage all your medicine bookings
                        </span>
                    </h1>
                </div>
                
                @if(session('success'))
                    <div class="bg-gradient-to-r from-green-400 to-emerald-600 text-white px-6 py-4 rounded-xl shadow-lg mb-8 slide-in-down animate-slide-down">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-2xl mr-3"></i>
                            <div>
                                <p class="font-bold">{{ session('success') }}</p>
                                <p class="text-sm opacity-90">Order updated successfully</p>
                            </div>
                        </div>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="bg-gradient-to-r from-red-400 to-pink-600 text-white px-6 py-4 rounded-xl shadow-lg mb-8 slide-in-down animate-slide-down">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle text-2xl mr-3"></i>
                            <div>
                                <p class="font-bold">{{ session('error') }}</p>
                                <p class="text-sm opacity-90">Please try again</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <!-- Order Statistics Cards -->
        <section class="py-6">
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                    <div class="bg-gradient-to-br from-white to-blue-50 rounded-2xl shadow-lg p-6 border border-blue-100 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 slide-in-up" 
                         style="--slide-delay: 0.3s">
                        <div class="flex items-center">
                            <div class="p-4 rounded-xl bg-gradient-to-r from-blue-500 to-blue-600 mr-4">
                                <i class="fas fa-shopping-bag text-2xl text-white"></i>
                            </div>
                            <div>
                                <p class="text-gray-600 text-sm font-medium">Total Orders</p>
                                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $orders->total() }}</p>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-blue-100">
                            <p class="text-xs text-gray-500 flex items-center">
                                <i class="fas fa-chart-line mr-2 text-blue-500"></i>
                                Lifetime orders placed
                            </p>
                        </div>
                    </div>
                    
                    <div class="bg-gradient-to-br from-white to-yellow-50 rounded-2xl shadow-lg p-6 border border-yellow-100 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 slide-in-up" 
                         style="--slide-delay: 0.4s">
                        <div class="flex items-center">
                            <div class="p-4 rounded-xl bg-gradient-to-r from-yellow-500 to-orange-600 mr-4">
                                <i class="fas fa-clock text-2xl text-white"></i>
                            </div>
                            <div>
                                <p class="text-gray-600 text-sm font-medium">Pending</p>
                                <p class="text-3xl font-bold text-gray-900 mt-1">{{ auth()->user()->orders()->where('status', 'pending')->count() }}</p>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-yellow-100">
                            <p class="text-xs text-gray-500 flex items-center">
                                <i class="fas fa-hourglass-half mr-2 text-yellow-500"></i>
                                Awaiting approval
                            </p>
                        </div>
                    </div>
                    
                    <div class="bg-gradient-to-br from-white to-green-50 rounded-2xl shadow-lg p-6 border border-green-100 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 slide-in-up" 
                         style="--slide-delay: 0.5s">
                        <div class="flex items-center">
                            <div class="p-4 rounded-xl bg-gradient-to-r from-green-500 to-emerald-600 mr-4">
                                <i class="fas fa-check-circle text-2xl text-white"></i>
                            </div>
                            <div>
                                <p class="text-gray-600 text-sm font-medium">Approved</p>
                                <p class="text-3xl font-bold text-gray-900 mt-1">{{ auth()->user()->orders()->where('status', 'approved')->count() }}</p>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-green-100">
                            <p class="text-xs text-gray-500 flex items-center">
                                <i class="fas fa-truck mr-2 text-green-500"></i>
                                Ready for pickup
                            </p>
                        </div>
                    </div>
                    
                    <div class="bg-gradient-to-br from-white to-red-50 rounded-2xl shadow-lg p-6 border border-red-100 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 slide-in-up" 
                         style="--slide-delay: 0.6s">
                        <div class="flex items-center">
                            <div class="p-4 rounded-xl bg-gradient-to-r from-red-500 to-pink-600 mr-4">
                                <i class="fas fa-times-circle text-2xl text-white"></i>
                            </div>
                            <div>
                                <p class="text-gray-600 text-sm font-medium">Cancelled</p>
                                <p class="text-3xl font-bold text-gray-900 mt-1">{{ auth()->user()->orders()->where('status', 'cancelled')->count() }}</p>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-red-100">
                            <p class="text-xs text-gray-500 flex items-center">
                                <i class="fas fa-ban mr-2 text-red-500"></i>
                                Cancelled orders
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Orders Table Section -->
        <section class="py-6">
            <div class="container mx-auto px-4">
                @if($orders->count() > 0)
                    <div class="bg-gradient-to-b from-white to-gray-50 rounded-2xl shadow-xl overflow-hidden border border-gray-200 slide-in-up" 
                         style="--slide-delay: 0.7s">
                        <!-- Table Header -->
                        <div class="px-8 py-6 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                            <div class="flex flex-col md:flex-row md:items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                                        <i class="fas fa-history text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-2xl font-bold text-gray-900">Order History</h2>
                                        <p class="text-gray-600">Your recent medicine purchases</p>
                                    </div>
                                </div>
                                <div class="mt-4 md:mt-0">
                                    <div class="bg-gradient-to-r from-blue-100 to-purple-100 text-blue-800 px-6 py-3 rounded-full font-medium">
                                        <i class="fas fa-filter mr-2"></i>
                                        Showing {{ $orders->firstItem() }}-{{ $orders->lastItem() }} of {{ $orders->total() }} orders
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Orders List -->
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                                    <tr>
                                        <th class="px-8 py-5 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                                            <div class="flex items-center">
                                                <i class="fas fa-hashtag mr-3 text-blue-500"></i>
                                                Order #
                                            </div>
                                        </th>
                                        <th class="px-8 py-5 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                                            <div class="flex items-center">
                                                <i class="far fa-calendar mr-3 text-blue-500"></i>
                                                Date & Time
                                            </div>
                                        </th>
                                        <th class="px-8 py-5 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                                            <div class="flex items-center">
                                                <i class="fas fa-capsules mr-3 text-blue-500"></i>
                                                Items
                                            </div>
                                        </th>
                                        <th class="px-8 py-5 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                                            <div class="flex items-center">
                                                <i class="fas fa-receipt mr-3 text-blue-500"></i>
                                                Amount
                                            </div>
                                        </th>
                                        <th class="px-8 py-5 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                                            <div class="flex items-center">
                                                <i class="fas fa-tag mr-3 text-blue-500"></i>
                                                Status
                                            </div>
                                        </th>
                                        <th class="px-8 py-5 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                                            <div class="flex items-center">
                                                <i class="fas fa-cog mr-3 text-blue-500"></i>
                                                Actions
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($orders as $order)
                                    <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-white transition-all duration-150 group">
                                        <td class="px-8 py-5">
                                            <div class="flex flex-col">
                                                <a href="{{ route('customer.orders.show', $order) }}" 
                                                   class="text-lg font-bold text-blue-700 hover:text-blue-900 transition-colors duration-200 group-hover:underline">
                                                    {{ $order->order_number }}
                                                </a>
                                                <div class="text-sm text-gray-500 mt-1 flex items-center">
                                                    <i class="fas fa-user-circle mr-2 text-gray-400"></i>
                                                    Your Order
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-5">
                                            <div class="flex flex-col">
                                                <div class="text-sm font-semibold text-gray-900">{{ $order->created_at->format('d M, Y') }}</div>
                                                <div class="text-xs text-gray-500">{{ $order->created_at->format('h:i A') }}</div>
                                                <div class="text-xs text-gray-400 mt-1">
                                                    <i class="far fa-clock mr-1"></i>
                                                    {{ $order->created_at->diffForHumans() }}
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-5">
                                            <div class="flex items-center">
                                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-100 to-purple-100 flex items-center justify-center mr-4">
                                                    <i class="fas fa-pills text-blue-600"></i>
                                                </div>
                                                <div>
                                                    <div class="text-sm font-semibold text-gray-900">{{ $order->items->count() }} items</div>
                                                    <div class="text-xs text-gray-500">
                                                        {{ $order->items->sum('quantity') }} total units
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-5">
                                            <div class="text-2xl font-bold text-green-600">
                                                {{ $order->formatted_total }}
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                <i class="fas fa-tag mr-1"></i>
                                                Including all charges
                                            </div>
                                        </td>
                                        <td class="px-8 py-5">
                                            <div class="flex flex-col space-y-2">
                                                <span class="px-4 py-2 text-sm font-bold rounded-full {{ $order->status_badge }} inline-flex items-center justify-center w-32">
                                                    <i class="fas fa-circle text-xs mr-2"></i>
                                                    {{ ucfirst($order->status) }}
                                                </span>
                                                @if($order->status === 'cancelled' && $order->cancellation_reason)
                                                    <div class="text-xs text-gray-600 bg-red-50 px-3 py-2 rounded-lg">
                                                        <i class="fas fa-info-circle mr-1 text-red-500"></i>
                                                        {{ Str::limit($order->cancellation_reason, 40) }}
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-8 py-5">
                                            <div class="flex space-x-2">
                                                <a href="{{ route('customer.orders.show', $order) }}" 
                                                   class="p-3 bg-gradient-to-r from-blue-50 to-blue-100 text-blue-700 rounded-xl hover:from-blue-100 hover:to-blue-200 transition-all duration-200 group/tooltip relative"
                                                   title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                    <span class="tooltip-text">View Details</span>
                                                </a>
                                                
                                                @if($order->isPending())
                                                    <button type="button" 
                                                            onclick="showCancelModal({{ $order->id }})"
                                                            class="p-3 bg-gradient-to-r from-red-50 to-red-100 text-red-700 rounded-xl hover:from-red-100 hover:to-red-200 transition-all duration-200 group/tooltip relative"
                                                            title="Cancel Order">
                                                        <i class="fas fa-times"></i>
                                                        <span class="tooltip-text">Cancel Order</span>
                                                    </button>
                                                @endif
                                                
                                                @if($order->status === 'approved')
                                                    <button type="button" 
                                                            class="p-3 bg-gradient-to-r from-green-50 to-green-100 text-green-700 rounded-xl hover:from-green-100 hover:to-green-200 transition-all duration-200 group/tooltip relative"
                                                            title="Download Invoice">
                                                        <i class="fas fa-download"></i>
                                                        <span class="tooltip-text">Download Invoice</span>
                                                    </button>
                                                @endif
                                                
                                                @if($order->status === 'delivered')
                                                    <button type="button" 
                                                            class="p-3 bg-gradient-to-r from-purple-50 to-purple-100 text-purple-700 rounded-xl hover:from-purple-100 hover:to-purple-200 transition-all duration-200 group/tooltip relative"
                                                            title="Reorder">
                                                        <i class="fas fa-redo"></i>
                                                        <span class="tooltip-text">Reorder</span>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Table Footer -->
                        <div class="px-8 py-6 bg-gradient-to-r from-gray-50 to-white border-t border-gray-200">
                            <div class="flex flex-col md:flex-row md:items-center justify-between">
                                <div class="text-sm text-gray-600 mb-4 md:mb-0">
                                    <i class="fas fa-info-circle mr-2 text-blue-500"></i>
                                    Page {{ $orders->currentPage() }} of {{ $orders->lastPage() }}
                                </div>
                                <div class="flex space-x-2">
                                    {{ $orders->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="flex flex-col items-center justify-center py-20 px-4 slide-in-up" style="--slide-delay: 0.7s">
                        <div class="w-64 h-64 bg-gradient-to-r from-blue-50 to-purple-50 rounded-full flex items-center justify-center mb-10">
                            <div class="relative">
                                <i class="fas fa-shopping-bag text-gray-300 text-9xl"></i>
                                <div class="absolute -top-2 -right-2 w-16 h-16 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                                    <i class="fas fa-question text-white text-2xl"></i>
                                </div>
                            </div>
                        </div>
                        <h3 class="text-4xl font-bold text-gray-800 mb-6 text-center">Your Order History is Empty</h3>
                        <p class="text-gray-600 text-xl text-center max-w-2xl mb-10 leading-relaxed">
                            You haven't placed any orders yet. Browse our extensive collection of medicines and healthcare products to get started.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-6">
                            <a href="{{ route('customer.medicines.index') }}" 
                               class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-bold rounded-xl hover:from-blue-700 hover:to-purple-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                                <i class="fas fa-pills text-2xl mr-4"></i>
                                <div class="text-left">
                                    <div class="text-xl">Browse Medicines</div>
                                    <div class="text-sm opacity-90">Shop for your healthcare needs</div>
                                </div>
                            </a>
                            <a href="{{ route('customer.medicines.featured') }}" 
                               class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-green-500 to-emerald-600 text-white font-bold rounded-xl hover:from-green-600 hover:to-emerald-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                                <i class="fas fa-star text-2xl mr-4"></i>
                                <div class="text-left">
                                    <div class="text-xl">Featured Products</div>
                                    <div class="text-sm opacity-90">Top-rated medicines</div>
                                </div>
                            </a>
                        </div>
                        <div class="mt-10 text-center">
                            <p class="text-gray-500 mb-4">Need help with your order?</p>
                            <a href="{{ route('contact') }}" 
                               class="inline-flex items-center gap-3 text-blue-600 hover:text-blue-800 font-medium">
                                <i class="fas fa-headset text-xl"></i>
                                <span>Contact Our Support Team</span>
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <!-- Quick Stats Section -->
        <section class="py-16">
            <div class="container mx-auto px-4">
                <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-2xl shadow-inner p-8 slide-in-up" style="--slide-delay: 0.8s">
                    <h3 class="text-3xl font-bold text-gray-900 mb-8 text-center">Order Statistics</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="bg-white rounded-xl p-6 shadow-lg border border-blue-100">
                            <div class="flex items-center">
                                <div class="w-14 h-14 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center mr-5">
                                    <i class="fas fa-money-bill-wave text-white text-2xl"></i>
                                </div>
                                <div>
                                    <p class="text-gray-600 font-medium">Total Spent</p>
                                    <p class="text-3xl font-bold text-gray-900 mt-1">
                                        {{ auth()->user()->orders()->where('status', '!=', 'cancelled')->sum('total_amount') ?: '0.00' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-xl p-6 shadow-lg border border-green-100">
                            <div class="flex items-center">
                                <div class="w-14 h-14 rounded-full bg-gradient-to-r from-green-500 to-emerald-600 flex items-center justify-center mr-5">
                                    <i class="fas fa-box-open text-white text-2xl"></i>
                                </div>
                                <div>
                                    <p class="text-gray-600 font-medium">This Month</p>
                                    <p class="text-3xl font-bold text-gray-900 mt-1">
                                        {{ auth()->user()->orders()->whereMonth('created_at', now()->month)->count() }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-xl p-6 shadow-lg border border-purple-100">
                            <div class="flex items-center">
                                <div class="w-14 h-14 rounded-full bg-gradient-to-r from-purple-500 to-pink-600 flex items-center justify-center mr-5">
                                    <i class="fas fa-bolt text-white text-2xl"></i>
                                </div>
                                <div>
                                    <p class="text-gray-600 font-medium">Average Order</p>
                                    <p class="text-3xl font-bold text-gray-900 mt-1">
                                        {{ number_format(auth()->user()->orders()->where('status', '!=', 'cancelled')->avg('total_amount') ?? 0, 2) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- Cancel Order Modal -->
<div id="cancelOrderModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm flex items-center justify-center p-4 z-50 hidden transition-all duration-300">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md transform transition-all duration-300 scale-95 opacity-0" id="modalContent">
        <div class="p-8">
            <div class="flex items-center mb-6">
                <div class="w-14 h-14 rounded-full bg-gradient-to-r from-red-100 to-pink-100 flex items-center justify-center mr-5">
                    <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Cancel Order</h3>
                    <p class="text-gray-600">Please confirm your cancellation</p>
                </div>
            </div>
            
            <form id="cancelOrderForm" method="POST">
                @csrf
                <div class="mb-8">
                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                        <i class="fas fa-comment-alt mr-2 text-gray-500"></i>
                        Reason for Cancellation
                    </label>
                    <textarea name="cancellation_reason" rows="4" required
                              class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-400 transition-all duration-200 text-gray-700"
                              placeholder="Please tell us why you're cancelling this order..."></textarea>
                    <p class="text-sm text-gray-500 mt-3">
                        <i class="fas fa-lightbulb mr-2 text-yellow-500"></i>
                        Your feedback helps us improve our service.
                    </p>
                </div>
                
                <div class="flex space-x-4">
                    <button type="button" 
                            onclick="closeCancelModal()"
                            class="flex-1 px-6 py-4 border-2 border-gray-300 text-gray-700 font-bold rounded-xl hover:bg-gray-50 transition-all duration-200 hover:border-gray-400">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Go Back
                    </button>
                    <button type="submit"
                            class="flex-1 px-6 py-4 bg-gradient-to-r from-red-600 to-red-700 text-white font-bold rounded-xl hover:from-red-700 hover:to-red-800 transition-all duration-200 shadow-lg hover:shadow-xl">
                        <i class="fas fa-check mr-2"></i>
                        Confirm
                    </button>
                </div>
            </form>
            
            <div class="mt-8 pt-6 border-t border-gray-200">
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fas fa-info-circle mr-3 text-blue-500 text-lg"></i>
                    <p>Once cancelled, this action cannot be undone. You'll need to place a new order.</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let currentOrderId = null;
    
    function showCancelModal(orderId) {
        currentOrderId = orderId;
        const modal = document.getElementById('cancelOrderModal');
        const modalContent = document.getElementById('modalContent');
        const form = document.getElementById('cancelOrderForm');
        
        form.action = `/orders/${orderId}/cancel`;
        modal.classList.remove('hidden');
        
        // Trigger animation
        setTimeout(() => {
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
    }
    
    function closeCancelModal() {
        const modal = document.getElementById('cancelOrderModal');
        const modalContent = document.getElementById('modalContent');
        
        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');
        
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
        
        currentOrderId = null;
    }
    
    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('cancelOrderModal');
        if (event.target === modal) {
            closeCancelModal();
        }
    }
    
    // Tooltip functionality
    document.addEventListener('DOMContentLoaded', function() {
        const tooltipElements = document.querySelectorAll('.group\\/tooltip');
        tooltipElements.forEach(el => {
            el.addEventListener('mouseenter', function() {
                const tooltip = this.querySelector('.tooltip-text');
                if (tooltip) {
                    tooltip.classList.remove('hidden');
                }
            });
            
            el.addEventListener('mouseleave', function() {
                const tooltip = this.querySelector('.tooltip-text');
                if (tooltip) {
                    tooltip.classList.add('hidden');
                }
            });
        });
        
        // Status badge colors
        const statusBadges = document.querySelectorAll('.status-badge');
        statusBadges.forEach(badge => {
            const text = badge.textContent.trim();
            if (text.includes('pending')) {
                badge.classList.add('bg-gradient-to-r', 'from-yellow-400', 'to-yellow-600', 'text-white');
            } else if (text.includes('approved')) {
                badge.classList.add('bg-gradient-to-r', 'from-green-400', 'to-green-600', 'text-white');
            } else if (text.includes('cancelled')) {
                badge.classList.add('bg-gradient-to-r', 'from-red-400', 'to-red-600', 'text-white');
            } else if (text.includes('processing')) {
                badge.classList.add('bg-gradient-to-r', 'from-blue-400', 'to-blue-600', 'text-white');
            } else if (text.includes('delivered')) {
                badge.classList.add('bg-gradient-to-r', 'from-purple-400', 'to-purple-600', 'text-white');
            }
        });
    });
</script>
@endpush

<!-- Custom CSS -->
<style>
    /* Keyframes for animations */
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
    
    .animate-slide-down {
        animation: slideInFromDown 0.5s ease-out;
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
    
    /* Tooltip styles */
    .tooltip-text {
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(0, 0, 0, 0.85);
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        white-space: nowrap;
        margin-bottom: 8px;
        z-index: 1000;
        display: none;
    }
    
    .tooltip-text::after {
        content: '';
        position: absolute;
        top: 100%;
        left: 50%;
        margin-left: -5px;
        border-width: 5px;
        border-style: solid;
        border-color: rgba(0, 0, 0, 0.85) transparent transparent transparent;
    }
    
    .group\/tooltip:hover .tooltip-text {
        display: block;
    }
    
    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 10px;
        height: 10px;
    }
    
    ::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 5px;
    }
    
    ::-webkit-scrollbar-thumb {
        background: linear-gradient(to bottom, #3b82f6, #8b5cf6);
        border-radius: 5px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(to bottom, #2563eb, #7c3aed);
    }
    
    /* Pagination styles */
    .pagination {
        display: flex;
        list-style: none;
        gap: 8px;
    }
    
    .pagination li {
        margin: 0;
    }
    
    .pagination li a,
    .pagination li span {
        display: block;
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .pagination li.active span {
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        color: white;
    }
    
    .pagination li:not(.disabled):not(.active) a:hover {
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        color: white;
        transform: translateY(-2px);
    }
</style>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- JavaScript for scroll animations -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Intersection Observer for scroll animations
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

        // Observe all slide-in elements
        document.querySelectorAll('.slide-in-left, .slide-in-right, .slide-in-up, .slide-in-down').forEach(el => {
            observer.observe(el);
        });
    });
</script>
@endsection