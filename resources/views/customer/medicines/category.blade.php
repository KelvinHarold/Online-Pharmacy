@extends('layouts.app')

@section('title', $category->name . ' - Online Pharmacy')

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
        <!-- Category Hero Header -->
        <section class="py-12 md:py-16">
            <div class="container mx-auto px-4">
                <div class="bg-gradient-to-r from-blue-600 via-blue-500 to-cyan-500 rounded-2xl shadow-lg overflow-hidden slide-in-down">
                    <div class="relative p-8 md:p-12 text-white">
                        <div class="relative z-10">
                            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-8">
                                <div class="flex-1">
                                    <!-- Breadcrumb -->
                                    <nav class="flex mb-4 slide-in-left">
                                        <ol class="inline-flex items-center space-x-2">
                                            <li class="inline-flex items-center">
                                                <a href="{{ route('home') }}" 
                                                   class="text-blue-100 hover:text-white transition-colors duration-300 flex items-center gap-2">
                                                    <i class="fas fa-home"></i>
                                                    Home
                                                </a>
                                            </li>
                                            <li class="slide-in-left" style="--slide-delay: 0.1s">
                                                <div class="flex items-center">
                                                    <i class="fas fa-chevron-right text-blue-200 mx-2 text-sm"></i>
                                                    <a href="{{ route('customer.medicines.index') }}" 
                                                       class="text-blue-100 hover:text-white transition-colors duration-300">
                                                        Medicines
                                                    </a>
                                                </div>
                                            </li>
                                            <li class="slide-in-left" style="--slide-delay: 0.2s">
                                                <div class="flex items-center">
                                                    <i class="fas fa-chevron-right text-blue-200 mx-2 text-sm"></i>
                                                    <span class="text-white font-semibold">{{ $category->name }}</span>
                                                </div>
                                            </li>
                                        </ol>
                                    </nav>
                                    
                                    <!-- Category Info -->
                                    <div class="slide-in-up">
                                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-4">
                                            {{ $category->name }}
                                        </h1>
                                        @if($category->description)
                                        <p class="text-xl text-blue-100 mb-6 max-w-3xl">
                                            {{ $category->description }}
                                        </p>
                                        @endif
                                    </div>
                                    
                                    <!-- Quick Stats -->
                                    <div class="flex flex-wrap gap-4 mt-8">
                                        <div class="bg-white/20 rounded-xl p-4 text-center slide-in-up" style="--slide-delay: 0.2s">
                                            <div class="text-2xl font-bold">{{ $medicines->total() }}</div>
                                            <div class="text-blue-100 text-sm">Medicines</div>
                                        </div>
                                        <div class="bg-white/20 rounded-xl p-4 text-center slide-in-up" style="--slide-delay: 0.4s">
                                            <div class="text-2xl font-bold">24/7</div>
                                            <div class="text-blue-100 text-sm">Support</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Category Icon -->
                                <div class="slide-in-right" style="--slide-delay: 0.5s">
                                    <div class="w-24 h-24 md:w-32 md:h-32 bg-white rounded-2xl flex items-center justify-center text-blue-600">
                                        <i class="fas fa-pills text-4xl md:text-5xl"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Medicines Grid Section -->
        <section class="py-12">
            <div class="container mx-auto px-4">
                @if($medicines->count() > 0)
                    <!-- Filter and Sort Bar -->
                    <div class="bg-white rounded-2xl shadow-lg p-6 mb-8 border border-gray-100 slide-in-up">
                        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                            <div class="text-gray-700 font-medium">
                                <i class="fas fa-filter mr-2 text-blue-500"></i>
                                Showing {{ $medicines->firstItem() }} - {{ $medicines->lastItem() }} of {{ $medicines->total() }} medicines
                            </div>
                            
                            <div class="flex items-center gap-4">
                                <label class="text-gray-700">Sort by:</label>
                                <select onchange="window.location.href = this.value"
                                        class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300">
                                    <option value="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}" 
                                            {{ request('sort') == 'newest' ? 'selected' : '' }}>
                                        Newest First
                                    </option>
                                    <option value="{{ request()->fullUrlWithQuery(['sort' => 'name']) }}" 
                                            {{ request('sort') == 'name' ? 'selected' : '' }}>
                                        Name (A-Z)
                                    </option>
                                    <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_low']) }}" 
                                            {{ request('sort') == 'price_low' ? 'selected' : '' }}>
                                        Price: Low to High
                                    </option>
                                    <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_high']) }}" 
                                            {{ request('sort') == 'price_high' ? 'selected' : '' }}>
                                        Price: High to Low
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Medicines Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 lg:gap-8">
                        @foreach($medicines as $index => $medicine)
                        @php
                            $colors = [
                                'bg-gradient-to-r from-blue-400 to-blue-600',
                                'bg-gradient-to-r from-green-400 to-green-600',
                                'bg-gradient-to-r from-orange-400 to-orange-600',
                                'bg-gradient-to-r from-pink-400 to-pink-600',
                                'bg-gradient-to-r from-purple-400 to-purple-600',
                                'bg-gradient-to-r from-cyan-400 to-cyan-600'
                            ];
                            $colorClass = $colors[$index % count($colors)];
                        @endphp
                        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 hover:border-blue-200 transform hover:-translate-y-1 slide-in-up"
                             style="--slide-delay: {{ $index * 0.05 }}s">
                            
                            <!-- Medicine Image -->
                            <div class="relative overflow-hidden h-56">
                                <a href="{{ route('customer.medicines.show', $medicine->slug) }}">
                                    @if($medicine->image)
                                        <img src="{{ asset('storage/' . $medicine->image) }}" 
                                             alt="{{ $medicine->name }}" 
                                             class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                                    @else
                                        <div class="w-full h-full {{ $colorClass }} flex items-center justify-center">
                                            <i class="fas fa-pills text-white text-5xl opacity-80"></i>
                                        </div>
                                    @endif
                                    
                                    <!-- Badges -->
                                    <div class="absolute top-3 left-3 flex flex-col gap-2">
                                        @if($medicine->requires_prescription)
                                            <span class="px-3 py-1 bg-gradient-to-r from-red-400 to-pink-600 text-white text-xs font-bold rounded-full flex items-center gap-1">
                                                <i class="fas fa-prescription"></i>
                                                Rx Required
                                            </span>
                                        @endif
                                        
                                        @if($medicine->expiry_date && $medicine->expiry_date->diffInDays(now()) < 30)
                                            <span class="px-3 py-1 bg-gradient-to-r from-orange-400 to-yellow-600 text-white text-xs font-bold rounded-full flex items-center gap-1">
                                                <i class="fas fa-clock"></i>
                                                Expiring Soon
                                            </span>
                                        @endif
                                    </div>
                                    
                                    <!-- Stock Status -->
                                    <div class="absolute top-3 right-3">
                                        @if($medicine->stock_quantity > 0)
                                            <span class="px-3 py-1 bg-gradient-to-r from-green-400 to-green-600 text-white text-xs font-bold rounded-full flex items-center gap-1">
                                                <div class="w-2 h-2 bg-white rounded-full mr-1"></div>
                                                In Stock
                                            </span>
                                        @else
                                            <span class="px-3 py-1 bg-gradient-to-r from-red-400 to-pink-600 text-white text-xs font-bold rounded-full flex items-center gap-1">
                                                <i class="fas fa-times-circle"></i>
                                                Out of Stock
                                            </span>
                                        @endif
                                    </div>
                                    
                                    <!-- Quick View Overlay -->
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                        <a href="{{ route('customer.medicines.show', $medicine->slug) }}" 
                                           class="bg-white text-blue-600 px-6 py-3 rounded-full font-semibold flex items-center gap-2 hover:scale-105 transition-transform duration-300">
                                            <i class="fas fa-eye"></i>
                                            Quick View
                                        </a>
                                    </div>
                                </a>
                            </div>
                            
                            <!-- Medicine Info -->
                            <div class="p-5">
                                <!-- Name -->
                                <h3 class="font-bold text-lg mb-2 hover:text-blue-600 transition-colors duration-300">
                                    <a href="{{ route('customer.medicines.show', $medicine->slug) }}" class="hover:underline">
                                        {{ $medicine->name }}
                                    </a>
                                </h3>
                                
                                <!-- Generic Name -->
                                @if($medicine->generic_name)
                                    <p class="text-gray-600 text-sm mb-3">{{ $medicine->generic_name }}</p>
                                @endif
                                
                                <!-- Manufacturer -->
                                @if($medicine->manufacturer)
                                    <div class="flex items-center gap-2 text-gray-500 text-xs mb-4">
                                        <i class="fas fa-industry"></i>
                                        <span class="truncate">{{ $medicine->manufacturer }}</span>
                                    </div>
                                @endif
                                
                                <!-- Price and Quantity -->
                                <div class="flex justify-between items-center mb-5">
                                    <div>
                                        <span class="text-2xl font-bold text-green-600">{{ $medicine->formatted_price }}</span>
                                        @if($medicine->stock_quantity > 0 && $medicine->stock_quantity < 10)
                                            <span class="ml-2 text-xs text-orange-600 font-medium">
                                                Only {{ $medicine->stock_quantity }} left
                                            </span>
                                        @endif
                                    </div>
                                    
                                    @if($medicine->stock_quantity > 0)
                                        <div class="text-sm text-gray-500">
                                            <i class="fas fa-box"></i>
                                            {{ $medicine->stock_quantity }} available
                                        </div>
                                    @endif
                                </div>
                                
                                <!-- Action Buttons -->
                                <div class="flex gap-2">
                                    <a href="{{ route('customer.medicines.show', $medicine->slug) }}" 
                                       class="flex-1 bg-gradient-to-r from-blue-500 to-blue-600 text-white text-center py-3 rounded-lg font-semibold hover:from-blue-600 hover:to-blue-700 transition-all duration-300 flex items-center justify-center gap-2">
                                        <i class="fas fa-info-circle"></i>
                                        Details
                                    </a>
                                    
                                    @if($medicine->stock_quantity > 0)
                                    <form action="{{ route('customer.cart.add', $medicine->id) }}" method="POST" class="flex-1">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" 
                                                class="w-full bg-gradient-to-r from-green-500 to-green-600 text-white py-3 rounded-lg font-semibold hover:from-green-600 hover:to-green-700 transition-all duration-300 flex items-center justify-center gap-2">
                                            <i class="fas fa-cart-plus"></i>
                                            Add
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <!-- Pagination -->
                    @if($medicines->hasPages())
                    <div class="mt-12 slide-in-up" style="--slide-delay: 0.6s">
                        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                            {{ $medicines->onEachSide(1)->links() }}
                        </div>
                    </div>
                    @endif
                    
                @else
                    <!-- No Medicines -->
                    <div class="bg-white rounded-2xl shadow-lg p-12 md:p-16 text-center border border-gray-100 slide-in-up">
                        <div class="max-w-md mx-auto">
                            <div class="w-32 h-32 bg-gradient-to-r from-blue-100 to-green-100 rounded-full flex items-center justify-center mx-auto mb-8">
                                <i class="fas fa-pills text-gray-400 text-5xl"></i>
                            </div>
                            <h3 class="text-3xl font-bold text-gray-700 mb-4">No Medicines Found</h3>
                            <p class="text-gray-600 mb-8">There are currently no medicines available in this category. Check back soon or browse other categories.</p>
                            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                                <a href="{{ route('customer.medicines.index') }}" 
                                   class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white px-8 py-3 rounded-xl font-semibold hover:from-blue-600 hover:to-blue-700 transition-all duration-300">
                                    <i class="fas fa-arrow-left"></i>
                                    Browse All Medicines
                                </a>
                                <a href="{{ route('home') }}" 
                                   class="inline-flex items-center gap-2 border-2 border-blue-600 text-blue-600 px-8 py-3 rounded-xl font-semibold hover:bg-blue-50 transition-all duration-300">
                                    <i class="fas fa-home"></i>
                                    Back to Home
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <!-- Category Features -->
        <section class="py-16 bg-gradient-to-b from-white to-blue-50/30">
            <div class="container mx-auto px-4">
                <div class="text-center max-w-3xl mx-auto mb-12 slide-in-up">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-blue-100 to-green-100 rounded-full mb-4">
                        <i class="fas fa-star text-yellow-500"></i>
                        <span class="text-sm font-semibold text-blue-800">Why Choose {{ $category->name }}</span>
                    </div>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Benefits & Features</h2>
                    <p class="text-gray-600 text-lg">Quality medicines in this category with expert care</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 slide-in-up" style="--slide-delay: 0.3s">
                        <div class="w-14 h-14 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center text-white text-xl mb-6">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Quality Assured</h3>
                        <p class="text-gray-600">All medicines are sourced from licensed manufacturers with proper certifications and quality control.</p>
                    </div>
                    
                    <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 slide-in-up" style="--slide-delay: 0.4s">
                        <div class="w-14 h-14 bg-gradient-to-r from-green-500 to-green-600 rounded-xl flex items-center justify-center text-white text-xl mb-6">
                            <i class="fas fa-shipping-fast"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Fast Delivery</h3>
                        <p class="text-gray-600">Get your medicines delivered quickly with our reliable and efficient delivery network.</p>
                    </div>
                    
                    <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 slide-in-up" style="--slide-delay: 0.5s">
                        <div class="w-14 h-14 bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl flex items-center justify-center text-white text-xl mb-6">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Expert Support</h3>
                        <p class="text-gray-600">Get guidance from certified pharmacists and healthcare professionals 24/7.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Related Categories -->
        <section class="py-16">
            <div class="container mx-auto px-4">
                <div class="text-center max-w-3xl mx-auto mb-12 slide-in-up">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-green-100 to-blue-100 rounded-full mb-4">
                        <i class="fas fa-tags text-green-500"></i>
                        <span class="text-sm font-semibold text-green-800">Browse Other Categories</span>
                    </div>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Explore More Categories</h2>
                    <p class="text-gray-600 text-lg">Find medicines for all your healthcare needs</p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    @php
                        $otherCategories = \App\Models\Category::where('id', '!=', $category->id)
                            ->active()
                            ->withCount('medicines')
                            ->take(12)
                            ->get();
                        $categoryColors = [
                            'bg-gradient-to-r from-blue-400 to-blue-600',
                            'bg-gradient-to-r from-green-400 to-green-600',
                            'bg-gradient-to-r from-orange-400 to-orange-600', 
                            'bg-gradient-to-r from-pink-400 to-pink-600',
                            'bg-gradient-to-r from-purple-400 to-purple-600',
                            'bg-gradient-to-r from-cyan-400 to-cyan-600'
                        ];
                    @endphp
                    
                    @foreach($otherCategories as $index => $otherCategory)
                    <a href="{{ route('customer.medicines.category', $otherCategory->slug) }}" 
                       class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 p-4 text-center border border-gray-100 hover:border-blue-200 transform hover:-translate-y-1 slide-in-up"
                       style="--slide-delay: {{ $index * 0.05 }}s">
                        <div class="mb-3">
                            <div class="w-12 h-12 {{ $categoryColors[$index % count($categoryColors)] }} rounded-full flex items-center justify-center text-white mx-auto">
                                <i class="fas fa-pills"></i>
                            </div>
                        </div>
                        <h3 class="font-medium text-gray-900 mb-1 hover:text-blue-600 transition-colors duration-300 text-sm truncate">
                            {{ $otherCategory->name }}
                        </h3>
                        <p class="text-xs text-gray-500">{{ $otherCategory->medicines_count }} medicines</p>
                    </a>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- CTA Banner -->
        <section class="py-16">
            <div class="container mx-auto px-4">
                <div class="bg-gradient-to-r from-blue-500 via-green-500 to-pink-500 rounded-2xl shadow-lg p-8 md:p-12 text-white text-center slide-in-up">
                    <div class="max-w-3xl mx-auto">
                        <div class="flex items-center justify-center gap-4 mb-6">
                            <div class="w-16 h-16 rounded-full bg-white/20 flex items-center justify-center">
                                <i class="fas fa-pills text-2xl"></i>
                            </div>
                            <div>
                                <h2 class="text-3xl font-bold">Need Help Choosing?</h2>
                            </div>
                        </div>
                        
                        <p class="text-xl mb-8 text-blue-100">Our pharmacists are available 24/7 to help you select the right medicine</p>
                        
                        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                            <a href="{{ route('contact') }}" 
                               class="bg-white text-blue-600 px-8 py-3 rounded-xl font-semibold hover:shadow-xl transition-all duration-300 flex items-center justify-center gap-2 slide-in-left" style="--slide-delay: 0.3s">
                                <i class="fas fa-headset"></i>
                                <span>Chat with Pharmacist</span>
                            </a>
                            <a href="tel:+255123456789" 
                               class="bg-transparent border-2 border-white text-white px-8 py-3 rounded-xl font-semibold hover:bg-white hover:text-blue-600 transition-all duration-300 flex items-center justify-center gap-2 slide-in-right" style="--slide-delay: 0.3s">
                                <i class="fas fa-phone"></i>
                                <span>Call: +255 123 456 789</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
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
    
    /* Pagination styling */
    .pagination {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
    }
    
    .pagination .page-item.active .page-link {
        background: linear-gradient(to right, #3b82f6, #10b981);
        color: white;
        border-color: transparent;
    }
    
    .pagination .page-link {
        padding: 0.5rem 1rem;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        color: #4b5563;
        transition: all 0.3s;
    }
    
    .pagination .page-link:hover {
        background-color: #f3f4f6;
        border-color: #d1d5db;
        transform: translateY(-2px);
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