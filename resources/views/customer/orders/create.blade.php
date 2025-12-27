@extends('layouts.app')

@section('title', 'Checkout - Online Pharmacy')

@section('content')
<!-- Animated Background -->
<div class="relative min-h-screen overflow-hidden">
    <!-- Gradient Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50"></div>
    
    <!-- Floating Elements -->
    <div class="absolute top-10 left-5 w-72 h-72 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    <div class="absolute bottom-10 right-5 w-72 h-72 bg-green-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    <div class="absolute top-1/2 left-1/4 w-64 h-64 bg-purple-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    <div class="absolute top-1/4 right-1/3 w-48 h-48 bg-orange-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    
    <!-- Main Content -->
    <div class="relative z-10">
        <!-- Progress Steps -->
        <section class="py-10">
            <div class="container mx-auto px-4">
                <div class="max-w-4xl mx-auto mb-12 slide-in-down" style="--slide-delay: 0.2s">
                    <div class="flex flex-col md:flex-row items-center justify-center gap-2 md:gap-4">
                        <!-- Step 1: Cart -->
                        <div class="flex items-center">
                            <div class="w-14 h-14 rounded-full bg-gradient-to-r from-green-500 to-emerald-600 text-white flex items-center justify-center shadow-lg transform hover:scale-110 transition-transform duration-300">
                                <i class="fas fa-check text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-green-600">Step 1</div>
                                <div class="text-lg font-bold text-gray-800">Cart</div>
                            </div>
                        </div>
                        
                        <div class="hidden md:block w-32 h-1 bg-gradient-to-r from-green-600 to-blue-600 mx-4 rounded-full"></div>
                        <div class="md:hidden w-8 h-1 bg-gradient-to-r from-green-600 to-blue-600 my-2 rounded-full"></div>
                        
                        <!-- Step 2: Checkout (Current) -->
                        <div class="flex items-center">
                            <div class="w-14 h-14 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 text-white flex items-center justify-center shadow-lg transform hover:scale-110 transition-transform duration-300 relative">
                                <span class="text-xl font-bold">2</span>
                                <div class="absolute -top-2 -right-2 w-6 h-6 bg-blue-600 rounded-full flex items-center justify-center animate-pulse">
                                    <div class="w-2 h-2 bg-white rounded-full"></div>
                                </div>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-blue-600">Step 2</div>
                                <div class="text-lg font-bold text-gray-800">Checkout</div>
                            </div>
                        </div>
                        
                        <div class="hidden md:block w-32 h-1 bg-gradient-to-r from-blue-600 to-gray-300 mx-4 rounded-full"></div>
                        <div class="md:hidden w-8 h-1 bg-gradient-to-r from-blue-600 to-gray-300 my-2 rounded-full"></div>
                        
                        <!-- Step 3: Confirmation -->
                        <div class="flex items-center">
                            <div class="w-14 h-14 rounded-full bg-gradient-to-r from-gray-200 to-gray-300 text-gray-500 flex items-center justify-center">
                                <span class="text-xl font-bold">3</span>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-500">Step 3</div>
                                <div class="text-lg font-bold text-gray-500">Confirmation</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Page Header -->
                <div class="max-w-4xl mx-auto mb-10 slide-in-up" style="--slide-delay: 0.3s">
                    <div class="text-center">
                        <div class="inline-flex items-center gap-3 px-6 py-3 bg-gradient-to-r from-blue-100 to-purple-100 rounded-full mb-6">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                                <i class="fas fa-shopping-cart text-white"></i>
                            </div>
                            <span class="text-lg font-bold text-gray-800">Final Step</span>
                        </div>
                        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                            Secure Checkout
                            <span class="block text-2xl md:text-3xl font-normal text-gray-600 mt-3">
                                Review your order and complete your purchase
                            </span>
                        </h1>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Form Section -->
        <section class="py-6">
            <div class="container mx-auto px-4">
                <div class="max-w-6xl mx-auto">
                    @if(session('error'))
                        <div class="bg-gradient-to-r from-red-500 to-pink-600 text-white px-6 py-4 rounded-xl shadow-lg mb-8 slide-in-down animate-slide-down">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-circle text-2xl mr-3"></i>
                                <div>
                                    <p class="font-bold">{{ session('error') }}</p>
                                    <p class="text-sm opacity-90">Please try again</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('customer.orders.store') }}" method="POST">
                        @csrf
                        
                        <div class="grid lg:grid-cols-3 gap-8">
                            <!-- Left Column: Order Details -->
                            <div class="lg:col-span-2 space-y-8">
                                <!-- Cart Items -->
                                <div class="bg-gradient-to-b from-white to-gray-50 rounded-2xl shadow-xl overflow-hidden border border-gray-200 slide-in-left" style="--slide-delay: 0.4s">
                                    <div class="px-8 py-6 bg-gradient-to-r from-blue-50 to-white border-b border-gray-200">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                                                <i class="fas fa-pills text-white"></i>
                                            </div>
                                            <div>
                                                <h2 class="text-2xl font-bold text-gray-900">Order Items</h2>
                                                <p class="text-gray-600">{{ count($cartItems) }} items in your cart</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="p-6">
                                        @foreach($cartItems as $medicineId => $item)
                                        <div class="flex items-center bg-white rounded-xl p-4 mb-4 border border-gray-100 hover:border-blue-200 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                                            <!-- Medicine Image -->
                                            <div class="w-24 h-24 rounded-xl overflow-hidden mr-6 flex-shrink-0">
                                                @if($item['medicine']->image)
                                                    <img src="{{ Storage::url($item['medicine']->image) }}" 
                                                         alt="{{ $item['medicine']->name }}"
                                                         class="w-full h-full object-cover hover:scale-110 transition-transform duration-500">
                                                @else
                                                    <div class="w-full h-full bg-gradient-to-br from-blue-100 to-green-100 flex items-center justify-center">
                                                        <i class="fas fa-pills text-gray-400 text-3xl"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            
                                            <!-- Medicine Details -->
                                            <div class="flex-1">
                                                <div class="flex justify-between items-start">
                                                    <div>
                                                        <h3 class="font-bold text-gray-800 text-lg mb-1">{{ $item['medicine']->name }}</h3>
                                                        <p class="text-sm text-gray-600">{{ $item['medicine']->category->name ?? 'Uncategorized' }}</p>
                                                    </div>
                                                    <div class="text-2xl font-bold text-blue-600">
                                                        ${{ number_format($item['subtotal'], 2) }}
                                                    </div>
                                                </div>
                                                
                                                <div class="flex items-center justify-between mt-4">
                                                    <div class="flex items-center gap-4">
                                                        <div class="bg-gradient-to-r from-blue-50 to-blue-100 px-4 py-2 rounded-lg">
                                                            <span class="text-gray-700 font-medium">Quantity: {{ $item['quantity'] }}</span>
                                                        </div>
                                                        @if($item['medicine']->requires_prescription)
                                                            <span class="px-3 py-1 bg-gradient-to-r from-yellow-400 to-orange-500 text-white text-xs font-bold rounded-full flex items-center gap-1">
                                                                <i class="fas fa-prescription-bottle-alt"></i>
                                                                Prescription Required
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div class="text-sm text-gray-500">
                                                        ${{ number_format($item['medicine']->price, 2) }} each
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Shipping Information -->
                                <div class="bg-gradient-to-b from-white to-gray-50 rounded-2xl shadow-xl overflow-hidden border border-gray-200 slide-in-left" style="--slide-delay: 0.5s">
                                    <div class="px-8 py-6 bg-gradient-to-r from-green-50 to-white border-b border-gray-200">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-green-500 to-emerald-600 flex items-center justify-center">
                                                <i class="fas fa-truck text-white"></i>
                                            </div>
                                            <div>
                                                <h2 class="text-2xl font-bold text-gray-900">Shipping Information</h2>
                                                <p class="text-gray-600">Where should we deliver your medicines?</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="p-6">
                                        <!-- User Info -->
                                        <div class="grid md:grid-cols-2 gap-6 mb-8">
                                            <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl p-5">
                                                <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                                                    <i class="fas fa-user-circle mr-2 text-blue-500"></i>
                                                    Full Name
                                                </label>
                                                <input type="text" 
                                                       value="{{ auth()->user()->name }}"
                                                       class="w-full px-4 py-3 bg-white border-2 border-blue-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300"
                                                       disabled>
                                            </div>
                                            
                                            <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-xl p-5">
                                                <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                                                    <i class="fas fa-envelope mr-2 text-green-500"></i>
                                                    Email Address
                                                </label>
                                                <input type="email" 
                                                       value="{{ auth()->user()->email }}"
                                                       class="w-full px-4 py-3 bg-white border-2 border-green-200 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-300"
                                                       disabled>
                                            </div>
                                        </div>
                                        
                                        <!-- Shipping Address -->
                                        <div class="mb-8">
                                            <label for="shipping_address" class="block text-sm font-bold text-gray-700 mb-3 flex items-center">
                                                <i class="fas fa-map-marker-alt mr-2 text-red-500"></i>
                                                Shipping Address *
                                            </label>
                                            <div class="relative">
                                                <textarea id="shipping_address" 
                                                          name="shipping_address" 
                                                          rows="3" 
                                                          required
                                                          class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 resize-none"
                                                          placeholder="Enter your complete shipping address...">{{ old('shipping_address', auth()->user()->address) }}</textarea>
                                                <div class="absolute right-3 top-3">
                                                    <i class="fas fa-home text-gray-400"></i>
                                                </div>
                                            </div>
                                            @error('shipping_address')
                                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                                    <i class="fas fa-exclamation-circle mr-2"></i>
                                                    {{ $message }}
                                                </p>
                                            @enderror
                                        </div>
                                        
                                        <!-- Additional Notes -->
                                        <div>
                                            <label for="notes" class="block text-sm font-bold text-gray-700 mb-3 flex items-center">
                                                <i class="fas fa-sticky-note mr-2 text-purple-500"></i>
                                                Order Notes (Optional)
                                            </label>
                                            <div class="relative">
                                                <textarea id="notes" 
                                                          name="notes" 
                                                          rows="2"
                                                          class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all duration-300 resize-none"
                                                          placeholder="Any special instructions or notes for your order...">{{ old('notes') }}</textarea>
                                                <div class="absolute right-3 top-3">
                                                    <i class="fas fa-comment-dots text-gray-400"></i>
                                                </div>
                                            </div>
                                            <p class="mt-2 text-sm text-gray-500 flex items-center">
                                                <i class="fas fa-lightbulb mr-2 text-yellow-500"></i>
                                                Please include any special delivery instructions
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column: Order Summary -->
                            <div class="lg:col-span-1">
                                <div class="bg-gradient-to-b from-white to-blue-50 rounded-2xl shadow-2xl p-8 sticky top-6 slide-in-right" style="--slide-delay: 0.6s">
                                    <div class="flex items-center gap-4 mb-8">
                                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                                            <i class="fas fa-receipt text-white text-xl"></i>
                                        </div>
                                        <div>
                                            <h2 class="text-2xl font-bold text-gray-900">Order Summary</h2>
                                            <p class="text-gray-600">Complete order overview</p>
                                        </div>
                                    </div>
                                    
                                    <!-- Order Items Summary -->
                                    <div class="mb-8">
                                        <h3 class="font-bold text-gray-700 mb-4 flex items-center">
                                            <i class="fas fa-shopping-basket mr-2 text-blue-500"></i>
                                            Items ({{ count($cartItems) }})
                                        </h3>
                                        <div class="space-y-4 max-h-48 overflow-y-auto pr-2 custom-scrollbar">
                                            @foreach($cartItems as $medicineId => $item)
                                            <div class="flex justify-between items-center bg-white rounded-lg p-3 border border-gray-100">
                                                <div class="flex-1">
                                                    <div class="font-medium text-gray-800 truncate">{{ $item['medicine']->name }}</div>
                                                    <div class="text-sm text-gray-500">Qty: {{ $item['quantity'] }}</div>
                                                </div>
                                                <div class="text-lg font-bold text-green-600">
                                                    ${{ number_format($item['subtotal'], 2) }}
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    
                                    <!-- Divider -->
                                    <hr class="my-6 border-gray-300 border-dashed">
                                    
                                    <!-- Totals -->
                                    <div class="space-y-4 mb-8">
                                        <div class="flex justify-between items-center">
                                            <span class="text-gray-600">Subtotal</span>
                                            <span class="text-xl font-bold text-gray-800">${{ number_format($total, 2) }}</span>
                                        </div>
                                        
                                        <div class="flex justify-between items-center">
                                            <span class="text-gray-600 flex items-center">
                                                <i class="fas fa-shipping-fast mr-2 text-green-500"></i>
                                                Shipping
                                            </span>
                                            <span class="text-lg font-bold text-green-600">FREE</span>
                                        </div>
                                        
                                        <div class="flex justify-between items-center">
                                            <span class="text-gray-600 flex items-center">
                                                <i class="fas fa-percentage mr-2 text-orange-500"></i>
                                                Tax (10%)
                                            </span>
                                            <span class="text-lg font-bold text-orange-600">${{ number_format($total * 0.1, 2) }}</span>
                                        </div>
                                        
                                        <hr class="my-2 border-gray-300">
                                        
                                        <div class="flex justify-between items-center pt-4 border-t border-gray-300">
                                            <span class="text-2xl font-bold text-gray-900">Total Amount</span>
                                            <span class="text-3xl font-bold text-blue-600">${{ number_format($total + ($total * 0.1), 2) }}</span>
                                        </div>
                                    </div>
                                    
                                    <!-- Payment Info -->
                                    <div class="mb-8 p-5 bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl border border-blue-200">
                                        <div class="flex items-center mb-3">
                                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center mr-3">
                                                <i class="fas fa-credit-card text-white"></i>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-blue-600">Payment Method</h4>
                                                <p class="text-sm text-gray-600">How you'll pay</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-between bg-white rounded-lg p-4">
                                            <div class="flex items-center">
                                                <i class="fas fa-money-bill-wave text-3xl text-green-500 mr-3"></i>
                                                <div>
                                                    <div class="font-bold text-gray-800">Cash on Delivery</div>
                                                    <div class="text-sm text-gray-600">Pay when you receive</div>
                                                </div>
                                            </div>
                                            <div class="text-green-500">
                                                <i class="fas fa-check-circle text-2xl"></i>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Terms and Conditions -->
                                    <div class="mb-8">
                                        <label class="flex items-start bg-gradient-to-r from-gray-50 to-white rounded-xl p-4 border border-gray-200 hover:border-blue-300 transition-colors duration-300">
                                            <input type="checkbox" 
                                                   required
                                                   class="mt-1 mr-4 w-5 h-5 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
                                            <span class="text-sm text-gray-700">
                                                I agree to the 
                                                <a href="#" class="text-blue-600 hover:text-blue-800 font-semibold hover:underline">Terms and Conditions</a> 
                                                and 
                                                <a href="#" class="text-blue-600 hover:text-blue-800 font-semibold hover:underline">Privacy Policy</a>
                                                <div class="text-xs text-gray-500 mt-2">
                                                    By placing this order, you confirm that all information provided is accurate.
                                                </div>
                                            </span>
                                        </label>
                                    </div>
                                    
                                    <!-- Action Buttons -->
                                    <div class="space-y-4">
                                        <button type="submit" 
                                                class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-4 px-6 rounded-xl font-bold hover:from-blue-700 hover:to-purple-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 flex items-center justify-center group">
                                            <i class="fas fa-lock text-xl mr-3"></i>
                                            <span class="text-lg">Place Secure Order</span>
                                            <i class="fas fa-arrow-right ml-3 group-hover:translate-x-2 transition-transform duration-300"></i>
                                        </button>
                                        
                                        <a href="{{ route('customer.cart.index') }}" 
                                           class="w-full border-2 border-gray-300 text-gray-700 py-4 px-6 rounded-xl font-bold hover:bg-gray-50 hover:border-gray-400 transition-all duration-300 flex items-center justify-center group">
                                            <i class="fas fa-arrow-left mr-3 group-hover:-translate-x-2 transition-transform duration-300"></i>
                                            <span class="text-lg">Back to Cart</span>
                                        </a>
                                    </div>
                                    
                                    <!-- Security & Support -->
                                    <div class="mt-8 pt-6 border-t border-gray-300">
                                        <div class="grid grid-cols-2 gap-4">
                                            <div class="text-center">
                                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-green-100 to-emerald-200 flex items-center justify-center mx-auto mb-2">
                                                    <i class="fas fa-shield-alt text-green-600 text-xl"></i>
                                                </div>
                                                <div class="text-xs font-semibold text-gray-700">256-bit SSL</div>
                                                <div class="text-xs text-gray-500">Secure Checkout</div>
                                            </div>
                                            
                                            <div class="text-center">
                                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-100 to-blue-200 flex items-center justify-center mx-auto mb-2">
                                                    <i class="fas fa-headset text-blue-600 text-xl"></i>
                                                </div>
                                                <div class="text-xs font-semibold text-gray-700">24/7 Support</div>
                                                <div class="text-xs text-gray-500">Need Help?</div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Estimated Delivery -->
                                    <div class="mt-6 p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-200">
                                        <div class="flex items-center">
                                            <i class="fas fa-clock text-green-600 text-lg mr-3"></i>
                                            <div>
                                                <div class="text-sm font-bold text-green-800">Estimated Delivery</div>
                                                <div class="text-xs text-green-700">Within 2-3 business days</div>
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

        <!-- Trust Badges -->
        <section class="py-16">
            <div class="container mx-auto px-4">
                <div class="max-w-4xl mx-auto slide-in-up" style="--slide-delay: 0.7s">
                    <h3 class="text-3xl font-bold text-center text-gray-900 mb-12">Why Shop With Us?</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="bg-gradient-to-b from-white to-blue-50 rounded-2xl p-8 border border-blue-100 text-center hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                            <div class="w-16 h-16 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-shield-alt text-white text-2xl"></i>
                            </div>
                            <h4 class="text-xl font-bold text-gray-900 mb-3">Secure Payment</h4>
                            <p class="text-gray-600">Your payment information is encrypted and secure</p>
                        </div>
                        
                        <div class="bg-gradient-to-b from-white to-green-50 rounded-2xl p-8 border border-green-100 text-center hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                            <div class="w-16 h-16 rounded-full bg-gradient-to-r from-green-500 to-emerald-600 flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-truck text-white text-2xl"></i>
                            </div>
                            <h4 class="text-xl font-bold text-gray-900 mb-3">Free Shipping</h4>
                            <p class="text-gray-600">Free delivery on all medicine orders</p>
                        </div>
                        
                        <div class="bg-gradient-to-b from-white to-purple-50 rounded-2xl p-8 border border-purple-100 text-center hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                            <div class="w-16 h-16 rounded-full bg-gradient-to-r from-purple-500 to-pink-600 flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-headset text-white text-2xl"></i>
                            </div>
                            <h4 class="text-xl font-bold text-gray-900 mb-3">24/7 Support</h4>
                            <p class="text-gray-600">Our pharmacists are always here to help</p>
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
    
    .animate-slide-down {
        animation: slideInFromDown 0.5s ease-out;
    }
    
    /* Custom scrollbar */
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: linear-gradient(to bottom, #3b82f6, #8b5cf6);
        border-radius: 3px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(to bottom, #2563eb, #7c3aed);
    }
    
    /* Sticky positioning */
    .sticky {
        position: -webkit-sticky;
        position: sticky;
    }
    
    /* Progress step animations */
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
</style>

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
        
        // Form validation enhancement
        const form = document.querySelector('form');
        const shippingAddress = document.getElementById('shipping_address');
        const termsCheckbox = document.querySelector('input[type="checkbox"]');
        
        form.addEventListener('submit', function(e) {
            if (!termsCheckbox.checked) {
                e.preventDefault();
                alert('Please agree to the Terms and Conditions');
                termsCheckbox.focus();
                return false;
            }
            
            if (!shippingAddress.value.trim()) {
                e.preventDefault();
                alert('Please enter your shipping address');
                shippingAddress.focus();
                return false;
            }
        });
        
        // Add visual feedback for form fields
        const textareas = document.querySelectorAll('textarea');
        textareas.forEach(textarea => {
            textarea.addEventListener('focus', function() {
                this.parentElement.classList.add('ring-2', 'ring-blue-500');
            });
            
            textarea.addEventListener('blur', function() {
                this.parentElement.classList.remove('ring-2', 'ring-blue-500');
            });
        });
    });
</script>
@endsection