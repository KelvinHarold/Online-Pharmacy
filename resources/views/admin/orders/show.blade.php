@extends('layouts.admin')

@section('title', 'Order Details')
@section('page-title', 'Order Details')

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
                                    <i class="fas fa-receipt text-white text-2xl"></i>
                                </div>
                                <div class="absolute -top-2 -right-2 w-8 h-8 bg-gradient-to-r from-yellow-500 to-orange-600 rounded-full flex items-center justify-center text-white text-xs font-bold shadow-lg">
                                    {{ $order->order_number }}
                                </div>
                            </div>
                            <div>
                                <h1 class="text-3xl md:text-4xl font-bold text-gray-900">Order Details</h1>
                                <p class="text-gray-600 mt-2">Complete information about order {{ $order->order_number }}</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('admin.orders.edit', $order) }}" 
                               class="group relative overflow-hidden px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-bold rounded-xl hover:from-blue-600 hover:to-indigo-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                                <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-1000"></div>
                                <i class="fas fa-edit mr-2 group-hover:rotate-180 transition-transform duration-500"></i>
                                Update Status
                            </a>
                            <a href="{{ route('admin.orders.index') }}" 
                               class="px-6 py-3 border-2 border-gray-300 text-gray-700 font-bold rounded-xl hover:bg-gray-50 hover:border-gray-400 transition-all duration-300 transform hover:-translate-y-1">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Back to Orders
                            </a>
                        </div>
                    </div>
                    
                    <!-- Order Quick Info -->
                    <div class="flex flex-wrap gap-3 slide-in-up" style="--slide-delay: 0.2s">
                        <span class="px-4 py-2 bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800 font-bold rounded-full">
                            <i class="fas fa-hashtag mr-2"></i>{{ $order->order_number }}
                        </span>
                        
                        <span class="px-4 py-2 bg-gradient-to-r 
                            @if($order->status == 'completed') from-green-100 to-green-200 text-green-800
                            @elseif($order->status == 'approved') from-blue-100 to-blue-200 text-blue-800
                            @elseif($order->status == 'pending') from-yellow-100 to-yellow-200 text-yellow-800
                            @else from-red-100 to-red-200 text-red-800 @endif 
                            font-bold rounded-full">
                            <i class="fas 
                                @if($order->status == 'completed') fa-check-circle
                                @elseif($order->status == 'approved') fa-check-circle
                                @elseif($order->status == 'pending') fa-clock
                                @else fa-times-circle @endif mr-2"></i>
                            {{ ucfirst($order->status) }}
                        </span>
                        
                        <span class="px-4 py-2 bg-gradient-to-r from-green-100 to-green-200 text-green-800 font-bold rounded-full">
                            <i class="fas fa-calendar mr-2"></i>{{ $order->formatted_date }}
                        </span>
                        
                        <span class="px-4 py-2 bg-gradient-to-r from-purple-100 to-purple-200 text-purple-800 font-bold rounded-full">
                            <i class="fas fa-money-bill-wave mr-2"></i>{{ $order->formatted_total }}
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Order Timeline -->
        <section class="mb-8">
            <div class="container mx-auto px-4">
                <div class="bg-gradient-to-b from-white to-blue-50 rounded-2xl shadow-xl overflow-hidden border border-blue-100 p-8 slide-in-left" style="--slide-delay: 0.3s">
                    <div class="flex flex-col md:flex-row items-center justify-between mb-6">
                        <div class="flex items-center gap-4 mb-4 md:mb-0">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                <i class="fas fa-history text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-lg font-bold text-gray-900">Order Timeline</h2>
                                <p class="text-gray-600">Track order progress and status</p>
                            </div>
                        </div>
                        <div class="text-3xl font-bold text-blue-600">
                            {{ $order->formatted_total }}
                        </div>
                    </div>
                    
                    <div class="relative">
                        <!-- Timeline Line -->
                        <div class="absolute left-0 right-0 top-1/2 h-1 bg-gradient-to-r from-gray-200 via-gray-300 to-gray-200 transform -translate-y-1/2"></div>
                        
                        <!-- Timeline Steps -->
                        <div class="relative flex justify-between">
                            @php
                                $timelineSteps = [
                                    [
                                        'status' => 'ordered',
                                        'icon' => 'shopping-cart',
                                        'label' => 'Ordered',
                                        'date' => $order->created_at->format('M d'),
                                        'time' => $order->created_at->format('h:i A'),
                                        'active' => true,
                                        'completed' => true,
                                    ],
                                    [
                                        'status' => 'approved',
                                        'icon' => 'check-circle',
                                        'label' => 'Approved',
                                        'date' => $order->approved_at ? $order->approved_at->format('M d') : null,
                                        'time' => $order->approved_at ? $order->approved_at->format('h:i A') : null,
                                        'active' => in_array($order->status, ['approved', 'completed']),
                                        'completed' => $order->approved_at !== null,
                                    ],
                                    [
                                        'status' => 'delivered',
                                        'icon' => 'truck',
                                        'label' => 'Completed',
                                        'date' => $order->status == 'completed' ? $order->updated_at->format('M d') : null,
                                        'time' => $order->status == 'completed' ? $order->updated_at->format('h:i A') : null,
                                        'active' => $order->status == 'completed',
                                        'completed' => $order->status == 'completed',
                                    ],
                                ];
                            @endphp
                            
                            @foreach($timelineSteps as $step)
                            <div class="relative z-10 text-center">
                                <!-- Step Circle -->
                                <div class="w-16 h-16 mx-auto mb-3 rounded-full border-4 border-white shadow-xl flex items-center justify-center 
                                    @if($step['active']) bg-gradient-to-r from-blue-500 to-indigo-600
                                    @else bg-gradient-to-r from-gray-100 to-gray-200 @endif">
                                    @if($step['completed'])
                                        <i class="fas {{ $step['icon'] }} text-white text-xl"></i>
                                    @else
                                        <i class="fas {{ $step['icon'] }} @if($step['active']) text-white @else text-gray-400 @endif text-xl"></i>
                                    @endif
                                </div>
                                
                                <!-- Connecting Line -->
                                @if(!$loop->last)
                                <div class="absolute top-8 left-1/2 w-full h-1 
                                    @if($timelineSteps[$loop->index + 1]['active']) bg-gradient-to-r from-blue-500 to-indigo-600
                                    @else bg-gradient-to-r from-gray-200 to-gray-200 @endif 
                                    transform -translate-y-1/2"></div>
                                @endif
                                
                                <!-- Step Info -->
                                <div>
                                    <div class="font-bold @if($step['active']) text-blue-600 @else text-gray-400 @endif">
                                        {{ $step['label'] }}
                                    </div>
                                    @if($step['date'])
                                    <div class="text-sm @if($step['active']) text-gray-600 @else text-gray-400 @endif">
                                        {{ $step['date'] }}
                                    </div>
                                    <div class="text-xs @if($step['active']) text-gray-500 @else text-gray-400 @endif">
                                        {{ $step['time'] }}
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Content -->
        <section>
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Left Column - Order Items -->
                    <div class="lg:col-span-2 space-y-8">
                        <!-- Order Items Card -->
                        <div class="bg-gradient-to-b from-white to-blue-50 rounded-2xl shadow-xl overflow-hidden border border-blue-100 slide-in-left" style="--slide-delay: 0.4s">
                            <div class="px-8 py-6 bg-gradient-to-r from-blue-50 to-white border-b border-blue-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                        <i class="fas fa-boxes text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-lg font-bold text-gray-900">Order Items</h2>
                                        <p class="text-gray-600">{{ $order->items->count() }} items in this order</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                <div class="space-y-6">
                                    @foreach($order->items as $item)
                                    <div class="bg-gradient-to-r from-gray-50 to-white rounded-xl border-2 border-gray-200 p-6 transform hover:-translate-y-1 transition-all duration-300 group">
                                        <div class="flex flex-col md:flex-row gap-6">
                                            <!-- Medicine Image -->
                                            <div class="md:w-1/4">
                                                @if($item->medicine->image)
                                                    <div class="w-full h-40 rounded-xl overflow-hidden border-4 border-white shadow-lg group-hover:shadow-2xl transition-all duration-300">
                                                        <img src="{{ asset('storage/' . $item->medicine->image) }}" 
                                                             alt="{{ $item->medicine->name }}"
                                                             class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                                                    </div>
                                                @else
                                                    <div class="w-full h-40 rounded-xl bg-gradient-to-r from-gray-100 to-gray-200 border-4 border-white shadow-lg flex items-center justify-center">
                                                        <i class="fas fa-pills text-gray-400 text-4xl"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            
                                            <!-- Medicine Details -->
                                            <div class="md:w-2/4">
                                                <h4 class="font-bold text-xl text-gray-900 mb-3 group-hover:text-blue-700 transition-colors">
                                                    {{ $item->medicine->name }}
                                                </h4>
                                                
                                                <div class="space-y-2">
                                                    @if($item->medicine->generic_name)
                                                    <div class="flex items-center text-gray-600">
                                                        <i class="fas fa-flask mr-2 text-purple-500"></i>
                                                        <span class="text-sm">{{ $item->medicine->generic_name }}</span>
                                                    </div>
                                                    @endif
                                                    
                                                    @if($item->medicine->manufacturer)
                                                    <div class="flex items-center text-gray-600">
                                                        <i class="fas fa-industry mr-2 text-green-500"></i>
                                                        <span class="text-sm">{{ $item->medicine->manufacturer }}</span>
                                                    </div>
                                                    @endif
                                                    
                                                    <div class="flex items-center text-gray-600">
                                                        <i class="fas fa-tag mr-2 text-blue-500"></i>
                                                        <span class="text-sm">{{ $item->medicine->category->name }}</span>
                                                    </div>
                                                    
                                                    <!-- Stock Status -->
                                                    <div class="mt-4">
                                                        @if($item->medicine->stock_quantity >= $item->quantity)
                                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-gradient-to-r from-green-100 to-green-200 text-green-800">
                                                                <i class="fas fa-check-circle mr-2"></i>
                                                                Stock available
                                                            </span>
                                                        @else
                                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-gradient-to-r from-red-100 to-red-200 text-red-800 animate-pulse">
                                                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                                                Insufficient stock
                                                            </span>
                                                        @endif
                                                        
                                                        @if($item->medicine->requires_prescription)
                                                            <span class="ml-2 inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-gradient-to-r from-purple-100 to-purple-200 text-purple-800">
                                                                <i class="fas fa-prescription mr-2"></i>
                                                                Prescription Required
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Price and Quantity -->
                                            <div class="md:w-1/4">
                                                <div class="text-center">
                                                    <div class="text-3xl font-bold text-blue-600 mb-2">{{ $item->formatted_subtotal }}</div>
                                                    <div class="text-gray-600 mb-4">
                                                        {{ $item->formatted_price }} × {{ $item->quantity }}
                                                    </div>
                                                    
                                                    <div class="inline-flex items-center px-4 py-2 rounded-xl bg-gradient-to-r from-blue-50 to-blue-100">
                                                        <span class="text-gray-700 font-bold">{{ $item->quantity }}</span>
                                                        <span class="text-gray-500 ml-2">units</span>
                                                    </div>
                                                </div>
                                                
                                                <!-- View Medicine -->
                                                <div class="mt-4">
                                                    <a href="{{ route('admin.medicines.show', $item->medicine) }}" 
                                                       class="inline-flex items-center text-sm text-blue-600 hover:text-blue-800 font-bold">
                                                        <i class="fas fa-eye mr-2"></i>
                                                        View Medicine
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                
                                <!-- Order Summary -->
                                <div class="mt-8 pt-6 border-t border-blue-200">
                                    <div class="space-y-4">
                                        <div class="flex justify-between items-center py-3 border-b border-blue-100">
                                            <div class="flex items-center">
                                                <i class="fas fa-receipt text-blue-500 mr-3"></i>
                                                <span class="text-gray-700">Subtotal</span>
                                            </div>
                                            <span class="text-xl font-bold text-blue-600">{{ $order->formatted_total }}</span>
                                        </div>
                                        
                                        <div class="flex justify-between items-center py-3 border-b border-blue-100">
                                            <div class="flex items-center">
                                                <i class="fas fa-truck text-green-500 mr-3"></i>
                                                <span class="text-gray-700">Delivery</span>
                                            </div>
                                            <span class="text-xl font-bold text-green-600">FREE</span>
                                        </div>
                                        
                                        <div class="flex justify-between items-center py-4">
                                            <div class="flex items-center">
                                                <i class="fas fa-calculator text-purple-500 mr-3 text-xl"></i>
                                                <span class="text-xl font-bold text-gray-900">Total Amount</span>
                                            </div>
                                            <span class="text-3xl font-bold text-blue-600">{{ $order->formatted_total }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Order Notes -->
                        @if($order->notes)
                        <div class="bg-gradient-to-b from-white to-yellow-50 rounded-2xl shadow-xl overflow-hidden border border-yellow-100 slide-in-left" style="--slide-delay: 0.5s">
                            <div class="px-8 py-6 bg-gradient-to-r from-yellow-50 to-white border-b border-yellow-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-yellow-500 to-orange-600 flex items-center justify-center">
                                        <i class="fas fa-sticky-note text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-lg font-bold text-gray-900">Order Notes</h2>
                                        <p class="text-gray-600">Additional information about this order</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                <div class="p-4 bg-gradient-to-r from-yellow-50 to-white rounded-xl border-2 border-yellow-200">
                                    <p class="text-gray-700 whitespace-pre-line">{{ $order->notes }}</p>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Right Column - Order Information -->
                    <div class="space-y-8">
                        <!-- Customer Information Card -->
                        <div class="bg-gradient-to-b from-white to-green-50 rounded-2xl shadow-xl overflow-hidden border border-green-100 slide-in-right" style="--slide-delay: 0.6s">
                            <div class="px-8 py-6 bg-gradient-to-r from-green-50 to-white border-b border-green-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-green-500 to-teal-600 flex items-center justify-center">
                                        <i class="fas fa-user text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-lg font-bold text-gray-900">Customer Information</h2>
                                        <p class="text-gray-600">Order placed by</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                <div class="flex items-center mb-6">
                                    <div class="w-16 h-16 rounded-full bg-gradient-to-r from-green-100 to-green-200 flex items-center justify-center mr-4">
                                        <i class="fas fa-user text-green-600 text-2xl"></i>
                                    </div>
                                    <div>
                                        <div class="font-bold text-xl text-gray-900">{{ $order->user->name }}</div>
                                        <div class="text-gray-600">Customer since {{ $order->user->created_at->format('M Y') }}</div>
                                    </div>
                                </div>
                                
                                <div class="space-y-4">
                                    <div class="flex items-center justify-between py-3 border-b border-green-100">
                                        <div class="flex items-center">
                                            <i class="fas fa-envelope text-blue-500 mr-3"></i>
                                            <span class="text-sm font-bold text-gray-700">Email</span>
                                        </div>
                                        <span class="font-medium text-gray-900">{{ $order->user->email }}</span>
                                    </div>
                                    
                                    <div class="flex items-center justify-between py-3 border-b border-green-100">
                                        <div class="flex items-center">
                                            <i class="fas fa-phone text-blue-500 mr-3"></i>
                                            <span class="text-sm font-bold text-gray-700">Phone</span>
                                        </div>
                                        <span class="font-medium text-gray-900">{{ $order->user->phone ?? 'Not provided' }}</span>
                                    </div>
                                    
                                    <div class="pt-4">
                                        <a href="{{ route('admin.users.show', $order->user) }}" 
                                           class="group inline-flex items-center gap-2 w-full justify-center px-4 py-3 bg-gradient-to-r from-green-500 to-teal-600 text-white font-bold rounded-xl hover:from-green-600 hover:to-teal-700 transition-all duration-300">
                                            <i class="fas fa-id-card"></i>
                                            View Customer Profile
                                            <i class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Delivery Information Card -->
                        <div class="bg-gradient-to-b from-white to-blue-50 rounded-2xl shadow-xl overflow-hidden border border-blue-100 slide-in-right" style="--slide-delay: 0.7s">
                            <div class="px-8 py-6 bg-gradient-to-r from-blue-50 to-white border-b border-blue-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                        <i class="fas fa-truck text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-lg font-bold text-gray-900">Delivery Information</h2>
                                        <p class="text-gray-600">Shipping and delivery details</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                <div class="p-4 bg-gradient-to-r from-blue-50 to-white rounded-xl border-2 border-blue-200">
                                    <div class="flex items-start">
                                        <i class="fas fa-map-marker-alt text-red-500 text-xl mr-3 mt-1"></i>
                                        <div>
                                            <div class="font-bold text-gray-900 mb-2">Shipping Address</div>
                                            <p class="text-gray-700">{{ $order->shipping_address }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                @if($order->delivery_notes)
                                <div class="mt-4 p-4 bg-gradient-to-r from-yellow-50 to-white rounded-xl border-2 border-yellow-200">
                                    <div class="flex items-start">
                                        <i class="fas fa-info-circle text-yellow-500 text-xl mr-3 mt-1"></i>
                                        <div>
                                            <div class="font-bold text-gray-900 mb-2">Delivery Notes</div>
                                            <p class="text-gray-700">{{ $order->delivery_notes }}</p>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Order Actions Card -->
                        <div class="bg-gradient-to-b from-white to-indigo-50 rounded-2xl shadow-xl overflow-hidden border border-indigo-100 slide-in-up" style="--slide-delay: 0.8s">
                            <div class="px-8 py-6 bg-gradient-to-r from-indigo-50 to-white border-b border-indigo-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-indigo-500 to-indigo-600 flex items-center justify-center">
                                        <i class="fas fa-cogs text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-lg font-bold text-gray-900">Order Actions</h2>
                                        <p class="text-gray-600">Manage order status</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                @if($order->isPending())
                                <div class="space-y-4">
                                    <!-- Approve Button -->
                                    <form action="{{ route('admin.orders.approve', $order) }}" method="POST" class="w-full">
                                        @csrf
                                        <button type="submit" 
                                                class="group relative overflow-hidden w-full px-6 py-4 bg-gradient-to-r from-green-500 to-teal-600 text-white font-bold rounded-xl hover:from-green-600 hover:to-teal-700 transition-all duration-300 shadow-lg hover:shadow-xl">
                                            <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-1000"></div>
                                            <i class="fas fa-check-circle mr-2 group-hover:rotate-180 transition-transform duration-500"></i>
                                            Approve Order
                                            <i class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                                        </button>
                                    </form>
                                    
                                    <!-- Cancel Button -->
                                    <button type="button" 
                                            onclick="showCancelModal()"
                                            class="group relative overflow-hidden w-full px-6 py-4 bg-gradient-to-r from-red-500 to-pink-600 text-white font-bold rounded-xl hover:from-red-600 hover:to-pink-700 transition-all duration-300 shadow-lg hover:shadow-xl">
                                        <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-1000"></div>
                                        <i class="fas fa-times-circle mr-2"></i>
                                        Cancel Order
                                        <i class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                                    </button>
                                </div>
                                @endif
                                
                                @if($order->isApproved())
                                <div class="p-6 bg-gradient-to-r from-green-50 to-green-100 rounded-xl border-2 border-green-200">
                                    <div class="flex items-center">
                                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center mr-4">
                                            <i class="fas fa-check text-white text-xl"></i>
                                        </div>
                                        <div>
                                            <div class="font-bold text-green-800 text-lg">Order Approved</div>
                                            <div class="text-sm text-green-700 mt-1">
                                                Approved on: {{ $order->approved_at->format('F d, Y h:i A') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                
                                @if($order->isCancelled())
                                <div class="p-6 bg-gradient-to-r from-red-50 to-red-100 rounded-xl border-2 border-red-200">
                                    <div class="flex items-center">
                                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-red-500 to-red-600 flex items-center justify-center mr-4">
                                            <i class="fas fa-times text-white text-xl"></i>
                                        </div>
                                        <div>
                                            <div class="font-bold text-red-800 text-lg">Order Cancelled</div>
                                            <div class="text-sm text-red-700 mt-1">
                                                Cancelled on: {{ $order->cancelled_at->format('F d, Y h:i A') }}
                                            </div>
                                            @if($order->cancellation_reason)
                                            <div class="mt-3 p-3 bg-gradient-to-r from-red-100 to-red-50 rounded-lg border border-red-200">
                                                <div class="font-bold text-red-800 mb-1">Reason:</div>
                                                <p class="text-red-700">{{ $order->cancellation_reason }}</p>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Order Information Card -->
                        <div class="bg-gradient-to-b from-white to-purple-50 rounded-2xl shadow-xl overflow-hidden border border-purple-100 slide-in-up" style="--slide-delay: 0.9s">
                            <div class="px-8 py-6 bg-gradient-to-r from-purple-50 to-white border-b border-purple-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-purple-500 to-purple-600 flex items-center justify-center">
                                        <i class="fas fa-info-circle text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-lg font-bold text-gray-900">Order Information</h2>
                                        <p class="text-gray-600">Technical details</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                <div class="space-y-4">
                                    <div class="flex items-center justify-between py-3 border-b border-purple-100">
                                        <div class="flex items-center">
                                            <i class="fas fa-hashtag text-purple-500 mr-3"></i>
                                            <span class="text-sm font-bold text-gray-700">Order Number</span>
                                        </div>
                                        <span class="font-bold text-gray-900">{{ $order->order_number }}</span>
                                    </div>
                                    
                                    <div class="flex items-center justify-between py-3 border-b border-purple-100">
                                        <div class="flex items-center">
                                            <i class="fas fa-calendar text-purple-500 mr-3"></i>
                                            <span class="text-sm font-bold text-gray-700">Order Date</span>
                                        </div>
                                        <div class="text-right">
                                            <div class="font-bold text-gray-900">{{ $order->created_at->format('F d, Y') }}</div>
                                            <div class="text-xs text-gray-500">{{ $order->created_at->format('h:i A') }}</div>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center justify-between py-3 border-b border-purple-100">
                                        <div class="flex items-center">
                                            <i class="fas fa-tag text-purple-500 mr-3"></i>
                                            <span class="text-sm font-bold text-gray-700">Order Status</span>
                                        </div>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold 
                                            @if($order->status == 'completed') bg-gradient-to-r from-green-100 to-green-200 text-green-800
                                            @elseif($order->status == 'approved') bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800
                                            @elseif($order->status == 'pending') bg-gradient-to-r from-yellow-100 to-yellow-200 text-yellow-800
                                            @else bg-gradient-to-r from-red-100 to-red-200 text-red-800 @endif">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </div>
                                    
                                    <div class="flex items-center justify-between py-3">
                                        <div class="flex items-center">
                                            <i class="fas fa-credit-card text-purple-500 mr-3"></i>
                                            <span class="text-sm font-bold text-gray-700">Payment Status</span>
                                        </div>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-gradient-to-r from-yellow-100 to-yellow-200 text-yellow-800">
                                            <i class="fas fa-calendar-check mr-2"></i>
                                            Booking
                                        </span>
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
@if($order->isPending())
<div id="cancelOrderModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 hidden">
    <div class="absolute inset-0 bg-black bg-opacity-50 backdrop-blur-sm" onclick="closeCancelModal()"></div>
    
    <div class="relative bg-gradient-to-br from-white to-red-50 rounded-2xl shadow-2xl overflow-hidden border border-red-200 w-full max-w-lg transform transition-all duration-300 scale-95">
        <div class="px-8 py-6 bg-gradient-to-r from-red-50 to-white border-b border-red-200">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-red-500 to-red-600 flex items-center justify-center">
                    <i class="fas fa-times-circle text-white text-xl"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Cancel Order</h2>
                    <p class="text-gray-600">Please provide a reason for cancellation</p>
                </div>
            </div>
        </div>
        
        <form action="{{ route('admin.orders.cancel', $order) }}" method="POST" id="cancelForm">
            @csrf
            <div class="p-8">
                <div class="mb-6">
                    <label for="cancellation_reason" class="block text-sm font-bold text-gray-700 mb-3">
                        <i class="fas fa-comment-alt mr-2 text-red-500"></i>
                        Cancellation Reason *
                    </label>
                    <div class="relative">
                        <textarea id="cancellation_reason" name="cancellation_reason" rows="4" required
                                  class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-300 resize-none"
                                  placeholder="Enter detailed reason for cancelling this order..."></textarea>
                        <div class="absolute right-4 top-4">
                            <i class="fas fa-pen text-gray-400"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Impact Warning -->
                <div class="p-4 bg-gradient-to-r from-yellow-50 to-yellow-100 rounded-xl border-2 border-yellow-200 mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-yellow-600 text-2xl mr-4"></i>
                        <div>
                            <p class="font-bold text-yellow-800">Important Notice</p>
                            <p class="text-yellow-700 text-sm mt-1">
                                Cancelling this order will notify the customer and cannot be undone.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="px-8 py-6 bg-gradient-to-r from-gray-50 to-white border-t border-gray-200">
                <div class="flex justify-end space-x-4">
                    <button type="button" 
                            onclick="closeCancelModal()"
                            class="px-6 py-3 border-2 border-gray-300 text-gray-700 font-bold rounded-xl hover:bg-gray-50 hover:border-gray-400 transition-all duration-300 transform hover:-translate-y-1">
                        <i class="fas fa-times mr-2"></i>
                        Keep Order
                    </button>
                    <button type="submit"
                            class="group relative overflow-hidden px-6 py-3 bg-gradient-to-r from-red-500 to-pink-600 text-white font-bold rounded-xl hover:from-red-600 hover:to-pink-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-1000"></div>
                        <i class="fas fa-ban mr-2"></i>
                        Confirm Cancellation
                        <i class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function showCancelModal() {
        const modal = document.getElementById('cancelOrderModal');
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.style.opacity = '1';
            modal.querySelector('.transform').classList.remove('scale-95');
            modal.querySelector('.transform').classList.add('scale-100');
        }, 10);
        
        // Focus on textarea
        document.getElementById('cancellation_reason').focus();
    }
    
    function closeCancelModal() {
        const modal = document.getElementById('cancelOrderModal');
        modal.querySelector('.transform').classList.remove('scale-100');
        modal.querySelector('.transform').classList.add('scale-95');
        modal.style.opacity = '0';
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }
    
    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeCancelModal();
        }
    });
    
    // Cancel form submission with validation
    document.getElementById('cancelForm').addEventListener('submit', function(e) {
        const reason = document.getElementById('cancellation_reason').value.trim();
        if (!reason) {
            e.preventDefault();
            const textarea = document.getElementById('cancellation_reason');
            textarea.focus();
            textarea.classList.add('border-red-500', 'animate-pulse');
            setTimeout(() => {
                textarea.classList.remove('animate-pulse');
            }, 1000);
        }
    });
</script>
@endpush
@endif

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
    
    /* Modal animation */
    .transform {
        transition: transform 0.3s ease-out;
    }
    
    /* Timeline animation */
    .relative > .absolute {
        transition: width 0.5s ease-in-out;
    }
    
    /* Hover effects */
    .hover-lift {
        transition: transform 0.3s ease;
    }
    
    .hover-lift:hover {
        transform: translateY(-4px);
    }
</style>

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animate timeline steps
        function animateTimeline() {
            const timelineSteps = document.querySelectorAll('.relative > .text-center');
            timelineSteps.forEach((step, index) => {
                setTimeout(() => {
                    step.style.opacity = '1';
                    step.style.transform = 'translateY(0)';
                }, index * 200);
            });
        }
        
        animateTimeline();
        
        // Stock availability indicators
        const stockIndicators = document.querySelectorAll('.bg-gradient-to-r');
        stockIndicators.forEach(indicator => {
            if (indicator.textContent.includes('Insufficient stock')) {
                // Add pulsating animation
                indicator.style.animation = 'pulse 2s infinite';
            }
        });
        
        // Item hover effects
        const orderItems = document.querySelectorAll('.bg-gradient-to-r.from-gray-50');
        orderItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-8px)';
                this.style.boxShadow = '0 20px 40px rgba(0,0,0,0.1)';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(-1px)';
                this.style.boxShadow = '';
            });
        });
        
        // Status color coding
        function updateStatusColors() {
            const statusElements = document.querySelectorAll('[class*="bg-gradient-to-r"]');
            statusElements.forEach(element => {
                const text = element.textContent.trim();
                let newClass = element.className;
                
                if (text.includes('Pending')) {
                    newClass = newClass.replace(/from-[\w]+-100/g, 'from-yellow-100')
                                      .replace(/to-[\w]+-200/g, 'to-yellow-200')
                                      .replace(/text-[\w]+-800/g, 'text-yellow-800');
                } else if (text.includes('Approved')) {
                    newClass = newClass.replace(/from-[\w]+-100/g, 'from-blue-100')
                                      .replace(/to-[\w]+-200/g, 'to-blue-200')
                                      .replace(/text-[\w]+-800/g, 'text-blue-800');
                } else if (text.includes('Completed')) {
                    newClass = newClass.replace(/from-[\w]+-100/g, 'from-green-100')
                                      .replace(/to-[\w]+-200/g, 'to-green-200')
                                      .replace(/text-[\w]+-800/g, 'text-green-800');
                } else if (text.includes('Cancelled')) {
                    newClass = newClass.replace(/from-[\w]+-100/g, 'from-red-100')
                                      .replace(/to-[\w]+-200/g, 'to-red-200')
                                      .replace(/text-[\w]+-800/g, 'text-red-800');
                }
                
                element.className = newClass;
            });
        }
        
        updateStatusColors();
        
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
        
        // Add animation for total amount
        const totalAmount = document.querySelector('.text-3xl.font-bold.text-blue-600');
        if (totalAmount) {
            totalAmount.style.opacity = '0';
            totalAmount.style.transform = 'scale(0.8)';
            
            setTimeout(() => {
                totalAmount.style.transition = 'all 0.5s ease-out';
                totalAmount.style.opacity = '1';
                totalAmount.style.transform = 'scale(1)';
            }, 500);
        }
        
        // Print order details
        const printBtn = document.createElement('button');
        printBtn.className = 'fixed bottom-4 right-4 px-4 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-full shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300 z-40';
        printBtn.innerHTML = '<i class="fas fa-print"></i>';
        printBtn.title = 'Print Order Details';
        printBtn.addEventListener('click', function() {
            window.print();
        });
        document.body.appendChild(printBtn);
    });
</script>

<!-- Print Styles -->
<style>
    @media print {
        .fixed {
            display: none !important;
        }
        
        .bg-gradient-to-br {
            background: white !important;
        }
        
        .rounded-2xl {
            border-radius: 0 !important;
            box-shadow: none !important;
            border: 1px solid #e5e7eb !important;
        }
        
        .slide-in-left,
        .slide-in-right,
        .slide-in-up,
        .slide-in-down {
            opacity: 1 !important;
            transform: none !important;
            animation: none !important;
        }
        
        .container {
            max-width: 100% !important;
            padding: 0 !important;
        }
        
        .py-8, .py-6, .py-4, .py-3 {
            padding-top: 1rem !important;
            padding-bottom: 1rem !important;
        }
        
        .px-8, .px-6, .px-4 {
            padding-left: 1rem !important;
            padding-right: 1rem !important;
        }
        
        .grid {
            display: block !important;
        }
        
        .grid > * {
            margin-bottom: 2rem !important;
        }
        
        .hidden {
            display: none !important;
        }
    }
</style>
@endsection