@extends('layouts.app')

@section('title', 'Shopping Cart - Online Pharmacy')

@section('content')
<!-- Animated Background -->
<div class="relative min-h-screen overflow-hidden">
    <!-- Gradient Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-green-50 to-pink-50"></div>
    
    <!-- Floating Elements -->
    <div class="absolute top-20 left-10 w-64 h-64 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
    <div class="absolute bottom-20 right-10 w-64 h-64 bg-green-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
    <div class="absolute top-1/2 left-1/3 w-48 h-48 bg-orange-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
    <div class="absolute top-1/3 right-1/4 w-32 h-32 bg-pink-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
    
    <div class="relative z-10">
        <div class="py-12">
            <div class="container mx-auto px-4">
                <!-- Page Header -->
                <div class="mb-8 text-center slide-in-up">
                    <!-- Badge -->
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-blue-100 to-green-100 rounded-full mb-4">
                        <i class="fas fa-shopping-cart text-blue-600"></i>
                        <span class="text-sm font-semibold text-blue-800">Your Selection</span>
                    </div>
                    
                    <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-3">
                        Shopping <span class="bg-gradient-to-r from-blue-600 to-green-500 bg-clip-text text-transparent">Cart</span>
                    </h1>
                    <p class="text-xl text-gray-600">Review your selected medicines</p>
                </div>
                
                @if(session('success'))
                    <div class="bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-xl p-4 mb-8 slide-in-up">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-green-400 to-green-600 flex items-center justify-center">
                                <i class="fas fa-check text-white"></i>
                            </div>
                            <div>
                                <p class="font-medium text-green-800">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="bg-gradient-to-r from-red-50 to-pink-50 border border-red-200 rounded-xl p-4 mb-8 slide-in-up">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-red-400 to-pink-600 flex items-center justify-center">
                                <i class="fas fa-exclamation-triangle text-white"></i>
                            </div>
                            <div>
                                <p class="font-medium text-red-800">{{ session('error') }}</p>
                            </div>
                        </div>
                    </div>
                @endif
                
                @if(count($cartItems) > 0)
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <!-- Cart Items -->
                        <div class="lg:col-span-2">
                            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 slide-in-left" style="--slide-delay: 0.1s">
                                <!-- Cart Header -->
                                <div class="bg-gradient-to-r from-blue-50 to-blue-100 px-8 py-6 border-b border-blue-100">
                                    <div class="flex justify-between items-center">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-1 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full"></div>
                                            <h2 class="text-2xl font-bold text-gray-800">Your Medicines ({{ count($cartItems) }})</h2>
                                        </div>
                                        <form action="{{ route('customer.cart.clear') }}" method="POST">
                                            @csrf
                                            <button type="submit" 
                                                    onclick="return confirm('Are you sure you want to clear your cart?')"
                                                    class="text-pink-600 hover:text-pink-800 transition-colors duration-300 flex items-center gap-2">
                                                <i class="fas fa-trash-alt"></i>
                                                <span>Clear Cart</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                
                                <!-- Cart Items List -->
                                <div class="divide-y divide-gray-100">
                                    @foreach($cartItems as $medicineId => $item)
                                    @php
                                        $medicine = $item['medicine'];
                                        $colors = [
                                            'bg-gradient-to-r from-blue-400 to-blue-600',
                                            'bg-gradient-to-r from-green-400 to-green-600',
                                            'bg-gradient-to-r from-orange-400 to-orange-600',
                                            'bg-gradient-to-r from-pink-400 to-pink-600',
                                            'bg-gradient-to-r from-purple-400 to-purple-600',
                                            'bg-gradient-to-r from-cyan-400 to-cyan-600'
                                        ];
                                        $colorClass = $colors[$loop->index % count($colors)];
                                    @endphp
                                    <div class="p-6 slide-in-up" style="--slide-delay: {{ $loop->index * 0.1 + 0.2 }}s">
                                        <div class="flex flex-col md:flex-row gap-6">
                                            <!-- Product Image -->
                                            <div class="md:w-1/4">
                                                @if($medicine->image)
                                                    <div class="relative overflow-hidden rounded-xl">
                                                        <img src="{{ asset('storage/' . $medicine->image) }}" 
                                                             alt="{{ $medicine->name }}"
                                                             class="w-full h-48 object-cover hover:scale-105 transition-transform duration-500">
                                                    </div>
                                                @else
                                                    <div class="w-full h-48 {{ $colorClass }} rounded-xl flex items-center justify-center">
                                                        <i class="fas fa-pills text-white text-4xl opacity-80"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            
                                            <!-- Product Details -->
                                            <div class="md:w-2/4">
                                                <h3 class="font-bold text-lg mb-2 hover:text-blue-600 transition-colors duration-300">
                                                    <a href="{{ route('customer.medicines.show', $medicine->slug) }}" 
                                                       class="hover:underline">
                                                        {{ $medicine->name }}
                                                    </a>
                                                </h3>
                                                
                                                @if($medicine->generic_name)
                                                    <p class="text-gray-600 text-sm mb-2">{{ $medicine->generic_name }}</p>
                                                @endif
                                                
                                                <div class="text-sm text-gray-500 mb-4 flex items-center gap-2">
                                                    <i class="fas fa-industry"></i>
                                                    <span>{{ $medicine->manufacturer ?? 'N/A' }}</span>
                                                </div>
                                                
                                                <!-- Stock Status -->
                                                @if($medicine->stock_quantity < $item['quantity'])
                                                    <div class="bg-gradient-to-r from-red-50 to-pink-50 border border-red-200 rounded-xl p-4 mb-4">
                                                        <div class="flex items-center gap-3">
                                                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-red-400 to-pink-600 flex items-center justify-center">
                                                                <i class="fas fa-exclamation-triangle text-white"></i>
                                                            </div>
                                                            <p class="text-red-700 text-sm">
                                                                Only {{ $medicine->stock_quantity }} units available. Please adjust quantity.
                                                            </p>
                                                        </div>
                                                    </div>
                                                @elseif($medicine->stock_quantity <= $medicine->minimum_stock)
                                                    <div class="bg-gradient-to-r from-orange-50 to-yellow-50 border border-orange-200 rounded-xl p-4 mb-4">
                                                        <div class="flex items-center gap-3">
                                                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-orange-400 to-yellow-600 flex items-center justify-center">
                                                                <i class="fas fa-exclamation-triangle text-white"></i>
                                                            </div>
                                                            <p class="text-orange-700 text-sm">
                                                                Low stock available. Order soon!
                                                            </p>
                                                        </div>
                                                    </div>
                                                @endif
                                                
                                                <!-- Prescription Notice -->
                                                @if($medicine->requires_prescription)
                                                    <div class="bg-gradient-to-r from-blue-50 to-cyan-50 border border-blue-200 rounded-xl p-4 mb-4">
                                                        <div class="flex items-center gap-3">
                                                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-400 to-cyan-600 flex items-center justify-center">
                                                                <i class="fas fa-prescription text-white"></i>
                                                            </div>
                                                            <p class="text-blue-700 text-sm">
                                                                This medicine requires a prescription.
                                                            </p>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                            
                                            <!-- Price and Actions -->
                                            <div class="md:w-1/4">
                                                <div class="text-right">
                                                    <p class="text-2xl font-bold text-green-600 mb-4">{{ $item['formatted_subtotal'] }}</p>
                                                    <p class="text-gray-500 text-sm mb-2">
                                                        {{ $medicine->formatted_price }} × {{ $item['quantity'] }}
                                                    </p>
                                                </div>
                                                
                                                <!-- Quantity Controls -->
                                                <div class="flex items-center justify-between mt-6">
                                                    <form action="{{ route('customer.cart.update', $medicineId) }}" method="POST" class="flex items-center">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="flex items-center border border-gray-300 rounded-xl overflow-hidden">
                                                            <button type="button" onclick="decrementQuantity({{ $medicineId }})" 
                                                                    class="px-4 py-2 text-gray-600 hover:bg-gray-100 transition-colors duration-300">
                                                                <i class="fas fa-minus"></i>
                                                            </button>
                                                            <input type="number" id="quantity-{{ $medicineId }}" name="quantity" 
                                                                   value="{{ $item['quantity'] }}" min="1" 
                                                                   max="{{ $medicine->stock_quantity }}"
                                                                   class="w-16 text-center border-0 focus:ring-0 focus:outline-none quantity-input text-gray-700 font-medium"
                                                                   data-id="{{ $medicineId }}">
                                                            <button type="button" onclick="incrementQuantity({{ $medicineId }})" 
                                                                    class="px-4 py-2 text-gray-600 hover:bg-gray-100 transition-colors duration-300">
                                                                <i class="fas fa-plus"></i>
                                                            </button>
                                                        </div>
                                                    </form>
                                                    
                                                    <!-- Remove Button -->
                                                    <form action="{{ route('customer.cart.remove', $medicineId) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                class="text-pink-600 hover:text-pink-800 p-2 hover:scale-110 transition-transform duration-300">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                
                                <!-- Cart Footer -->
                                <div class="bg-gradient-to-r from-gray-50 to-blue-50 px-8 py-6 border-t border-gray-100">
                                    <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                                        <a href="{{ route('customer.medicines.index') }}" 
                                           class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 transition-colors duration-300">
                                            <i class="fas fa-arrow-left"></i>
                                            <span>Continue Shopping</span>
                                        </a>
                                        
                                        <form action="{{ route('customer.cart.clear') }}" method="POST">
                                            @csrf
                                            <button type="submit" 
                                                    onclick="return confirm('Are you sure you want to clear your cart?')"
                                                    class="inline-flex items-center gap-2 text-pink-600 hover:text-pink-800 transition-colors duration-300">
                                                <i class="fas fa-trash-alt"></i>
                                                <span>Clear Entire Cart</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Order Summary -->
                        <div class="lg:col-span-1">
                            <div class="space-y-6">
                                <!-- Summary Card -->
                                <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100 slide-in-right" style="--slide-delay: 0.1s">
                                    <div class="flex items-center gap-3 mb-6">
                                        <div class="w-8 h-1 bg-gradient-to-r from-green-500 to-blue-500 rounded-full"></div>
                                        <h2 class="text-2xl font-bold text-gray-800">Order Summary</h2>
                                    </div>
                                    
                                    <!-- Summary Details -->
                                    <div class="space-y-4 mb-6">
                                        <div class="flex justify-between items-center">
                                            <span class="text-gray-600">Subtotal</span>
                                            <span class="text-xl font-bold text-gray-800">{{ 'TZS ' . number_format($total, 2) }}</span>
                                        </div>
                                        
                                        <div class="flex justify-between items-center">
                                            <span class="text-gray-600">Delivery</span>
                                            <span class="font-bold text-green-600">FREE</span>
                                        </div>
                                        
                                        <div class="border-t border-gray-200 pt-4 mt-4">
                                            <div class="flex justify-between items-center">
                                                <span class="text-lg font-bold text-gray-800">Total Amount</span>
                                                <span class="text-3xl font-bold text-green-600">{{ 'TZS ' . number_format($total, 2) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Checkout Button -->
                                    <a href="{{ route('customer.orders.create') }}" 
                                       class="block w-full bg-gradient-to-r from-blue-600 to-green-500 text-white text-center py-4 rounded-xl hover:from-blue-700 hover:to-green-600 transition-all duration-300 font-bold text-lg mb-4">
                                        <i class="fas fa-shopping-bag mr-3"></i> Proceed to Checkout
                                    </a>
                                    
                                    <!-- Payment Info -->
                                    <div class="bg-gradient-to-r from-blue-50 to-green-50 rounded-xl p-4 text-center border border-blue-100">
                                        <div class="flex items-center justify-center gap-2 mb-2">
                                            <i class="fas fa-info-circle text-blue-600"></i>
                                            <p class="text-sm text-gray-700 font-medium">No payment required</p>
                                        </div>
                                        <p class="text-xs text-gray-600">
                                            Book now and pay when we confirm your order
                                        </p>
                                    </div>
                                    
                                    <!-- Security Info -->
                                    <div class="mt-8 pt-6 border-t border-gray-100">
                                        <div class="grid grid-cols-3 gap-4 text-center">
                                            <div>
                                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-100 to-blue-200 flex items-center justify-center mx-auto mb-2">
                                                    <i class="fas fa-shield-alt text-blue-600"></i>
                                                </div>
                                                <p class="text-xs text-gray-600 font-medium">Secure Booking</p>
                                            </div>
                                            <div>
                                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-green-100 to-green-200 flex items-center justify-center mx-auto mb-2">
                                                    <i class="fas fa-truck text-green-600"></i>
                                                </div>
                                                <p class="text-xs text-gray-600 font-medium">Fast Delivery</p>
                                            </div>
                                            <div>
                                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-orange-100 to-orange-200 flex items-center justify-center mx-auto mb-2">
                                                    <i class="fas fa-headset text-orange-600"></i>
                                                </div>
                                                <p class="text-xs text-gray-600 font-medium">24/7 Support</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Need Help Card -->
                                <div class="bg-gradient-to-r from-pink-50 to-orange-50 rounded-2xl p-6 border border-pink-100 slide-in-right" style="--slide-delay: 0.2s">
                                    <h3 class="font-bold text-gray-800 text-lg mb-3">Need Help?</h3>
                                    <p class="text-gray-600 text-sm mb-4">Our pharmacists are available to answer your questions.</p>
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-pink-500 to-orange-500 flex items-center justify-center">
                                            <i class="fas fa-phone text-white"></i>
                                        </div>
                                        <div>
                                            <p class="font-bold text-lg text-gray-800">+255 123 456 789</p>
                                            <p class="text-xs text-gray-500">Available 24/7</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- Empty Cart -->
                    <div class="bg-white rounded-2xl shadow-lg p-12 text-center border border-gray-100 slide-in-up">
                        <div class="max-w-md mx-auto">
                            <div class="w-24 h-24 rounded-full bg-gradient-to-r from-blue-100 to-green-100 flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-shopping-cart text-gray-400 text-4xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-800 mb-3">Your cart is empty</h3>
                            <p class="text-gray-600 mb-8">Looks like you haven't added any medicines to your cart yet.</p>
                            <a href="{{ route('customer.medicines.index') }}" 
                               class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-green-500 text-white px-8 py-3 rounded-xl font-semibold hover:from-blue-700 hover:to-green-600 transition-all duration-300">
                                <i class="fas fa-pills"></i>
                                <span>Browse Medicines</span>
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Custom CSS for sliding animations -->
<style>
    /* Keyframes for sliding animations */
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
</style>

@push('scripts')
<script>
    // Quantity controls
    function incrementQuantity(medicineId) {
        const input = document.getElementById('quantity-' + medicineId);
        const max = parseInt(input.max);
        let value = parseInt(input.value);
        if (value < max) {
            input.value = value + 1;
            updateQuantity(medicineId, value + 1);
        }
    }
    
    function decrementQuantity(medicineId) {
        const input = document.getElementById('quantity-' + medicineId);
        let value = parseInt(input.value);
        if (value > 1) {
            input.value = value - 1;
            updateQuantity(medicineId, value - 1);
        }
    }
    
    function updateQuantity(medicineId, quantity) {
        const form = document.querySelector(`form[action*="${medicineId}"]`);
        const input = form.querySelector('input[name="quantity"]');
        input.value = quantity;
        form.submit();
    }
    
    // Auto-update on input change
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', function() {
            const medicineId = this.dataset.id;
            const quantity = this.value;
            updateQuantity(medicineId, quantity);
        });
    });
</script>

<!-- JavaScript for scroll-triggered animations -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Create intersection observer for scroll animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const element = entry.target;
                    const delay = getComputedStyle(element).getPropertyValue('--slide-delay') || '0s';
                    
                    // Apply animation with delay
                    setTimeout(() => {
                        element.style.opacity = '1';
                        element.style.transform = 'translateY(0)';
                        element.style.transform = 'translateX(0)';
                    }, parseFloat(delay) * 1000);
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
@endpush

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection