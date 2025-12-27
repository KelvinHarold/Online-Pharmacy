@extends('layouts.admin')

@section('title', 'Update Order Status')
@section('page-title', 'Update Order Status')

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
                                    <i class="fas fa-sync-alt text-white text-2xl"></i>
                                </div>
                                <div class="absolute -top-2 -right-2 w-8 h-8 bg-gradient-to-r from-yellow-500 to-orange-600 rounded-full flex items-center justify-center text-white text-xs font-bold shadow-lg">
                                    <i class="fas fa-edit"></i>
                                </div>
                            </div>
                            <div>
                                <h1 class="text-3xl md:text-4xl font-bold text-gray-900">Update Order Status</h1>
                                <p class="text-gray-600 mt-2">Manage order status for Order: {{ $order->order_number }}</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('admin.orders.show', $order) }}" 
                               class="group relative overflow-hidden px-6 py-3 bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 font-bold rounded-xl hover:from-gray-200 hover:to-gray-300 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                                <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-1000"></div>
                                <i class="fas fa-arrow-left mr-2"></i>
                                Back to Order
                            </a>
                        </div>
                    </div>
                    
                    <!-- Order Quick Info -->
                    <div class="flex flex-wrap gap-3 slide-in-up" style="--slide-delay: 0.2s">
                        <span class="px-4 py-2 bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800 font-bold rounded-full">
                            <i class="fas fa-hashtag mr-2"></i>{{ $order->order_number }}
                        </span>
                        
                        <span class="px-4 py-2 bg-gradient-to-r from-green-100 to-green-200 text-green-800 font-bold rounded-full">
                            <i class="fas fa-user mr-2"></i>{{ $order->user->name }}
                        </span>
                        
                        <span class="px-4 py-2 bg-gradient-to-r from-yellow-100 to-yellow-200 text-yellow-800 font-bold rounded-full">
                            <i class="fas fa-money-bill-wave mr-2"></i>{{ $order->formatted_total }}
                        </span>
                        
                        <span class="px-4 py-2 bg-gradient-to-r from-purple-100 to-purple-200 text-purple-800 font-bold rounded-full">
                            <i class="fas fa-box mr-2"></i>{{ $order->items->count() }} items
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Content -->
        <section>
            <div class="container mx-auto px-4">
                <div class="max-w-2xl mx-auto">
                    <form action="{{ route('admin.orders.update', $order) }}" method="POST" id="statusUpdateForm">
                        @csrf
                        @method('PUT')
                        
                        <!-- Current Status Card -->
                        <div class="bg-gradient-to-b from-white to-blue-50 rounded-2xl shadow-xl overflow-hidden border border-blue-100 mb-8 slide-in-left" style="--slide-delay: 0.3s">
                            <div class="px-8 py-6 bg-gradient-to-r from-blue-50 to-white border-b border-blue-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                        <i class="fas fa-info-circle text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-lg font-bold text-gray-900">Current Status</h2>
                                        <p class="text-gray-600">View current order status and details</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                <div class="flex items-center justify-between mb-6">
                                    <div>
                                        <div class="text-sm font-bold text-gray-700 mb-2">Current Status</div>
                                        <span class="inline-flex items-center px-4 py-2 rounded-full text-lg font-bold 
                                            @if($order->status == 'completed') bg-gradient-to-r from-green-100 to-green-200 text-green-800
                                            @elseif($order->status == 'approved') bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800
                                            @elseif($order->status == 'pending') bg-gradient-to-r from-yellow-100 to-yellow-200 text-yellow-800
                                            @else bg-gradient-to-r from-red-100 to-red-200 text-red-800 @endif">
                                            <i class="fas 
                                                @if($order->status == 'completed') fa-check-circle
                                                @elseif($order->status == 'approved') fa-check-circle
                                                @elseif($order->status == 'pending') fa-clock
                                                @else fa-times-circle @endif mr-3"></i>
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-sm font-bold text-gray-700 mb-2">Order Date</div>
                                        <div class="text-gray-900">{{ $order->created_at->format('F d, Y') }}</div>
                                        <div class="text-sm text-gray-500">{{ $order->created_at->format('h:i A') }}</div>
                                    </div>
                                </div>
                                
                                <!-- Status Timeline -->
                                <div class="relative">
                                    <div class="absolute left-4 top-0 bottom-0 w-0.5 bg-gradient-to-b from-blue-300 to-purple-300"></div>
                                    
                                    <div class="space-y-6">
                                        <!-- Ordered -->
                                        <div class="flex items-start">
                                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center mr-4 z-10">
                                                <i class="fas fa-shopping-cart text-white text-sm"></i>
                                            </div>
                                            <div class="flex-1">
                                                <div class="font-bold text-gray-900">Order Placed</div>
                                                <div class="text-sm text-gray-600">{{ $order->created_at->format('M d, Y h:i A') }}</div>
                                            </div>
                                        </div>
                                        
                                        <!-- Current Status -->
                                        <div class="flex items-start">
                                            <div class="w-8 h-8 rounded-full bg-gradient-to-r 
                                                @if($order->status == 'completed') from-green-500 to-green-600
                                                @elseif($order->status == 'approved') from-blue-500 to-blue-600
                                                @elseif($order->status == 'pending') from-yellow-500 to-yellow-600
                                                @else from-red-500 to-red-600 @endif flex items-center justify-center mr-4 z-10">
                                                <i class="fas 
                                                    @if($order->status == 'completed') fa-check
                                                    @elseif($order->status == 'approved') fa-check
                                                    @elseif($order->status == 'pending') fa-clock
                                                    @else fa-times @endif text-white text-sm"></i>
                                            </div>
                                            <div class="flex-1">
                                                <div class="font-bold text-gray-900">Current Status: {{ ucfirst($order->status) }}</div>
                                                <div class="text-sm text-gray-600">Last updated: {{ $order->updated_at->diffForHumans() }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Update Status Card -->
                        <div class="bg-gradient-to-b from-white to-indigo-50 rounded-2xl shadow-xl overflow-hidden border border-indigo-100 mb-8 slide-in-right" style="--slide-delay: 0.4s">
                            <div class="px-8 py-6 bg-gradient-to-r from-indigo-50 to-white border-b border-indigo-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-indigo-500 to-indigo-600 flex items-center justify-center">
                                        <i class="fas fa-edit text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-lg font-bold text-gray-900">Update Status</h2>
                                        <p class="text-gray-600">Select new status and provide details</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                <!-- Status Selection -->
                                <div class="mb-8">
                                    <label for="status" class="block text-sm font-bold text-gray-700 mb-4">
                                        <i class="fas fa-tag mr-2 text-blue-500"></i>
                                        New Status *
                                    </label>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        @php
                                            $statusOptions = [
                                                'pending' => ['color' => 'yellow', 'icon' => 'clock', 'label' => 'Pending'],
                                                'approved' => ['color' => 'blue', 'icon' => 'check-circle', 'label' => 'Approved'],
                                                'cancelled' => ['color' => 'red', 'icon' => 'times-circle', 'label' => 'Cancelled'],
                                                'completed' => ['color' => 'green', 'icon' => 'check', 'label' => 'Completed'],
                                            ];
                                        @endphp
                                        
                                        @foreach($statusOptions as $value => $option)
                                            <div class="relative">
                                                <input type="radio" id="status_{{ $value }}" name="status" value="{{ $value }}"
                                                       class="peer sr-only"
                                                       {{ old('status', $order->status) == $value ? 'checked' : '' }}>
                                                <label for="status_{{ $value }}" 
                                                       class="block p-4 border-2 border-gray-300 rounded-xl cursor-pointer transition-all duration-300 hover:border-{{ $option['color'] }}-400 peer-checked:border-{{ $option['color'] }}-500 peer-checked:bg-gradient-to-r peer-checked:from-{{ $option['color'] }}-50 peer-checked:to-white">
                                                    <div class="flex items-center">
                                                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-{{ $option['color'] }}-100 to-{{ $option['color'] }}-200 flex items-center justify-center mr-4">
                                                            <i class="fas fa-{{ $option['icon'] }} text-{{ $option['color'] }}-600"></i>
                                                        </div>
                                                        <div class="flex-1">
                                                            <div class="font-bold text-gray-900">{{ $option['label'] }}</div>
                                                            @if($value == 'pending')
                                                                <div class="text-sm text-gray-600">Order is awaiting approval</div>
                                                            @elseif($value == 'approved')
                                                                <div class="text-sm text-gray-600">Order is approved and processing</div>
                                                            @elseif($value == 'cancelled')
                                                                <div class="text-sm text-gray-600">Order is cancelled</div>
                                                            @else
                                                                <div class="text-sm text-gray-600">Order is completed</div>
                                                            @endif
                                                        </div>
                                                        <div class="w-6 h-6 rounded-full border-2 border-gray-300 peer-checked:border-{{ $option['color'] }}-500 peer-checked:bg-{{ $option['color'] }}-500 flex items-center justify-center">
                                                            <i class="fas fa-check text-white text-xs opacity-0 peer-checked:opacity-100"></i>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                    @error('status')
                                        <div class="mt-3 p-3 bg-gradient-to-r from-red-50 to-red-100 rounded-lg border border-red-200">
                                            <div class="flex items-center text-red-600">
                                                <i class="fas fa-exclamation-circle mr-3"></i>
                                                <span class="font-medium">{{ $message }}</span>
                                            </div>
                                        </div>
                                    @enderror
                                </div>
                                
                                <!-- Cancellation Reason -->
                                <div id="cancellation_reason_container" class="hidden">
                                    <div class="p-6 bg-gradient-to-r from-red-50 to-white rounded-xl border-2 border-red-200">
                                        <div class="flex items-center mb-4">
                                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-red-100 to-red-200 flex items-center justify-center mr-4">
                                                <i class="fas fa-exclamation-triangle text-red-600"></i>
                                            </div>
                                            <div>
                                                <h3 class="font-bold text-red-800">Cancellation Details</h3>
                                                <p class="text-sm text-red-600">Required when cancelling an order</p>
                                            </div>
                                        </div>
                                        
                                        <label for="cancellation_reason" class="block text-sm font-bold text-gray-700 mb-3">
                                            <i class="fas fa-comment-alt mr-2 text-red-500"></i>
                                            Cancellation Reason *
                                        </label>
                                        <div class="relative">
                                            <textarea id="cancellation_reason" name="cancellation_reason" rows="4"
                                                      class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-300 resize-none"
                                                      placeholder="Please provide a reason for cancelling this order...">{{ old('cancellation_reason', $order->cancellation_reason) }}</textarea>
                                            <div class="absolute right-4 top-4">
                                                <i class="fas fa-pen text-gray-400"></i>
                                            </div>
                                        </div>
                                        @error('cancellation_reason')
                                            <div class="mt-3 p-3 bg-gradient-to-r from-red-50 to-red-100 rounded-lg border border-red-200">
                                                <div class="flex items-center text-red-600">
                                                    <i class="fas fa-exclamation-circle mr-3"></i>
                                                    <span class="font-medium">{{ $message }}</span>
                                                </div>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Order Summary Card -->
                        <div class="bg-gradient-to-b from-white to-green-50 rounded-2xl shadow-xl overflow-hidden border border-green-100 mb-8 slide-in-left" style="--slide-delay: 0.5s">
                            <div class="px-8 py-6 bg-gradient-to-r from-green-50 to-white border-b border-green-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center">
                                        <i class="fas fa-receipt text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-lg font-bold text-gray-900">Order Summary</h2>
                                        <p class="text-gray-600">Complete order details</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-4">
                                        <div class="flex items-center justify-between py-3 border-b border-green-100">
                                            <div class="flex items-center">
                                                <i class="fas fa-hashtag text-green-500 mr-3"></i>
                                                <span class="text-sm font-bold text-gray-700">Order Number</span>
                                            </div>
                                            <span class="font-bold text-gray-900">{{ $order->order_number }}</span>
                                        </div>
                                        
                                        <div class="flex items-center justify-between py-3 border-b border-green-100">
                                            <div class="flex items-center">
                                                <i class="fas fa-user text-blue-500 mr-3"></i>
                                                <span class="text-sm font-bold text-gray-700">Customer</span>
                                            </div>
                                            <span class="font-bold text-gray-900">{{ $order->user->name }}</span>
                                        </div>
                                        
                                        <div class="flex items-center justify-between py-3 border-b border-green-100">
                                            <div class="flex items-center">
                                                <i class="fas fa-envelope text-purple-500 mr-3"></i>
                                                <span class="text-sm font-bold text-gray-700">Email</span>
                                            </div>
                                            <span class="font-medium text-gray-900">{{ $order->user->email }}</span>
                                        </div>
                                        
                                        @if($order->user->phone)
                                        <div class="flex items-center justify-between py-3 border-b border-green-100">
                                            <div class="flex items-center">
                                                <i class="fas fa-phone text-blue-500 mr-3"></i>
                                                <span class="text-sm font-bold text-gray-700">Phone</span>
                                            </div>
                                            <span class="font-medium text-gray-900">{{ $order->user->phone }}</span>
                                        </div>
                                        @endif
                                    </div>
                                    
                                    <div class="space-y-4">
                                        <div class="flex items-center justify-between py-3 border-b border-green-100">
                                            <div class="flex items-center">
                                                <i class="fas fa-boxes text-orange-500 mr-3"></i>
                                                <span class="text-sm font-bold text-gray-700">Total Items</span>
                                            </div>
                                            <span class="font-bold text-gray-900">{{ $order->items->count() }} items</span>
                                        </div>
                                        
                                        <div class="flex items-center justify-between py-3 border-b border-green-100">
                                            <div class="flex items-center">
                                                <i class="fas fa-box text-indigo-500 mr-3"></i>
                                                <span class="text-sm font-bold text-gray-700">Total Quantity</span>
                                            </div>
                                            <span class="font-bold text-gray-900">{{ $order->items->sum('quantity') }} units</span>
                                        </div>
                                        
                                        <div class="flex items-center justify-between py-3 border-b border-green-100">
                                            <div class="flex items-center">
                                                <i class="fas fa-money-bill-wave text-yellow-500 mr-3"></i>
                                                <span class="text-sm font-bold text-gray-700">Order Amount</span>
                                            </div>
                                            <span class="text-2xl font-bold text-blue-600">{{ $order->formatted_total }}</span>
                                        </div>
                                        
                                        <div class="flex items-center justify-between py-3">
                                            <div class="flex items-center">
                                                <i class="fas fa-calendar-check text-green-500 mr-3"></i>
                                                <span class="text-sm font-bold text-gray-700">Order Date</span>
                                            </div>
                                            <div class="text-right">
                                                <div class="font-bold text-gray-900">{{ $order->created_at->format('F d, Y') }}</div>
                                                <div class="text-xs text-gray-500">{{ $order->created_at->format('h:i A') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Important Notes Card -->
                        <div class="bg-gradient-to-b from-white to-yellow-50 rounded-2xl shadow-xl overflow-hidden border border-yellow-100 mb-8 slide-in-up" style="--slide-delay: 0.6s">
                            <div class="px-8 py-6 bg-gradient-to-r from-yellow-50 to-white border-b border-yellow-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-yellow-500 to-orange-600 flex items-center justify-center">
                                        <i class="fas fa-exclamation-triangle text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-lg font-bold text-gray-900">Important Notes</h2>
                                        <p class="text-gray-600">Please read before updating status</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-4">
                                        <div class="flex items-start">
                                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-100 to-blue-200 flex items-center justify-center mr-3 mt-1">
                                                <i class="fas fa-check text-blue-600"></i>
                                            </div>
                                            <div>
                                                <div class="font-bold text-blue-800">Approving Orders</div>
                                                <p class="text-sm text-blue-700 mt-1">Will deduct stock from inventory automatically</p>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-start">
                                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-green-100 to-green-200 flex items-center justify-center mr-3 mt-1">
                                                <i class="fas fa-undo text-green-600"></i>
                                            </div>
                                            <div>
                                                <div class="font-bold text-green-800">Cancelling Orders</div>
                                                <p class="text-sm text-green-700 mt-1">Will restore stock to inventory if previously approved</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="space-y-4">
                                        <div class="flex items-start">
                                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-purple-100 to-purple-200 flex items-center justify-center mr-3 mt-1">
                                                <i class="fas fa-truck text-purple-600"></i>
                                            </div>
                                            <div>
                                                <div class="font-bold text-purple-800">Completing Orders</div>
                                                <p class="text-sm text-purple-700 mt-1">Indicates delivery/collection is completed</p>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-start">
                                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-red-100 to-red-200 flex items-center justify-center mr-3 mt-1">
                                                <i class="fas fa-ban text-red-600"></i>
                                            </div>
                                            <div>
                                                <div class="font-bold text-red-800">Permanent Changes</div>
                                                <p class="text-sm text-red-700 mt-1">Status changes cannot be undone</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Stock Impact Warning -->
                                @php
                                    $stockIssues = [];
                                    foreach($order->items as $item) {
                                        if ($item->medicine && $item->medicine->stock_quantity < $item->quantity && $order->status != 'approved') {
                                            $stockIssues[] = $item->medicine->name . ' (Stock: ' . $item->medicine->stock_quantity . ', Needed: ' . $item->quantity . ')';
                                        }
                                    }
                                @endphp
                                
                                @if(!empty($stockIssues) && $order->status != 'approved')
                                <div class="mt-6 p-4 bg-gradient-to-r from-red-50 to-red-100 rounded-xl border-2 border-red-200">
                                    <div class="flex items-center">
                                        <i class="fas fa-exclamation-circle text-red-600 text-2xl mr-4"></i>
                                        <div>
                                            <p class="font-bold text-red-800">Stock Availability Warning!</p>
                                            <p class="text-red-700 text-sm mt-1">
                                                The following medicines have insufficient stock for approval:
                                            </p>
                                            <ul class="list-disc list-inside text-red-600 text-sm mt-2">
                                                @foreach($stockIssues as $issue)
                                                    <li>{{ $issue }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="bg-gradient-to-b from-white to-gray-50 rounded-2xl shadow-xl overflow-hidden border border-gray-200 slide-in-up" style="--slide-delay: 0.7s">
                            <div class="p-8">
                                <div class="flex flex-col md:flex-row items-center justify-between">
                                    <div class="mb-4 md:mb-0">
                                        <div class="flex items-center text-gray-700">
                                            <i class="fas fa-exclamation-circle text-yellow-500 mr-3 text-xl"></i>
                                            <div>
                                                <p class="font-bold">Review carefully before updating</p>
                                                <p class="text-sm text-gray-600">Status changes affect inventory and cannot be undone</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="flex space-x-4">
                                        <a href="{{ route('admin.orders.show', $order) }}" 
                                           class="px-8 py-4 border-2 border-gray-300 text-gray-700 font-bold rounded-xl hover:bg-gray-50 hover:border-gray-400 transition-all duration-300 transform hover:-translate-y-1">
                                            <i class="fas fa-times mr-2"></i>
                                            Cancel
                                        </a>
                                        <button type="submit"
                                                class="group relative overflow-hidden px-8 py-4 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-bold rounded-xl hover:from-blue-600 hover:to-indigo-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                                            <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-1000"></div>
                                            <i class="fas fa-save mr-2 group-hover:rotate-180 transition-transform duration-500"></i>
                                            Update Status
                                            <i class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Preview Section -->
                                <div class="mt-8 pt-6 border-t border-gray-200">
                                    <h4 class="text-lg font-bold text-gray-900 mb-4">Status Change Preview</h4>
                                    <div class="flex items-center">
                                        <div class="flex items-center mr-6">
                                            <div class="w-12 h-12 rounded-xl bg-gradient-to-r 
                                                @if($order->status == 'completed') from-green-100 to-green-200
                                                @elseif($order->status == 'approved') from-blue-100 to-blue-200
                                                @elseif($order->status == 'pending') from-yellow-100 to-yellow-200
                                                @else from-red-100 to-red-200 @endif 
                                                flex items-center justify-center mr-4">
                                                <i class="fas 
                                                    @if($order->status == 'completed') fa-check text-green-600
                                                    @elseif($order->status == 'approved') fa-check text-blue-600
                                                    @elseif($order->status == 'pending') fa-clock text-yellow-600
                                                    @else fa-times text-red-600 @endif"></i>
                                            </div>
                                            <div>
                                                <div class="text-sm font-bold text-gray-700">Current</div>
                                                <div class="font-bold text-gray-900">{{ ucfirst($order->status) }}</div>
                                            </div>
                                        </div>
                                        
                                        <div class="flex-1">
                                            <div class="h-1 bg-gradient-to-r from-gray-300 to-gray-400 rounded-full relative">
                                                <div class="absolute left-0 top-1/2 transform -translate-y-1/2 w-4 h-4 rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 animate-pulse"></div>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center ml-6">
                                            <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-gray-100 to-gray-200 flex items-center justify-center mr-4">
                                                <i class="fas fa-question text-gray-400"></i>
                                            </div>
                                            <div>
                                                <div class="text-sm font-bold text-gray-700">New</div>
                                                <div class="font-bold text-gray-900" id="newStatusPreview">Select status</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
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
    
    /* Radio card hover effects */
    input[type="radio"]:checked + label {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    
    /* Status preview animation */
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }
    
    .animate-pulse {
        animation: pulse 2s infinite;
    }
    
    /* Timeline styling */
    .relative > .absolute {
        z-index: 1;
    }
    
    .relative > .space-y-6 > .flex > .w-8 {
        z-index: 2;
    }
</style>

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // DOM Elements
        const statusRadios = document.querySelectorAll('input[name="status"]');
        const reasonContainer = document.getElementById('cancellation_reason_container');
        const reasonInput = document.getElementById('cancellation_reason');
        const newStatusPreview = document.getElementById('newStatusPreview');
        const statusUpdateForm = document.getElementById('statusUpdateForm');
        
        // Status mapping for preview
        const statusLabels = {
            'pending': 'Pending',
            'approved': 'Approved',
            'cancelled': 'Cancelled',
            'completed': 'Completed'
        };
        
        // Show/hide cancellation reason based on status selection
        function toggleCancellationReason() {
            const selectedStatus = document.querySelector('input[name="status"]:checked');
            
            if (selectedStatus && selectedStatus.value === 'cancelled') {
                reasonContainer.classList.remove('hidden');
                reasonInput.required = true;
                reasonInput.focus();
                
                // Add animation to reason container
                reasonContainer.style.animation = 'none';
                setTimeout(() => {
                    reasonContainer.style.animation = 'slideInFromUp 0.5s ease-out';
                }, 10);
            } else {
                reasonContainer.classList.add('hidden');
                reasonInput.required = false;
            }
            
            // Update preview
            if (selectedStatus) {
                newStatusPreview.textContent = statusLabels[selectedStatus.value];
                newStatusPreview.className = 'font-bold ' + getStatusColorClass(selectedStatus.value);
                
                // Animate the preview
                newStatusPreview.style.transform = 'scale(1.2)';
                setTimeout(() => {
                    newStatusPreview.style.transform = 'scale(1)';
                }, 300);
            }
        }
        
        // Get status color class
        function getStatusColorClass(status) {
            switch(status) {
                case 'completed': return 'text-green-600';
                case 'approved': return 'text-blue-600';
                case 'pending': return 'text-yellow-600';
                case 'cancelled': return 'text-red-600';
                default: return 'text-gray-900';
            }
        }
        
        // Add event listeners to radio buttons
        statusRadios.forEach(radio => {
            radio.addEventListener('change', toggleCancellationReason);
            
            // Initial check for selected radio
            if (radio.checked) {
                toggleCancellationReason();
            }
        });
        
        // Form submission validation
        statusUpdateForm.addEventListener('submit', function(e) {
            const selectedStatus = document.querySelector('input[name="status"]:checked');
            
            if (!selectedStatus) {
                e.preventDefault();
                showError('Please select a status', statusRadios[0]);
                return false;
            }
            
            if (selectedStatus.value === 'cancelled' && !reasonInput.value.trim()) {
                e.preventDefault();
                showError('Cancellation reason is required', reasonInput);
                reasonContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return false;
            }
            
            // Confirm if changing from approved to cancelled (stock restoration)
            const currentStatus = "{{ $order->status }}";
            if (currentStatus === 'approved' && selectedStatus.value === 'cancelled') {
                e.preventDefault();
                
                Swal.fire({
                    title: 'Restore Stock?',
                    html: `Changing from <strong>Approved</strong> to <strong>Cancelled</strong> will restore stock to inventory.<br><br>Do you want to continue?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Yes, restore stock',
                    cancelButtonText: 'Cancel',
                    background: 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                    color: 'white',
                    backdrop: 'rgba(0,0,0,0.5)'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Show loading state
                        const submitBtn = statusUpdateForm.querySelector('button[type="submit"]');
                        const originalText = submitBtn.innerHTML;
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Updating...';
                        submitBtn.disabled = true;
                        
                        setTimeout(() => {
                            statusUpdateForm.submit();
                        }, 500);
                    }
                });
                
                return false;
            }
            
            // Confirm if changing to approved (stock deduction)
            if (selectedStatus.value === 'approved' && currentStatus !== 'approved') {
                e.preventDefault();
                
                // Check stock availability
                const stockIssues = @json($stockIssues);
                if (stockIssues.length > 0) {
                    Swal.fire({
                        title: 'Stock Warning!',
                        html: `The following medicines have insufficient stock:<br><br>
                               <ul class="text-left">
                                   ${stockIssues.map(item => `<li>${item}</li>`).join('')}
                               </ul><br>
                               Do you still want to approve?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Yes, approve anyway',
                        cancelButtonText: 'Cancel',
                        background: 'linear-gradient(135deg, #f59e0b 0%, #d97706 100%)',
                        color: 'white',
                        backdrop: 'rgba(0,0,0,0.5)'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Show loading state
                            const submitBtn = statusUpdateForm.querySelector('button[type="submit"]');
                            const originalText = submitBtn.innerHTML;
                            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Approving...';
                            submitBtn.disabled = true;
                            
                            setTimeout(() => {
                                statusUpdateForm.submit();
                            }, 500);
                        }
                    });
                } else {
                    // No stock issues, proceed normally
                    const submitBtn = statusUpdateForm.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Approving...';
                    submitBtn.disabled = true;
                }
                
                return false;
            }
            
            // Show loading state for other status changes
            const submitBtn = statusUpdateForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Updating...';
            submitBtn.disabled = true;
            
            return true;
        });
        
        // Show error function
        function showError(message, element) {
            // Remove any existing error
            const existingError = element.closest('.mb-8').querySelector('.error-message');
            if (existingError) {
                existingError.remove();
            }
            
            // Create error message
            const errorDiv = document.createElement('div');
            errorDiv.className = 'error-message mt-3 p-3 bg-gradient-to-r from-red-50 to-red-100 text-red-700 rounded-lg border border-red-200 flex items-center';
            errorDiv.innerHTML = `
                <i class="fas fa-exclamation-circle mr-3 text-red-500"></i>
                <span class="font-medium">${message}</span>
            `;
            
            // Insert after the element
            element.closest('.mb-8').appendChild(errorDiv);
            
            // Scroll to error
            errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            // Remove error after 5 seconds
            setTimeout(() => {
                if (errorDiv.parentElement) {
                    errorDiv.remove();
                }
            }, 5000);
        }
        
        // Status change effect
        function animateStatusChange(oldStatus, newStatus) {
            const previewLine = document.querySelector('.h-1.bg-gradient-to-r');
            const dot = document.querySelector('.absolute.w-4.h-4');
            
            // Animate the dot moving
            dot.style.transition = 'left 1s ease-in-out';
            dot.style.left = '100%';
            
            // Change preview text with animation
            setTimeout(() => {
                newStatusPreview.textContent = statusLabels[newStatus];
                newStatusPreview.className = 'font-bold ' + getStatusColorClass(newStatus);
                newStatusPreview.style.animation = 'pulse 0.5s';
            }, 500);
        }
        
        // Listen for radio changes for animation
        statusRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                const oldStatus = "{{ $order->status }}";
                animateStatusChange(oldStatus, this.value);
            });
        });
        
        // Add shake animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes shake {
                0%, 100% { transform: translateX(0); }
                25% { transform: translateX(-5px); }
                75% { transform: translateX(5px); }
            }
        `;
        document.head.appendChild(style);
        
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
        
        // Initialize with current status selected
        const currentStatus = "{{ $order->status }}";
        const currentRadio = document.querySelector(`input[name="status"][value="${currentStatus}"]`);
        if (currentRadio) {
            currentRadio.checked = true;
            toggleCancellationReason();
        }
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