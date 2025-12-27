@extends('layouts.app')

@section('title', 'Medicines - Online Pharmacy')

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
        <!-- Page Header -->
        <section class="py-12 md:py-16">
            <div class="container mx-auto px-4">
                <div class="text-center max-w-4xl mx-auto slide-in-up">
                    <!-- Badge -->
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-blue-100 to-green-100 rounded-full mb-6">
                        <i class="fas fa-pills text-blue-600"></i>
                        <span class="text-sm font-semibold text-blue-800">Premium Collection</span>
                    </div>
                    
                    <!-- Main Heading -->
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-6">
                        Medicine <span class="bg-gradient-to-r from-blue-600 to-green-500 bg-clip-text text-transparent">Store</span>
                    </h1>
                    
                    <!-- Subtitle -->
                    <p class="text-xl md:text-2xl text-gray-600 mb-8 leading-relaxed">
                        Browse our wide selection of quality, genuine medicines with expert care
                    </p>
                    
                    <!-- Quick Stats -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 max-w-3xl mx-auto mt-12">
                        <div class="bg-white rounded-xl p-4 text-center shadow-sm border border-blue-100 slide-in-left" style="--slide-delay: 0.1s">
                            <div class="text-2xl font-bold text-blue-600">{{ $medicines->total() }}+</div>
                            <div class="text-sm text-gray-600">Medicines</div>
                        </div>
                        <div class="bg-white rounded-xl p-4 text-center shadow-sm border border-green-100 slide-in-left" style="--slide-delay: 0.2s">
                            <div class="text-2xl font-bold text-green-600">{{ $categories->count() }}+</div>
                            <div class="text-sm text-gray-600">Categories</div>
                        </div>
                        <div class="bg-white rounded-xl p-4 text-center shadow-sm border border-orange-100 slide-in-left" style="--slide-delay: 0.3s">
                            <div class="text-2xl font-bold text-orange-600">24/7</div>
                            <div class="text-sm text-gray-600">Support</div>
                        </div>
                        <div class="bg-white rounded-xl p-4 text-center shadow-sm border border-pink-100 slide-in-left" style="--slide-delay: 0.4s">
                            <div class="text-2xl font-bold text-pink-600">100%</div>
                            <div class="text-sm text-gray-600">Genuine</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Search and Filter Section -->
        <section class="pb-8">
            <div class="container mx-auto px-4">
                <div class="bg-white rounded-2xl shadow-lg p-6 md:p-8 border border-gray-100 slide-in-up" style="--slide-delay: 0.2s">
                    <div class="flex items-center gap-3 mb-8">
                        <div class="w-12 h-1 bg-gradient-to-r from-blue-500 to-green-500 rounded-full"></div>
                        <h2 class="text-2xl font-bold text-gray-900">Find Your Medicine</h2>
                    </div>
                    
                    <form action="{{ route('customer.medicines.index') }}" method="GET" class="space-y-6">
                        <div class="grid grid-cols-1 lg:grid-cols-4 gap-4">
                            <!-- Search Input -->
                            <div class="lg:col-span-2 slide-in-left" style="--slide-delay: 0.3s">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Search Medicines</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-search text-blue-400"></i>
                                    </div>
                                    <input type="text" 
                                           name="search" 
                                           value="{{ request('search') }}" 
                                           placeholder="Search by name, generic name, or manufacturer..."
                                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300">
                                </div>
                            </div>
                            
                            <!-- Category Filter -->
                            <div class="slide-in-left" style="--slide-delay: 0.4s">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-tags text-green-400"></i>
                                    </div>
                                    <select name="category" 
                                            class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300 appearance-none">
                                        <option value="">All Categories</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            
                            <!-- Sort Filter -->
                            <div class="slide-in-left" style="--slide-delay: 0.5s">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-sort text-orange-400"></i>
                                    </div>
                                    <select name="sort" 
                                            class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-300 appearance-none">
                                        <option value="">Default Sorting</option>
                                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name (A-Z)</option>
                                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                                        <option value="stock" {{ request('sort') == 'stock' ? 'selected' : '' }}>In Stock First</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row justify-between items-center gap-4 pt-4 border-t border-gray-100">
                            <div class="flex gap-3">
                                <button type="submit"
                                        class="px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-300 flex items-center gap-2 slide-in-left" style="--slide-delay: 0.6s">
                                    <i class="fas fa-filter"></i>
                                    <span>Apply Filters</span>
                                </button>
                                
                                <a href="{{ route('customer.medicines.index') }}" 
                                   class="px-6 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-all duration-300 flex items-center gap-2 slide-in-left" style="--slide-delay: 0.7s">
                                    <i class="fas fa-redo"></i>
                                    <span>Reset Filters</span>
                                </a>
                            </div>
                            
                            <div class="text-gray-600 font-medium slide-in-right" style="--slide-delay: 0.6s">
                                <i class="fas fa-capsules mr-2"></i>
                                <span>{{ $medicines->total() }} medicines found</span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <!-- Medicines Grid Section -->
        <section class="py-8">
            <div class="container mx-auto px-4">
                @if($medicines->count() > 0)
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
                                    <span class="px-3 py-1 {{ $colorClass }} text-white text-xs font-bold rounded-full">
                                        {{ $medicine->category->name }}
                                    </span>
                                    
                                    @if($medicine->requires_prescription)
                                        <span class="px-3 py-1 bg-gradient-to-r from-red-400 to-pink-600 text-white text-xs font-bold rounded-full flex items-center gap-1">
                                            <i class="fas fa-prescription"></i>
                                            Rx Required
                                        </span>
                                    @endif
                                </div>
                                
                                <!-- Stock Status -->
                                <div class="absolute top-3 right-3">
                                    @if($medicine->stock_quantity > 0)
                                        <span class="px-3 py-1 bg-gradient-to-r from-green-400 to-green-600 text-white text-xs font-bold rounded-full flex items-center gap-1">
                                            <i class="fas fa-check-circle"></i>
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
                                    <p class="text-gray-600 text-sm mb-2">{{ $medicine->generic_name }}</p>
                                @endif
                                
                                <!-- Manufacturer -->
                                @if($medicine->manufacturer)
                                    <div class="flex items-center gap-2 text-gray-500 text-xs mb-4">
                                        <i class="fas fa-industry"></i>
                                        <span>{{ $medicine->manufacturer }}</span>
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
                    <div class="mt-12 slide-in-up" style="--slide-delay: 0.4s">
                        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                            {{ $medicines->links() }}
                        </div>
                    </div>
                    @endif
                    
                @else
                    <!-- No Results -->
                    <div class="bg-white rounded-2xl shadow-lg p-12 md:p-16 text-center border border-gray-100 slide-in-up" style="--slide-delay: 0.2s">
                        <div class="max-w-md mx-auto">
                            <div class="w-24 h-24 bg-gradient-to-r from-blue-100 to-pink-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-search text-gray-400 text-3xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-700 mb-3">No Medicines Found</h3>
                            <p class="text-gray-600 mb-8">Try adjusting your search or filter to find what you're looking for.</p>
                            <a href="{{ route('customer.medicines.index') }}" 
                               class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-500 to-green-500 text-white px-8 py-3 rounded-xl font-semibold hover:from-blue-600 hover:to-green-600 transition-all duration-300">
                                <i class="fas fa-redo"></i>
                                Browse All Medicines
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <!-- Categories Section -->
        <section class="py-16 bg-gradient-to-b from-white to-blue-50/30">
            <div class="container mx-auto px-4">
                <div class="text-center max-w-3xl mx-auto mb-12 slide-in-up">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-blue-100 to-green-100 rounded-full mb-4">
                        <i class="fas fa-tags text-blue-500"></i>
                        <span class="text-sm font-semibold text-blue-800">Browse by Category</span>
                    </div>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Medicine Categories</h2>
                    <p class="text-gray-600 text-lg">Find medicines by specific health categories</p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    @php
                        $popularCategories = $categories->take(12);
                        $categoryColors = [
                            'bg-gradient-to-r from-blue-400 to-blue-600',
                            'bg-gradient-to-r from-green-400 to-green-600',
                            'bg-gradient-to-r from-orange-400 to-orange-600', 
                            'bg-gradient-to-r from-pink-400 to-pink-600',
                            'bg-gradient-to-r from-purple-400 to-purple-600',
                            'bg-gradient-to-r from-cyan-400 to-cyan-600'
                        ];
                    @endphp
                    
                    @foreach($popularCategories as $index => $category)
                    <a href="{{ route('customer.medicines.category', $category->slug) }}" 
                       class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 p-4 text-center border border-gray-100 hover:border-blue-200 transform hover:-translate-y-1 slide-in-up"
                       style="--slide-delay: {{ $index * 0.05 }}s">
                        <div class="relative inline-block mb-3">
                            <div class="absolute inset-0 {{ $categoryColors[$index % count($categoryColors)] }} rounded-full blur opacity-30"></div>
                            <div class="relative w-12 h-12 {{ $categoryColors[$index % count($categoryColors)] }} rounded-full flex items-center justify-center text-white">
                                <i class="fas fa-pills"></i>
                            </div>
                        </div>
                        <h3 class="font-medium text-gray-900 mb-1 hover:text-blue-600 transition-colors duration-300">{{ $category->name }}</h3>
                        <p class="text-xs text-gray-500">{{ $category->medicines_count }} medicines</p>
                    </a>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- CTA Banner -->
        <section class="py-16">
            <div class="container mx-auto px-4">
                <div class="bg-gradient-to-r from-blue-500 via-green-500 to-pink-500 rounded-2xl shadow-lg p-8 md:p-12 text-white text-center relative overflow-hidden slide-in-up">
                    <div class="relative z-10 max-w-3xl mx-auto">
                        <div class="flex items-center justify-center gap-4 mb-6 slide-in-left" style="--slide-delay: 0.3s">
                            <div class="w-16 h-16 rounded-full bg-white/20 flex items-center justify-center">
                                <i class="fas fa-shield-alt text-2xl"></i>
                            </div>
                            <div>
                                <h2 class="text-3xl font-bold">100% Genuine Medicines Guaranteed</h2>
                            </div>
                        </div>
                        
                        <p class="text-xl mb-8 text-blue-100 slide-in-up" style="--slide-delay: 0.4s">All medicines are sourced from licensed manufacturers with quality assurance</p>
                        
                        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                            <a href="{{ route('about') }}" 
                               class="bg-white text-blue-600 px-8 py-3 rounded-xl font-semibold hover:shadow-xl transition-all duration-300 flex items-center justify-center gap-2 slide-in-left" style="--slide-delay: 0.5s">
                                <i class="fas fa-info-circle"></i>
                                <span>Learn About Our Standards</span>
                            </a>
                            <a href="{{ route('contact') }}" 
                               class="bg-transparent border-2 border-white text-white px-8 py-3 rounded-xl font-semibold hover:bg-white hover:text-blue-600 transition-all duration-300 flex items-center justify-center gap-2 slide-in-right" style="--slide-delay: 0.5s">
                                <i class="fas fa-headset"></i>
                                <span>Need Help? Contact Us</span>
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