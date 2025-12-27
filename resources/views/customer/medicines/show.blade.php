@extends('layouts.app')

@section('title', $medicine->name . ' - Online Pharmacy')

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
                                <a href="{{ route('customer.medicines.index') }}" 
                                   class="text-blue-700 hover:text-blue-600 transition-colors duration-300">
                                    Medicines
                                </a>
                            </div>
                        </li>
                        <li class="slide-in-left" style="--slide-delay: 0.2s">
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right text-blue-400 mx-2 text-sm"></i>
                                <a href="{{ route('customer.medicines.category', $medicine->category->slug) }}" 
                                   class="text-blue-700 hover:text-blue-600 transition-colors duration-300">
                                    {{ $medicine->category->name }}
                                </a>
                            </div>
                        </li>
                        <li class="slide-in-left" style="--slide-delay: 0.3s">
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right text-blue-400 mx-2 text-sm"></i>
                                <span class="text-blue-600 font-medium">{{ $medicine->name }}</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>
        </section>

        <!-- Medicine Hero Section -->
        <section class="py-6">
            <div class="container mx-auto px-4">
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 slide-in-up">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 p-8">
                        <!-- Left Column - Image -->
                        <div class="slide-in-left" style="--slide-delay: 0.2s">
                            <!-- Main Image -->
                            <div class="relative overflow-hidden rounded-xl mb-6">
                                @if($medicine->image)
                                    <img src="{{ asset('storage/' . $medicine->image) }}" 
                                         alt="{{ $medicine->name }}" 
                                         class="w-full rounded-xl shadow-lg">
                                @else
                                    <div class="w-full h-96 bg-gradient-to-br from-blue-100 to-green-100 rounded-xl flex items-center justify-center">
                                        <div class="relative">
                                            <i class="fas fa-pills text-gray-300 text-8xl"></i>
                                        </div>
                                    </div>
                                @endif
                                
                                <!-- Floating Badges -->
                                <div class="absolute top-4 left-4 flex flex-col gap-2">
                                    @if($medicine->requires_prescription)
                                    <span class="px-4 py-2 bg-gradient-to-r from-red-400 to-pink-600 text-white text-sm font-bold rounded-full flex items-center gap-2 shadow-lg slide-in-left" style="--slide-delay: 0.3s">
                                        <i class="fas fa-prescription"></i>
                                        Prescription Required
                                    </span>
                                    @endif
                                    
                                    @if($medicine->expiry_date && $medicine->expiry_date->diffInDays(now()) < 30)
                                    <span class="px-4 py-2 bg-gradient-to-r from-orange-400 to-yellow-600 text-white text-sm font-bold rounded-full flex items-center gap-2 shadow-lg slide-in-left" style="--slide-delay: 0.4s">
                                        <i class="fas fa-clock"></i>
                                        Expiring Soon
                                    </span>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Category Badge -->
                            <a href="{{ route('customer.medicines.category', $medicine->category->slug) }}" 
                               class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-full hover:from-blue-600 hover:to-blue-700 transition-all duration-300 slide-in-left" style="--slide-delay: 0.5s">
                                <i class="fas fa-tag"></i>
                                <span>{{ $medicine->category->name }}</span>
                            </a>
                        </div>
                        
                        <!-- Right Column - Details -->
                        <div class="slide-in-right" style="--slide-delay: 0.2s">
                            <!-- Medicine Name and Generic -->
                            <div class="mb-6">
                                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">
                                    {{ $medicine->name }}
                                </h1>
                                
                                @if($medicine->generic_name)
                                    <p class="text-xl text-gray-600 mb-4">
                                        {{ $medicine->generic_name }}
                                    </p>
                                @endif
                                
                                @if($medicine->manufacturer)
                                    <div class="flex items-center text-gray-700 mb-4">
                                        <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                                            <i class="fas fa-industry text-blue-600"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-500">Manufactured by</p>
                                            <p class="font-medium">{{ $medicine->manufacturer }}</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Price and Stock Card -->
                            <div class="bg-gradient-to-br from-blue-50 to-green-50 rounded-2xl p-6 mb-8 border border-blue-100 slide-in-up" style="--slide-delay: 0.3s">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                    <div>
                                        <p class="text-sm text-gray-500 mb-2">Price</p>
                                        <div class="flex items-baseline gap-2">
                                            <span class="text-4xl font-bold text-green-600">{{ $medicine->formatted_price }}</span>
                                            @if($medicine->stock_quantity > 0 && $medicine->stock_quantity < 10)
                                                <span class="px-2 py-1 bg-gradient-to-r from-orange-100 to-red-100 text-orange-600 text-xs font-bold rounded-full">
                                                    Only {{ $medicine->stock_quantity }} left!
                                                </span>
                                            @endif
                                        </div>
                                        @if($medicine->expiry_date)
                                            <p class="text-sm text-gray-600 mt-3 flex items-center gap-2">
                                                <i class="fas fa-calendar-alt"></i>
                                                Expires: {{ $medicine->expiry_date->format('M d, Y') }}
                                            </p>
                                        @endif
                                    </div>
                                    
                                    <div class="text-right">
                                        <p class="text-sm text-gray-500 mb-2">Availability</p>
                                        @if($medicine->stock_quantity > 0)
                                            <div class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-green-100 to-emerald-100 text-green-800 rounded-full">
                                                <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                                <span class="font-bold">In Stock</span>
                                            </div>
                                            <p class="text-sm text-gray-600 mt-3">
                                                {{ $medicine->stock_quantity }} units available
                                            </p>
                                        @else
                                            <div class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-red-100 to-pink-100 text-red-800 rounded-full">
                                                <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                                                <span class="font-bold">Out of Stock</span>
                                            </div>
                                            <p class="text-sm text-gray-600 mt-3">
                                                Check back soon or contact us
                                            </p>
                                        @endif
                                    </div>
                                </div>
                                
                                <!-- Add to Cart Form -->
                                @if($medicine->stock_quantity > 0 && $medicine->is_active)
                                    <form action="{{ route('customer.cart.add', $medicine->id) }}" method="POST" class="space-y-6 slide-in-up" style="--slide-delay: 0.4s">
                                        @csrf
                                        
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-4">
                                                <label for="quantity" class="font-medium text-gray-700">Quantity:</label>
                                                <div class="flex items-center border border-gray-300 rounded-xl overflow-hidden bg-white">
                                                    <button type="button" onclick="decrementQuantity()" 
                                                            class="px-4 py-3 text-gray-600 hover:bg-gray-100 transition-colors duration-300">
                                                        <i class="fas fa-minus"></i>
                                                    </button>
                                                    <input type="number" id="quantity" name="quantity" value="1" min="1" 
                                                           max="{{ $medicine->stock_quantity }}"
                                                           class="w-16 text-center border-0 focus:ring-0 focus:outline-none text-lg font-semibold text-gray-700">
                                                    <button type="button" onclick="incrementQuantity()" 
                                                            class="px-4 py-3 text-gray-600 hover:bg-gray-100 transition-colors duration-300">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </div>
                                                <span class="text-sm text-gray-600">
                                                    Max: {{ $medicine->stock_quantity }}
                                                </span>
                                            </div>
                                        </div>
                                        
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <button type="submit"
                                                    class="w-full bg-gradient-to-r from-blue-500 to-blue-600 text-white py-4 rounded-xl font-bold hover:from-blue-600 hover:to-blue-700 transition-all duration-300 flex items-center justify-center gap-3">
                                                <i class="fas fa-cart-plus"></i>
                                                <span>Add to Cart</span>
                                            </button>
                                            
                                            <a href="{{ route('customer.cart.index') }}" 
                                               class="w-full border-2 border-green-500 text-green-600 py-4 rounded-xl font-bold hover:bg-green-500 hover:text-white transition-all duration-300 flex items-center justify-center gap-3">
                                                <i class="fas fa-shopping-cart"></i>
                                                <span>View Cart</span>
                                            </a>
                                        </div>
                                    </form>
                                @else
                                    <div class="bg-gradient-to-r from-red-50 to-pink-50 border border-red-200 rounded-2xl p-6 text-center slide-in-up" style="--slide-delay: 0.4s">
                                        <div class="w-16 h-16 rounded-full bg-gradient-to-r from-red-400 to-pink-600 flex items-center justify-center mx-auto mb-4">
                                            <i class="fas fa-exclamation-triangle text-white text-2xl"></i>
                                        </div>
                                        <p class="text-red-700 font-bold text-lg mb-2">
                                            This medicine is currently unavailable
                                        </p>
                                        <p class="text-red-600 mb-4">Please check back later or contact our support team</p>
                                        <a href="{{ route('contact') }}" 
                                           class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-red-500 to-pink-600 text-white rounded-xl hover:from-red-600 hover:to-pink-700 transition-colors duration-300">
                                            <i class="fas fa-headset"></i>
                                            Contact Support
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Description Section -->
                    @if($medicine->description)
                    <div class="px-8 pb-8 slide-in-up" style="--slide-delay: 0.5s">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-1 bg-gradient-to-r from-blue-500 to-green-500 rounded-full"></div>
                            <h3 class="text-2xl font-bold text-gray-900">Description</h3>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-6">
                            <p class="text-gray-700 leading-relaxed">{{ $medicine->description }}</p>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Medical Information Tabs -->
                    <div class="border-t border-gray-100">
                        <div class="px-8">
                            <nav class="flex flex-wrap gap-4 border-b border-gray-200" aria-label="Tabs">
                                @php
                                    $tabs = [
                                        ['id' => 'dosage', 'icon' => 'fas fa-capsules', 'color' => 'from-blue-400 to-blue-600', 'label' => 'Dosage & Usage'],
                                        ['id' => 'side_effects', 'icon' => 'fas fa-exclamation-triangle', 'color' => 'from-red-400 to-pink-600', 'label' => 'Side Effects'],
                                        ['id' => 'precautions', 'icon' => 'fas fa-shield-alt', 'color' => 'from-green-400 to-green-600', 'label' => 'Precautions'],
                                        ['id' => 'interactions', 'icon' => 'fas fa-exchange-alt', 'color' => 'from-orange-400 to-orange-600', 'label' => 'Interactions'],
                                    ];
                                @endphp
                                
                                @foreach($tabs as $tab)
                                <button type="button" onclick="showTab('{{ $tab['id'] }}')" 
                                        class="tab-button group py-4 px-6 border-b-2 font-medium text-sm text-gray-600 border-transparent hover:text-blue-600 hover:border-blue-300 transition-all duration-300 flex items-center gap-2 slide-in-left"
                                        style="--slide-delay: {{ $loop->index * 0.1 + 0.2 }}s"
                                        id="{{ $tab['id'] }}-tab">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-r {{ $tab['color'] }} flex items-center justify-center text-white group-hover:scale-110 transition-transform duration-300">
                                        <i class="{{ $tab['icon'] }} text-xs"></i>
                                    </div>
                                    <span>{{ $tab['label'] }}</span>
                                </button>
                                @endforeach
                            </nav>
                        </div>
                        
                        <!-- Tab Content -->
                        <div class="p-8">
                            @foreach($tabs as $tab)
                            <div id="{{ $tab['id'] }}-content" class="tab-content slide-in-up" 
                                 style="--slide-delay: {{ $loop->index * 0.1 + 0.3 }}s">
                                @if($medicine->{$tab['id']})
                                    <div class="bg-white rounded-xl p-6 border border-gray-100">
                                        <div class="prose max-w-none text-gray-700">
                                            {!! nl2br(e($medicine->{$tab['id']})) !!}
                                        </div>
                                    </div>
                                @else
                                    <div class="bg-gradient-to-r {{ $tab['color'] }} bg-opacity-10 rounded-xl p-8 text-center border border-gray-100">
                                        <div class="w-16 h-16 rounded-full bg-gradient-to-r {{ $tab['color'] }} flex items-center justify-center mx-auto mb-4">
                                            <i class="{{ $tab['icon'] }} text-white text-xl"></i>
                                        </div>
                                        <p class="text-gray-600 italic">No {{ $tab['label'] }} information available.</p>
                                        <p class="text-gray-500 text-sm mt-2">Please consult your doctor for detailed information.</p>
                                    </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Related Medicines -->
        @if($relatedMedicines->count() > 0)
        <section class="py-16">
            <div class="container mx-auto px-4">
                <div class="text-center max-w-3xl mx-auto mb-12 slide-in-up" style="--slide-delay: 0.2s">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-green-100 to-blue-100 rounded-full mb-4">
                        <i class="fas fa-pills text-green-500"></i>
                        <span class="text-sm font-semibold text-green-800">You May Also Like</span>
                    </div>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Related Medicines</h2>
                    <p class="text-gray-600 text-lg">Similar medicines from our collection</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
                    @foreach($relatedMedicines as $index => $related)
                    <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 hover:border-blue-200 transform hover:-translate-y-1 slide-in-up"
                         style="--slide-delay: {{ $index * 0.05 + 0.3 }}s">
                        <!-- Medicine Image -->
                        <a href="{{ route('customer.medicines.show', $related->slug) }}">
                            <div class="relative overflow-hidden h-48">
                                @if($related->image)
                                    <img src="{{ asset('storage/' . $related->image) }}" 
                                         alt="{{ $related->name }}" 
                                         class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-blue-100 to-green-100 flex items-center justify-center">
                                        <i class="fas fa-pills text-gray-300 text-4xl"></i>
                                    </div>
                                @endif
                                
                                <!-- Quick View Overlay -->
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                    <div class="bg-white text-blue-600 px-6 py-3 rounded-full font-semibold flex items-center gap-2">
                                        <i class="fas fa-eye"></i>
                                        View Details
                                    </div>
                                </div>
                            </div>
                        </a>
                        
                        <!-- Medicine Info -->
                        <div class="p-5">
                            <h3 class="font-bold text-lg mb-2 hover:text-blue-600 transition-colors duration-300">
                                <a href="{{ route('customer.medicines.show', $related->slug) }}" class="hover:underline">
                                    {{ $related->name }}
                                </a>
                            </h3>
                            
                            @if($related->generic_name)
                                <p class="text-gray-600 text-sm mb-3">{{ $related->generic_name }}</p>
                            @endif
                            
                            <div class="flex justify-between items-center">
                                <span class="text-xl font-bold text-green-600">{{ $related->formatted_price }}</span>
                                
                                @if($related->stock_quantity > 0)
                                    <a href="{{ route('customer.medicines.show', $related->slug) }}" 
                                       class="px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white text-sm rounded-lg hover:from-blue-600 hover:to-blue-700 transition-colors duration-300 flex items-center gap-2">
                                        <i class="fas fa-eye"></i>
                                        View
                                    </a>
                                @else
                                    <span class="text-sm text-red-600 font-medium">Out of Stock</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        <!-- Important Notice -->
        <section class="py-16">
            <div class="container mx-auto px-4">
                <div class="bg-gradient-to-r from-yellow-50 to-orange-50 rounded-2xl shadow-lg p-8 border border-yellow-200 slide-in-up" style="--slide-delay: 0.2s">
                    <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                        <div class="w-20 h-20 rounded-full bg-gradient-to-r from-orange-400 to-yellow-500 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-white text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-yellow-800 mb-3">Important Notice</h3>
                            <div class="space-y-3">
                                <p class="text-yellow-700">
                                    <i class="fas fa-hand-point-right mr-2"></i>
                                    This information is for educational purposes only. Always consult your doctor or pharmacist before taking any medication.
                                </p>
                                <p class="text-yellow-700">
                                    <i class="fas fa-hand-point-right mr-2"></i>
                                    Do not self-medicate. Use medicines only as directed by a healthcare professional.
                                </p>
                                <p class="text-yellow-700">
                                    <i class="fas fa-hand-point-right mr-2"></i>
                                    Keep all medicines out of reach of children. Store in a cool, dry place.
                                </p>
                                <div class="pt-4 border-t border-yellow-200 mt-4">
                                    <a href="{{ route('contact') }}" 
                                       class="inline-flex items-center gap-2 text-yellow-700 hover:text-yellow-800 font-medium">
                                        <i class="fas fa-headset"></i>
                                        Need medical advice? Contact our pharmacists
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

@push('scripts')
<script>
    // Tab functionality
    function showTab(tabName) {
        // Hide all tab content
        document.querySelectorAll('.tab-content').forEach(content => {
            content.style.display = 'none';
        });
        
        // Remove active class from all tabs
        document.querySelectorAll('.tab-button').forEach(button => {
            button.classList.remove('border-blue-600', 'text-blue-600');
            button.classList.add('border-transparent', 'text-gray-600');
        });
        
        // Show selected tab content
        const tabContent = document.getElementById(tabName + '-content');
        if (tabContent) {
            tabContent.style.display = 'block';
        }
        
        // Add active class to selected tab
        const tabButton = document.getElementById(tabName + '-tab');
        if (tabButton) {
            tabButton.classList.remove('border-transparent', 'text-gray-600');
            tabButton.classList.add('border-blue-600', 'text-blue-600');
        }
    }
    
    // Set default tab
    document.addEventListener('DOMContentLoaded', function() {
        showTab('dosage');
        
        // Initialize all tab contents to hidden except first
        document.querySelectorAll('.tab-content').forEach((content, index) => {
            if (index !== 0) {
                content.style.display = 'none';
            }
        });
    });
    
    // Quantity controls
    function incrementQuantity() {
        const input = document.getElementById('quantity');
        const max = parseInt(input.max);
        let value = parseInt(input.value);
        if (value < max) {
            input.value = value + 1;
        }
    }
    
    function decrementQuantity() {
        const input = document.getElementById('quantity');
        let value = parseInt(input.value);
        if (value > 1) {
            input.value = value - 1;
        }
    }
</script>
@endpush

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
    
    /* Tab Content Styles */
    .tab-content:not(:first-of-type) {
        display: none;
    }
</style>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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
@endsection