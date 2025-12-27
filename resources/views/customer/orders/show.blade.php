@extends('layouts.app')

@section('title', 'Order Details - Online Pharmacy')

@section('content')
<!-- Animated Background -->
<div class="relative min-h-screen overflow-hidden">
    <!-- Gradient Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50"></div>
    
    <!-- Floating Elements -->
    <div class="absolute top-20 left-10 w-72 h-72 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    <div class="absolute bottom-20 right-10 w-72 h-72 bg-green-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    <div class="absolute top-1/2 left-1/4 w-64 h-64 bg-purple-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    
    <!-- Main Content -->
    <div class="relative z-10">
        <!-- Breadcrumb & Back Button -->
        <section class="py-6">
            <div class="container mx-auto px-4">
                <nav class="flex mb-6" aria-label="Breadcrumb">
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
                                <a href="{{ route('customer.orders.index') }}" 
                                   class="text-blue-700 hover:text-blue-600 transition-colors duration-300">
                                    My Orders
                                </a>
                            </div>
                        </li>
                        <li class="slide-in-left" style="--slide-delay: 0.2s">
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right text-blue-400 mx-2 text-sm"></i>
                                <span class="text-blue-600 font-medium">Order #{{ $order->order_number }}</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>
        </section>

        <!-- Order Header -->
        <section class="py-6">
            <div class="container mx-auto px-4">
                <!-- Success Message -->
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

                <div class="bg-gradient-to-b from-white to-blue-50 rounded-2xl shadow-xl overflow-hidden border border-gray-200 slide-in-up" style="--slide-delay: 0.3s">
                    <div class="px-8 py-6 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                        <div class="flex flex-col md:flex-row md:items-center justify-between">
                            <div class="flex items-center gap-4 mb-4 md:mb-0">
                                <div class="w-14 h-14 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                                    <i class="fas fa-shopping-bag text-white text-xl"></i>
                                </div>
                                <div>
                                    <h1 class="text-3xl font-bold text-gray-900">Order #{{ $order->order_number }}</h1>
                                    <div class="flex flex-wrap items-center gap-3 mt-2">
                                        <span class="px-4 py-2 text-sm font-bold rounded-full {{ $order->status_badge }} flex items-center gap-2">
                                            <i class="fas fa-circle text-xs"></i>
                                            {{ ucfirst($order->status) }}
                                        </span>
                                        <div class="text-gray-600 flex items-center">
                                            <i class="far fa-calendar text-blue-500 mr-2"></i>
                                            {{ $order->created_at->format('F d, Y') }}
                                        </div>
                                        <div class="text-gray-600 flex items-center">
                                            <i class="far fa-clock text-blue-500 mr-2"></i>
                                            {{ $order->created_at->format('h:i A') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex flex-wrap gap-3">
                                @if($order->isPending())
                                    <button type="button" 
                                            onclick="showCancelModal()"
                                            class="px-6 py-3 bg-gradient-to-r from-red-500 to-pink-600 text-white font-bold rounded-xl hover:from-red-600 hover:to-pink-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 group">
                                        <i class="fas fa-times mr-2"></i>
                                        Cancel Order
                                        <i class="fas fa-exclamation-triangle ml-2 group-hover:animate-pulse"></i>
                                    </button>
                                @endif
                                
                                @if($order->status === 'approved' || $order->status === 'processing')
                                    <a href="#" class="px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white font-bold rounded-xl hover:from-green-600 hover:to-emerald-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 group">
                                        <i class="fas fa-truck mr-2 group-hover:animate-bounce"></i>
                                        Track Order
                                    </a>
                                @endif
                                
                                @if($order->status === 'delivered')
                                    <button type="button" 
                                            class="px-6 py-3 bg-gradient-to-r from-purple-500 to-pink-600 text-white font-bold rounded-xl hover:from-purple-600 hover:to-pink-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 group">
                                        <i class="fas fa-redo mr-2 group-hover:rotate-180 transition-transform duration-500"></i>
                                        Reorder
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Order Status Timeline -->
                    <div class="px-8 py-6">
                        <div class="flex items-center justify-between">
                            @php
                                $statuses = [
                                    'pending' => ['icon' => 'fas fa-clock', 'color' => 'text-yellow-500', 'bg' => 'bg-yellow-100', 'label' => 'Order Placed'],
                                    'processing' => ['icon' => 'fas fa-cogs', 'color' => 'text-blue-500', 'bg' => 'bg-blue-100', 'label' => 'Processing'],
                                    'approved' => ['icon' => 'fas fa-check', 'color' => 'text-green-500', 'bg' => 'bg-green-100', 'label' => 'Approved'],
                                    'delivered' => ['icon' => 'fas fa-truck', 'color' => 'text-purple-500', 'bg' => 'bg-purple-100', 'label' => 'Delivered'],
                                ];
                                
                                $currentStatusIndex = array_search($order->status, array_keys($statuses));
                            @endphp
                            
                            @foreach($statuses as $status => $statusData)
                                <div class="flex flex-col items-center">
                                    <div class="relative">
                                        <div class="w-12 h-12 rounded-full {{ $loop->index <= $currentStatusIndex ? 'bg-gradient-to-r from-blue-500 to-purple-600' : 'bg-gray-200' }} flex items-center justify-center mb-2">
                                            <i class="{{ $statusData['icon'] }} {{ $loop->index <= $currentStatusIndex ? 'text-white' : 'text-gray-400' }}"></i>
                                        </div>
                                        @if($loop->index <= $currentStatusIndex)
                                            <div class="absolute -top-1 -right-1 w-6 h-6 bg-green-500 rounded-full flex items-center justify-center animate-pulse">
                                                <i class="fas fa-check text-white text-xs"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <span class="text-sm font-medium {{ $loop->index <= $currentStatusIndex ? 'text-gray-900' : 'text-gray-500' }}">
                                        {{ $statusData['label'] }}
                                    </span>
                                    @if($loop->index == $currentStatusIndex)
                                        <span class="text-xs text-blue-600 mt-1 font-bold animate-pulse">Current</span>
                                    @endif
                                </div>
                                
                                @if(!$loop->last)
                                    <div class="flex-1 h-1 mx-4 {{ $loop->index < $currentStatusIndex ? 'bg-gradient-to-r from-blue-500 to-purple-600' : 'bg-gray-200' }} rounded-full"></div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Order Details -->
        <section class="py-6">
            <div class="container mx-auto px-4">
                <div class="grid lg:grid-cols-3 gap-8">
                    <!-- Left Column: Order Items -->
                    <div class="lg:col-span-2 space-y-8">
                        <!-- Order Items -->
                        <div class="bg-gradient-to-b from-white to-gray-50 rounded-2xl shadow-xl overflow-hidden border border-gray-200 slide-in-left" style="--slide-delay: 0.4s">
                            <div class="px-8 py-6 bg-gradient-to-r from-blue-50 to-white border-b border-gray-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                                        <i class="fas fa-pills text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-2xl font-bold text-gray-900">Order Items</h2>
                                        <p class="text-gray-600">{{ $order->items->count() }} items in this order</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-6">
                                @foreach($order->items as $item)
                                <div class="bg-white rounded-xl p-6 mb-6 border border-gray-100 hover:border-blue-200 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                                    <div class="flex flex-col md:flex-row items-start gap-6">
                                        <!-- Medicine Image -->
                                        <div class="w-32 h-32 rounded-xl overflow-hidden flex-shrink-0">
                                            @if($item->medicine->image)
                                                <img src="{{ Storage::url($item->medicine->image) }}" 
                                                     alt="{{ $item->medicine->name }}"
                                                     class="w-full h-full object-cover hover:scale-110 transition-transform duration-500">
                                            @else
                                                <div class="w-full h-full bg-gradient-to-br from-blue-100 to-green-100 flex items-center justify-center">
                                                    <i class="fas fa-pills text-gray-400 text-4xl"></i>
                                                </div>
                                            @endif
                                        </div>
                                        
                                        <!-- Medicine Details -->
                                        <div class="flex-1">
                                            <div class="flex flex-col md:flex-row md:items-start justify-between mb-4">
                                                <div>
                                                    <h3 class="font-bold text-gray-800 text-xl mb-2">{{ $item->medicine->name }}</h3>
                                                    <div class="flex items-center gap-2 mb-3">
                                                        <span class="px-3 py-1 bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800 text-sm rounded-full">
                                                            {{ $item->medicine->category->name ?? 'Uncategorized' }}
                                                        </span>
                                                        @if($item->medicine->requires_prescription)
                                                            <span class="px-3 py-1 bg-gradient-to-r from-yellow-400 to-orange-500 text-white text-xs font-bold rounded-full flex items-center gap-1">
                                                                <i class="fas fa-prescription-bottle-alt"></i>
                                                                Prescription Required
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                
                                                <div class="text-right mt-2 md:mt-0">
                                                    <div class="text-2xl font-bold text-green-600">
                                                        ${{ number_format($item->price * $item->quantity, 2) }}
                                                    </div>
                                                    <div class="text-gray-600 text-sm">
                                                        ${{ number_format($item->price, 2) }} × {{ $item->quantity }}
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Medicine Description -->
                                            @if($item->medicine->description)
                                                <div class="bg-gradient-to-r from-gray-50 to-white p-4 rounded-lg border border-gray-200">
                                                    <p class="text-gray-700">
                                                        {{ Str::limit($item->medicine->description, 200) }}
                                                    </p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Order Notes -->
                        @if($order->notes)
                        <div class="bg-gradient-to-b from-white to-gray-50 rounded-2xl shadow-xl overflow-hidden border border-gray-200 slide-in-left" style="--slide-delay: 0.5s">
                            <div class="px-8 py-6 bg-gradient-to-r from-yellow-50 to-white border-b border-gray-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-yellow-500 to-orange-600 flex items-center justify-center">
                                        <i class="fas fa-sticky-note text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-2xl font-bold text-gray-900">Order Notes</h2>
                                        <p class="text-gray-600">Special instructions for this order</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-6">
                                <div class="bg-gradient-to-r from-yellow-50 to-orange-50 border border-yellow-200 rounded-xl p-6">
                                    <div class="flex items-start">
                                        <i class="fas fa-comment-alt text-yellow-600 text-xl mr-4 mt-1"></i>
                                        <p class="text-gray-800 text-lg leading-relaxed">{{ $order->notes }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Right Column: Order Summary & Information -->
                    <div class="lg:col-span-1 space-y-8">
                        <!-- Order Summary -->
                        <div class="bg-gradient-to-b from-white to-blue-50 rounded-2xl shadow-xl overflow-hidden border border-gray-200 slide-in-right" style="--slide-delay: 0.4s">
                            <div class="px-8 py-6 bg-gradient-to-r from-blue-50 to-white border-b border-gray-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                                        <i class="fas fa-receipt text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-2xl font-bold text-gray-900">Order Summary</h2>
                                        <p class="text-gray-600">Complete cost breakdown</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-6">
                                <div class="space-y-4">
                                    <div class="flex justify-between items-center bg-gradient-to-r from-gray-50 to-white p-4 rounded-xl">
                                        <span class="text-gray-700 font-medium">Items Total</span>
                                        <span class="text-xl font-bold text-gray-900">${{ number_format($order->total_amount, 2) }}</span>
                                    </div>
                                    
                                    <div class="flex justify-between items-center bg-gradient-to-r from-gray-50 to-white p-4 rounded-xl">
                                        <span class="text-gray-700 font-medium flex items-center">
                                            <i class="fas fa-shipping-fast text-green-500 mr-2"></i>
                                            Shipping
                                        </span>
                                        <span class="text-lg font-bold text-green-600">FREE</span>
                                    </div>
                                    
                                    <div class="border-t border-gray-300 pt-4">
                                        <div class="flex justify-between items-center">
                                            <span class="text-2xl font-bold text-gray-900">Total Amount</span>
                                            <span class="text-3xl font-bold text-blue-600">${{ number_format($order->total_amount + ($order->total_amount * 0.1), 2) }}</span>
                                        </div>
                                        <p class="text-sm text-gray-500 mt-2 text-right">Including all charges</p>
                                    </div>
                                </div>
                                
                                <!-- Payment Information -->
                                <div class="mt-8 p-5 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-200">
                                    <div class="flex items-center mb-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-green-500 to-emerald-600 flex items-center justify-center mr-3">
                                            <i class="fas fa-credit-card text-white"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-green-800">Payment Method</h4>
                                            <p class="text-sm text-green-700">Cash on Delivery</p>
                                        </div>
                                    </div>
                                    <div class="text-sm text-green-700">
                                        <i class="fas fa-info-circle mr-2"></i>
                                        Payment will be collected upon delivery
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Shipping Information -->
                        <div class="bg-gradient-to-b from-white to-green-50 rounded-2xl shadow-xl overflow-hidden border border-gray-200 slide-in-right" style="--slide-delay: 0.5s">
                            <div class="px-8 py-6 bg-gradient-to-r from-green-50 to-white border-b border-gray-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-green-500 to-emerald-600 flex items-center justify-center">
                                        <i class="fas fa-truck text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-2xl font-bold text-gray-900">Shipping Information</h2>
                                        <p class="text-gray-600">Delivery details</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-6">
                                <div class="space-y-6">
                                    <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-5 rounded-xl">
                                        <div class="flex items-start">
                                            <i class="fas fa-map-marker-alt text-blue-600 text-xl mr-4 mt-1"></i>
                                            <div>
                                                <h3 class="text-sm font-bold text-gray-700 mb-2">Shipping Address</h3>
                                                <p class="text-gray-800 leading-relaxed">{{ $order->shipping_address }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="bg-gradient-to-r from-green-50 to-green-100 p-5 rounded-xl">
                                        <div class="flex items-start">
                                            <i class="fas fa-user-circle text-green-600 text-xl mr-4 mt-1"></i>
                                            <div>
                                                <h3 class="text-sm font-bold text-gray-700 mb-2">Customer</h3>
                                                <p class="text-gray-800 font-medium">{{ $order->user->name }}</p>
                                                <p class="text-gray-600">{{ $order->user->email }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    @if($order->user->phone)
                                    <div class="bg-gradient-to-r from-purple-50 to-purple-100 p-5 rounded-xl">
                                        <div class="flex items-start">
                                            <i class="fas fa-phone text-purple-600 text-xl mr-4 mt-1"></i>
                                            <div>
                                                <h3 class="text-sm font-bold text-gray-700 mb-2">Phone Number</h3>
                                                <p class="text-gray-800 font-medium">{{ $order->user->phone }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Cancellation Details -->
                        @if($order->status === 'cancelled' && $order->cancellation_reason)
                        <div class="bg-gradient-to-b from-white to-red-50 rounded-2xl shadow-xl overflow-hidden border border-red-200 slide-in-right" style="--slide-delay: 0.6s">
                            <div class="px-8 py-6 bg-gradient-to-r from-red-50 to-white border-b border-red-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-red-500 to-pink-600 flex items-center justify-center">
                                        <i class="fas fa-times-circle text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-2xl font-bold text-gray-900">Cancellation Details</h2>
                                        <p class="text-gray-600">Order cancellation information</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-6">
                                <div class="space-y-6">
                                    <div class="bg-gradient-to-r from-red-50 to-red-100 p-5 rounded-xl">
                                        <div class="flex items-start">
                                            <i class="fas fa-comment text-red-600 text-xl mr-4 mt-1"></i>
                                            <div>
                                                <h3 class="text-sm font-bold text-gray-700 mb-2">Reason for Cancellation</h3>
                                                <p class="text-gray-800">{{ $order->cancellation_reason }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    @if($order->cancelled_at)
                                    <div class="bg-gradient-to-r from-orange-50 to-orange-100 p-5 rounded-xl">
                                        <div class="flex items-start">
                                            <i class="fas fa-calendar-times text-orange-600 text-xl mr-4 mt-1"></i>
                                            <div>
                                                <h3 class="text-sm font-bold text-gray-700 mb-2">Cancelled On</h3>
                                                <p class="text-gray-800 font-medium">{{ $order->cancelled_at->format('F d, Y h:i A') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Help & Support -->
                        <div class="bg-gradient-to-b from-blue-50 to-blue-100 rounded-2xl shadow-xl overflow-hidden border border-blue-200 slide-in-right" style="--slide-delay: 0.7s">
                            <div class="px-8 py-6 bg-gradient-to-r from-blue-100 to-blue-200 border-b border-blue-300">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                        <i class="fas fa-headset text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-2xl font-bold text-gray-900">Need Help?</h2>
                                        <p class="text-gray-700">We're here to assist you</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-6">
                                <div class="space-y-4">
                                    <p class="text-blue-800">
                                        <i class="fas fa-info-circle mr-2"></i>
                                        If you have any questions about your order, our customer support team is available 24/7.
                                    </p>
                                    
                                    <div class="space-y-3">
                                        <a href="tel:+15551234567" 
                                           class="flex items-center p-4 bg-white rounded-xl hover:bg-blue-50 transition-all duration-300 group">
                                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-green-400 to-emerald-600 flex items-center justify-center mr-4">
                                                <i class="fas fa-phone text-white"></i>
                                            </div>
                                            <div class="flex-1">
                                                <div class="font-bold text-gray-800">Call Us</div>
                                                <div class="text-blue-600 group-hover:text-blue-800">+1 (555) 123-4567</div>
                                            </div>
                                            <i class="fas fa-chevron-right text-gray-400 group-hover:text-blue-600"></i>
                                        </a>
                                        
                                        <a href="mailto:support@pharmacare.com" 
                                           class="flex items-center p-4 bg-white rounded-xl hover:bg-blue-50 transition-all duration-300 group">
                                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-400 to-blue-600 flex items-center justify-center mr-4">
                                                <i class="fas fa-envelope text-white"></i>
                                            </div>
                                            <div class="flex-1">
                                                <div class="font-bold text-gray-800">Email Us</div>
                                                <div class="text-blue-600 group-hover:text-blue-800">support@pharmacare.com</div>
                                            </div>
                                            <i class="fas fa-chevron-right text-gray-400 group-hover:text-blue-600"></i>
                                        </a>
                                        
                                        <a href="{{ route('contact') }}" 
                                           class="flex items-center p-4 bg-white rounded-xl hover:bg-blue-50 transition-all duration-300 group">
                                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-purple-400 to-purple-600 flex items-center justify-center mr-4">
                                                <i class="fas fa-comments text-white"></i>
                                            </div>
                                            <div class="flex-1">
                                                <div class="font-bold text-gray-800">Live Chat</div>
                                                <div class="text-blue-600 group-hover:text-blue-800">Available 24/7</div>
                                            </div>
                                            <i class="fas fa-chevron-right text-gray-400 group-hover:text-blue-600"></i>
                                        </a>
                                    </div>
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
            
            <form action="{{ route('customer.orders.cancel', $order) }}" method="POST">
                @csrf
                @method('POST')
                
                <div class="mb-8">
                    <label class="block text-sm font-bold text-gray-700 mb-3">
                        <i class="fas fa-comment-alt mr-2 text-gray-500"></i>
                        Reason for Cancellation *
                    </label>
                    <textarea name="cancellation_reason" 
                              rows="4" 
                              required
                              class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-400 transition-all duration-200 text-gray-700 resize-none"
                              placeholder="Please tell us why you're cancelling this order...">{{ old('cancellation_reason') }}</textarea>
                    @error('cancellation_reason')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            {{ $message }}
                        </p>
                    @enderror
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
                        Keep Order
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
    
    /* Modal animations */
    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.5;
        }
    }
    
    .animate-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    
    @keyframes bounce {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-5px);
        }
    }
    
    .animate-bounce {
        animation: bounce 1s infinite;
    }
</style>

<!-- JavaScript -->
<script>
    function showCancelModal() {
        const modal = document.getElementById('cancelOrderModal');
        const modalContent = document.getElementById('modalContent');
        modal.classList.remove('hidden');
        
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
    }
    
    // Close modal when clicking outside or pressing Escape
    window.onclick = function(event) {
        const modal = document.getElementById('cancelOrderModal');
        if (event.target === modal) {
            closeCancelModal();
        }
    };
    
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeCancelModal();
        }
    });
    
    // Scroll animations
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
        const cards = document.querySelectorAll('.bg-white');
        cards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-4px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    });
</script>
@endsection