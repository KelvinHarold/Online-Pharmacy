@extends('layouts.app')

@section('title', 'Home - Online Pharmacy')

@section('content')
<!-- Animated Background Overlay -->
<div class="relative min-h-screen overflow-hidden">
    <!-- Animated gradient background -->
    <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-white to-green-50 animate-gradient-x"></div>
    
    <!-- Floating shapes animation - Hidden on mobile for performance -->
    <div class="hidden sm:block absolute top-10 left-10 w-32 h-32 md:w-72 md:h-72 bg-blue-300 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-blob"></div>
    <div class="hidden sm:block absolute top-20 right-10 w-32 h-32 md:w-72 md:h-72 bg-green-300 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-blob animation-delay-2000"></div>
    <div class="hidden sm:block absolute -bottom-8 left-20 w-32 h-32 md:w-72 md:h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-blob animation-delay-4000"></div>

    <!-- Main Content Container -->
    <div class="relative z-10">
        <!-- Hero Section with Sliding Animation -->
        <section class="relative overflow-hidden bg-gradient-to-r from-blue-600 via-blue-500 to-blue-600 text-white py-8 md:py-12 lg:py-20 px-4 sm:px-6">
            <!-- Animated background pattern -->
            <div class="absolute inset-0 opacity-5 sm:opacity-10">
                <div class="absolute inset-0 animate-pulse-slow" style="background-image: url('https://www.transparenttextures.com/patterns/always-grey.png'); background-size: cover;"></div>
            </div>
            
            <!-- Floating particles - Hidden on mobile -->
            <div class="absolute inset-0 hidden md:block">
                <div class="absolute w-2 h-2 sm:w-3 sm:h-3 md:w-4 md:h-4 bg-white rounded-full opacity-20 animate-float" style="top:10%; left:5%; animation-delay: 0s;"></div>
                <div class="absolute w-1.5 h-1.5 sm:w-2 sm:h-2 md:w-3 md:h-3 bg-white rounded-full opacity-20 animate-float" style="top:30%; left:85%; animation-delay: 1s;"></div>
                <div class="absolute w-1.5 h-1.5 sm:w-2 sm:h-2 md:w-2 md:h-2 bg-white rounded-full opacity-20 animate-float" style="top:60%; left:20%; animation-delay: 2s;"></div>
            </div>
            
            <div class="container mx-auto relative z-10 max-w-7xl">
                <div class="flex flex-col lg:flex-row items-center">
                    <div class="lg:w-1/2 mb-6 md:mb-8 lg:mb-0 text-center lg:text-left px-2 sm:px-4">
                        <div class="inline-block px-2 py-0.5 sm:px-3 sm:py-1 md:px-4 md:py-1 bg-white/20 backdrop-blur-sm rounded-full mb-3 sm:mb-4 md:mb-6 animate-slide-in-left animation-delay-200">
                            <span class="text-xs sm:text-sm font-semibold">🏥 Trusted Pharmacy Since 2010</span>
                        </div>
                        <h1 class="text-2xl xs:text-3xl sm:text-4xl md:text-5xl lg:text-5xl xl:text-6xl font-bold mb-3 sm:mb-4 md:mb-6 leading-tight animate-slide-in-left animation-delay-400">
                            <span class="block">Your Health,</span>
                            <span class="text-green-300">Our Priority</span>
                        </h1>
                        <p class="text-sm sm:text-base md:text-lg lg:text-xl mb-4 sm:mb-6 md:mb-8 text-blue-100 animate-slide-in-left animation-delay-600 px-1 sm:px-2 lg:px-0 leading-relaxed">
                            Premium medicines delivered to your doorstep. Safe, reliable, and convenient healthcare solutions.
                        </p>
                        <div class="flex flex-col xs:flex-row gap-2 sm:gap-3 md:gap-4 animate-slide-in-left animation-delay-800">
                            <a href="{{ route('customer.medicines.index') }}" 
                               class="group bg-white text-blue-600 px-4 py-2.5 sm:px-5 sm:py-3 md:px-6 md:py-4 rounded-lg sm:rounded-xl font-semibold hover:shadow-xl sm:hover:shadow-2xl transition-all duration-300 hover:-translate-y-0.5 sm:hover:-translate-y-1 transform flex items-center justify-center text-xs sm:text-sm md:text-base w-full xs:w-auto">
                                <span>Shop Medicines</span>
                                <i class="fas fa-arrow-right ml-1.5 sm:ml-2 md:ml-3 group-hover:translate-x-1 sm:group-hover:translate-x-2 transition-transform duration-300 text-xs sm:text-sm"></i>
                            </a>
                            @guest
                            <a href="{{ route('register') }}" 
                               class="group bg-transparent border border-white sm:border-2 text-white px-4 py-2.5 sm:px-5 sm:py-3 md:px-6 md:py-4 rounded-lg sm:rounded-xl font-semibold hover:bg-white hover:text-blue-600 transition-all duration-300 hover:-translate-y-0.5 sm:hover:-translate-y-1 transform flex items-center justify-center text-xs sm:text-sm md:text-base w-full xs:w-auto">
                                <span>Create Account</span>
                                <i class="fas fa-user-plus ml-1.5 sm:ml-2 md:ml-3 group-hover:rotate-12 transition-transform duration-300 text-xs sm:text-sm"></i>
                            </a>
                            @endguest
                        </div>
                    </div>
                    <div class="lg:w-1/2 mt-6 md:mt-8 lg:mt-0 animate-slide-in-right animation-delay-800 px-2 sm:px-4">
                        <div class="relative">
                            <div class="absolute -inset-1 sm:-inset-2 md:-inset-4 bg-gradient-to-r from-green-400 to-blue-500 rounded-xl sm:rounded-2xl md:rounded-3xl blur opacity-30 sm:opacity-40 animate-pulse-slow"></div>
                            <img src="https://cdn.pixabay.com/photo/2017/08/30/07/56/medicine-2696382_1280.png" 
                                 alt="Medicine" 
                                 class="relative w-full h-auto max-w-xs sm:max-w-sm md:max-w-lg mx-auto transform hover:scale-105 transition-transform duration-500"
                                 loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
        </section>

       <!-- Categories Section with Sliding Cards and Background -->
<section class="py-8 sm:py-12 md:py-16 lg:py-20 overflow-hidden relative px-4 sm:px-6">
    <!-- Background with overlay -->
    <div class="absolute inset-0 bg-gradient-to-br from-emerald-50/80 to-teal-50/60 z-0"></div>
    
    <!-- Background Pattern/Image -->
    <div class="absolute inset-0 z-0 opacity-5 sm:opacity-10">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%2300a854" fill-opacity="0.2"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
    </div>
    
    <div class="container mx-auto relative z-10 max-w-7xl">
        <div class="text-center mb-6 sm:mb-8 md:mb-10 lg:mb-12 animate-slide-in-up px-2">
            <div class="inline-flex items-center gap-1.5 sm:gap-2 px-2.5 py-1 sm:px-3 sm:py-1 md:px-4 md:py-2 bg-gradient-to-r from-emerald-100 to-teal-100 rounded-full mb-2.5 sm:mb-3 md:mb-4 shadow-sm">
                <i class="fas fa-tags text-emerald-600 text-xs sm:text-sm"></i>
                <span class="text-xs sm:text-sm font-semibold text-emerald-800">Browse Categories</span>
            </div>
            <h2 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold mb-2 sm:mb-3 md:mb-4 animate-slide-in-up animation-delay-200 text-gray-800 px-1">
                Shop By Category
            </h2>
            <p class="text-gray-600 text-xs sm:text-sm md:text-base max-w-xl sm:max-w-2xl mx-auto animate-slide-in-up animation-delay-400 px-2 leading-relaxed">
                Explore our wide range of medical categories for all your healthcare needs
            </p>
        </div>
        
        <div class="grid grid-cols-2 xs:grid-cols-3 sm:grid-cols-3 md:grid-cols-4 gap-3 sm:gap-4 md:gap-6 px-1 sm:px-2">
            @foreach($categories as $index => $category)
            <a href="{{ route('customer.medicines.category', $category->slug) }}" 
               class="group bg-white/90 backdrop-blur-sm rounded-lg sm:rounded-xl md:rounded-2xl shadow-sm hover:shadow-xl sm:hover:shadow-2xl transition-all duration-500 p-2.5 sm:p-3 md:p-4 lg:p-6 text-center border border-white/80 hover:border-emerald-200 transform hover:-translate-y-0.5 sm:hover:-translate-y-1 md:hover:-translate-y-2 animate-slide-in-up relative overflow-hidden"
               style="animation-delay: {{ $index * 100 }}ms">
                
                <!-- Card background pattern -->
                <div class="absolute inset-0 bg-gradient-to-br from-emerald-50/20 to-teal-50/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-0"></div>
                
                <!-- Card decoration - Hidden on small screens -->
                <div class="absolute top-0 right-0 w-6 h-6 sm:w-8 sm:h-8 md:w-12 md:h-12 bg-gradient-to-br from-emerald-100 to-teal-100 rounded-full -translate-y-3 translate-x-3 sm:-translate-y-4 sm:translate-x-4 md:-translate-y-6 md:translate-x-6 opacity-0 group-hover:opacity-20 sm:group-hover:opacity-30 transition-all duration-500 hidden sm:block"></div>
                <div class="absolute bottom-0 left-0 w-5 h-5 sm:w-6 sm:h-6 md:w-10 md:h-10 bg-gradient-to-br from-emerald-100 to-teal-100 rounded-full translate-y-2 -translate-x-2 sm:translate-y-3 sm:-translate-x-3 md:translate-y-4 md:-translate-x-4 opacity-0 group-hover:opacity-20 sm:group-hover:opacity-30 transition-all duration-500 hidden sm:block"></div>
                
                <div class="relative z-10">
                    <div class="relative inline-block mb-2 sm:mb-3 md:mb-4">
                        <div class="absolute inset-0 bg-gradient-to-r from-emerald-400 to-teal-400 rounded-full blur group-hover:blur-lg transition-all duration-300"></div>
                        <div class="relative w-10 h-10 sm:w-12 sm:h-12 md:w-16 md:h-16 lg:w-20 lg:h-20 bg-gradient-to-br from-emerald-500 to-teal-500 rounded-full flex items-center justify-center text-white text-base sm:text-lg md:text-xl lg:text-3xl transform group-hover:rotate-12 transition-transform duration-300 shadow-md sm:shadow-lg">
                            <i class="fas {{ $category->icon ?? 'fa-pills' }}"></i>
                        </div>
                    </div>
                    <h3 class="font-bold text-xs sm:text-sm md:text-base lg:text-lg mb-0.5 sm:mb-1 md:mb-2 group-hover:text-emerald-600 transition-colors duration-300 text-gray-800 truncate px-0.5">
                        {{ $category->name }}
                    </h3>
                    <div class="inline-flex items-center gap-0.5 sm:gap-1 md:gap-2 text-xs">
                        <span class="font-semibold text-emerald-500 bg-emerald-50 px-1 py-0.5 sm:px-1.5 sm:py-0.5 md:px-2 md:py-1 rounded-full text-xs sm:text-sm">
                            {{ $category->medicines_count }}
                        </span>
                        <span class="text-gray-600 truncate text-xs sm:text-sm">Medicines</span>
                    </div>
                </div>
                
                <!-- Hover indicator -->
                <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-emerald-400 to-teal-400 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></div>
            </a>
            @endforeach
        </div>
        
        <!-- View All Button -->
        <div class="text-center mt-6 sm:mt-8 md:mt-10 lg:mt-12 animate-slide-in-up animation-delay-600 px-2">
            <a href="{{ route('customer.medicines.index') }}" 
               class="inline-flex items-center gap-1.5 sm:gap-2 px-4 py-2 sm:px-5 sm:py-2.5 md:px-6 md:py-3 bg-gradient-to-r from-emerald-500 to-teal-500 text-white rounded-full font-semibold hover:shadow-lg hover:shadow-emerald-200 transition-all duration-300 transform hover:-translate-y-0.5 sm:hover:-translate-y-1 text-xs sm:text-sm md:text-base">
                <span>View All Medicines</span>
                <i class="fas fa-arrow-right text-xs sm:text-sm group-hover:translate-x-1 transition-transform duration-300"></i>
            </a>
        </div>
    </div>
</section>

        <!-- Featured Medicines Section with Carousel-like Animation -->
        <section class="py-8 sm:py-12 md:py-16 lg:py-20 bg-gradient-to-b from-white to-blue-50/50 overflow-hidden px-4 sm:px-6">
            <div class="container mx-auto max-w-7xl">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 sm:mb-8 md:mb-10 lg:mb-12 px-2">
                    <div class="animate-slide-in-left mb-4 sm:mb-0">
                        <div class="inline-flex items-center gap-1.5 sm:gap-2 px-2.5 py-1 sm:px-3 sm:py-1 md:px-4 md:py-2 bg-gradient-to-r from-green-100 to-blue-100 rounded-full mb-2 sm:mb-3 md:mb-4">
                            <i class="fas fa-star text-yellow-500 text-xs sm:text-sm md:text-base"></i>
                            <span class="text-xs sm:text-sm font-semibold text-green-800">Featured Products</span>
                        </div>
                        <h2 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold animate-slide-in-left animation-delay-200">Featured Medicines</h2>
                    </div>
                    <a href="{{ route('customer.medicines.index') }}" 
                       class="group inline-flex items-center gap-1.5 sm:gap-2 text-blue-600 hover:text-blue-800 font-semibold px-3 py-1.5 sm:px-4 sm:py-2 md:px-6 md:py-3 rounded-full hover:bg-blue-50 transition-all duration-300 animate-slide-in-right animation-delay-400 text-xs sm:text-sm md:text-base">
                        <span>View All</span>
                        <i class="fas fa-arrow-right text-xs sm:text-sm group-hover:translate-x-1 sm:group-hover:translate-x-2 transition-transform duration-300"></i>
                    </a>
                </div>
                
                <div class="grid grid-cols-1 xs:grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4 md:gap-6 px-2">
                    @foreach($featuredMedicines->take(4) as $index => $medicine)
                    <div class="group bg-white rounded-lg sm:rounded-xl md:rounded-2xl shadow-sm hover:shadow-xl sm:hover:shadow-2xl transition-all duration-500 overflow-hidden border border-gray-100 hover:border-blue-200 transform hover:-translate-y-0.5 sm:hover:-translate-y-1 md:hover:-translate-y-2 animate-slide-in-up"
                         style="animation-delay: {{ $index * 100 }}ms">
                        <!-- Medicine Image with Overlay -->
                        <div class="relative overflow-hidden h-32 xs:h-36 sm:h-40 md:h-48 lg:h-56">
                            @if($medicine->image)
                            <img src="{{ asset('storage/' . $medicine->image) }}" 
                                 alt="{{ $medicine->name }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                 loading="lazy">
                            @else
                            <div class="w-full h-full bg-gradient-to-br from-blue-100 to-green-100 flex items-center justify-center">
                                <i class="fas fa-pills text-gray-400 text-2xl sm:text-3xl md:text-4xl lg:text-5xl"></i>
                            </div>
                            @endif
                            
                            <!-- Stock Badge -->
                            <div class="absolute top-2 left-2 sm:top-3 sm:left-3 md:top-4 md:left-4">
                                @if($medicine->stock_quantity > 0)
                                <span class="px-1.5 py-0.5 sm:px-2 sm:py-1 md:px-3 md:py-1 bg-green-500 text-white text-xs font-bold rounded-full flex items-center gap-0.5 sm:gap-1">
                                    <i class="fas fa-check-circle text-xs"></i>
                                    <span class="hidden xs:inline">In Stock</span>
                                </span>
                                @else
                                <span class="px-1.5 py-0.5 sm:px-2 sm:py-1 md:px-3 md:py-1 bg-red-500 text-white text-xs font-bold rounded-full flex items-center gap-0.5 sm:gap-1">
                                    <i class="fas fa-times-circle text-xs"></i>
                                    <span class="hidden xs:inline">Out of Stock</span>
                                </span>
                                @endif
                            </div>
                            
                            <!-- Category Badge -->
                            <div class="absolute top-2 right-2 sm:top-3 sm:right-3 md:top-4 md:right-4">
                                <span class="px-1.5 py-0.5 sm:px-2 sm:py-1 md:px-3 md:py-1 bg-blue-600 text-white text-xs font-bold rounded-full truncate max-w-[60px] xs:max-w-[80px] sm:max-w-[100px]">
                                    {{ $medicine->category->name }}
                                </span>
                            </div>
                            
                            <!-- Quick View Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                <a href="{{ route('customer.medicines.show', $medicine->slug) }}" 
                                   class="transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300 bg-white text-blue-600 px-3 py-1.5 sm:px-4 sm:py-2 md:px-6 md:py-3 rounded-full font-semibold flex items-center gap-1 sm:gap-2 hover:scale-105 text-xs sm:text-sm md:text-base">
                                    <i class="fas fa-eye text-xs sm:text-sm"></i>
                                    <span>Quick View</span>
                                </a>
                            </div>
                        </div>
                        
                        <!-- Medicine Details -->
                        <div class="p-2.5 sm:p-3 md:p-4 lg:p-5">
                            <h3 class="font-bold text-xs sm:text-sm md:text-base lg:text-lg mb-0.5 sm:mb-1 md:mb-2 group-hover:text-blue-600 transition-colors duration-300 truncate">{{ $medicine->name }}</h3>
                            <p class="text-gray-600 text-xs mb-1.5 sm:mb-2 md:mb-3 truncate hidden xs:block">{{ $medicine->generic_name }}</p>
                            
                            <div class="flex flex-col xs:flex-row xs:justify-between xs:items-center mb-2 sm:mb-3 md:mb-4 gap-1 xs:gap-0">
                                <span class="text-base sm:text-lg md:text-xl lg:text-2xl font-bold text-blue-600">{{ $medicine->formatted_price }}</span>
                                @if($medicine->stock_quantity > 0)
                                <span class="text-xs text-gray-500 flex items-center gap-0.5">
                                    <i class="fas fa-box text-xs"></i>
                                    <span>{{ $medicine->stock_quantity }} left</span>
                                </span>
                                @endif
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="flex flex-col xs:flex-row gap-1.5 sm:gap-2">
                                <a href="{{ route('customer.medicines.show', $medicine->slug) }}" 
                                   class="bg-gradient-to-r from-blue-500 to-blue-600 text-white text-center py-1.5 sm:py-2 md:py-2.5 lg:py-3 rounded-lg font-semibold hover:from-blue-600 hover:to-blue-700 transition-all duration-300 transform hover:-translate-y-0.5 flex items-center justify-center gap-0.5 sm:gap-1 md:gap-2 text-xs sm:text-sm md:text-base w-full xs:w-auto">
                                    <i class="fas fa-info-circle text-xs sm:text-sm"></i>
                                    <span>Details</span>
                                </a>
                                
                                @if($medicine->stock_quantity > 0)
                                <form action="{{ route('customer.cart.add', $medicine->id) }}" method="POST" class="w-full xs:w-auto">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" 
                                            class="w-full bg-gradient-to-r from-green-500 to-green-600 text-white py-1.5 sm:py-2 md:py-2.5 lg:py-3 rounded-lg font-semibold hover:from-green-600 hover:to-green-700 transition-all duration-300 transform hover:-translate-y-0.5 flex items-center justify-center gap-0.5 sm:gap-1 md:gap-2 text-xs sm:text-sm md:text-base">
                                        <i class="fas fa-cart-plus text-xs sm:text-sm"></i>
                                        <span>Add to Cart</span>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <!-- View More Button for Mobile -->
                <div class="text-center mt-6 sm:hidden">
                    <a href="{{ route('customer.medicines.index') }}" 
                       class="inline-block bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-3 rounded-lg font-semibold text-sm">
                        View All Medicines
                    </a>
                </div>
            </div>
        </section>

        <!-- Features Section with Sequential Slide Animations -->
        <section class="py-8 sm:py-12 md:py-16 lg:py-20 overflow-hidden px-4 sm:px-6">
            <div class="container mx-auto max-w-7xl">
                <div class="text-center mb-6 sm:mb-8 md:mb-10 lg:mb-12 px-2">
                    <div class="inline-flex items-center gap-1.5 sm:gap-2 px-2.5 py-1 sm:px-3 sm:py-1 md:px-4 md:py-2 bg-gradient-to-r from-purple-100 to-pink-100 rounded-full mb-2.5 sm:mb-3 md:mb-4 animate-slide-in-down">
                        <i class="fas fa-award text-purple-600 text-xs sm:text-sm md:text-base"></i>
                        <span class="text-xs sm:text-sm font-semibold text-purple-800">Why Choose Us</span>
                    </div>
                    <h2 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold mb-2 sm:mb-3 md:mb-4 animate-slide-in-down animation-delay-200">Our Premium Services</h2>
                    <p class="text-gray-600 text-xs sm:text-sm md:text-base max-w-xl sm:max-w-2xl mx-auto animate-slide-in-down animation-delay-400 px-2 leading-relaxed">
                        Experience healthcare like never before with our exceptional services
                    </p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 md:gap-8 px-2">
                    @php
                        $features = [
                            [
                                'icon' => 'fas fa-shield-alt',
                                'color' => 'from-blue-400 to-blue-600',
                                'bg' => 'bg-blue-100',
                                'title' => 'Authentic Medicines',
                                'description' => '100% genuine medicines from licensed manufacturers with proper certifications.',
                                'points' => ['Quality Assurance', 'Verified Suppliers', 'Batch Tracking'],
                                'delay' => 0
                            ],
                            [
                                'icon' => 'fas fa-truck-fast',
                                'color' => 'from-green-400 to-green-600',
                                'bg' => 'bg-green-100',
                                'title' => 'Fast Delivery',
                                'description' => 'Same-day delivery within city limits and express shipping nationwide.',
                                'points' => ['Same Day Delivery', 'Real-time Tracking', 'Safe Packaging'],
                                'delay' => 200
                            ],
                            [
                                'icon' => 'fas fa-headset',
                                'color' => 'from-purple-400 to-purple-600',
                                'bg' => 'bg-purple-100',
                                'title' => '24/7 Support',
                                'description' => 'Round-the-clock customer support with certified pharmacists available.',
                                'points' => ['Pharmacist Support', 'Emergency Services', 'Consultation'],
                                'delay' => 400
                            ]
                        ];
                    @endphp
                    
                    @foreach($features as $feature)
                    <div class="group bg-white rounded-lg sm:rounded-xl md:rounded-2xl shadow-sm hover:shadow-xl sm:hover:shadow-2xl transition-all duration-500 p-4 sm:p-5 md:p-6 lg:p-8 border border-gray-100 hover:border-blue-200 transform hover:-translate-y-0.5 sm:hover:-translate-y-1 md:hover:-translate-y-2 animate-slide-in-up"
                         style="animation-delay: {{ $feature['delay'] }}ms">
                        <div class="relative inline-block mb-3 sm:mb-4 md:mb-5 lg:mb-6">
                            <div class="absolute inset-0 bg-gradient-to-r {{ $feature['color'] }} rounded-lg sm:rounded-xl md:rounded-2xl blur opacity-30 group-hover:opacity-50 transition-opacity duration-300"></div>
                            <div class="relative w-10 h-10 sm:w-12 sm:h-12 md:w-14 md:h-14 lg:w-16 lg:h-16 bg-gradient-to-r {{ $feature['color'] }} rounded-lg flex items-center justify-center text-white text-lg sm:text-xl md:text-2xl transform group-hover:rotate-12 transition-transform duration-300">
                                <i class="{{ $feature['icon'] }}"></i>
                            </div>
                        </div>
                        
                        <h3 class="text-sm sm:text-base md:text-lg lg:text-xl font-bold mb-2 sm:mb-3 md:mb-4 group-hover:text-blue-600 transition-colors duration-300">{{ $feature['title'] }}</h3>
                        <p class="text-gray-600 text-xs sm:text-sm md:text-base mb-3 sm:mb-4 md:mb-5 lg:mb-6 leading-relaxed">{{ $feature['description'] }}</p>
                        
                        <ul class="space-y-1.5 sm:space-y-2 md:space-y-3">
                            @foreach($feature['points'] as $point)
                            <li class="flex items-center gap-1.5 sm:gap-2 md:gap-3 animate-slide-in-right" style="animation-delay: {{ $loop->index * 50 + $feature['delay'] }}ms">
                                <div class="w-1.5 h-1.5 md:w-2 md:h-2 bg-gradient-to-r {{ $feature['color'] }} rounded-full flex-shrink-0"></div>
                                <span class="text-xs sm:text-sm text-gray-700">{{ $point }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
    
        <!-- CTA Section with Slide-in Animation -->
        <section class="py-8 sm:py-12 md:py-16 lg:py-20 overflow-hidden px-4 sm:px-6">
            <div class="container mx-auto max-w-7xl">
                <div class="bg-gradient-to-r from-blue-500 to-green-500 rounded-xl sm:rounded-2xl md:rounded-3xl p-4 sm:p-5 md:p-6 lg:p-8 xl:p-12 text-white text-center relative overflow-hidden">
                    <!-- Background pattern -->
                    <div class="absolute inset-0 opacity-5 sm:opacity-10">
                        <div class="absolute inset-0" style="background-image: url('https://www.transparenttextures.com/patterns/diagonal-stripes.png'); background-size: cover;"></div>
                    </div>
                    
                    <div class="relative z-10 px-2">
                        <h2 class="text-lg sm:text-xl md:text-2xl lg:text-3xl font-bold mb-2 sm:mb-3 md:mb-4 animate-slide-in-up">Ready to Experience Premium Healthcare?</h2>
                        <p class="text-sm sm:text-base md:text-lg lg:text-xl mb-4 sm:mb-6 md:mb-8 text-blue-100 animate-slide-in-up animation-delay-200 leading-relaxed">
                            Join thousands of satisfied customers who trust us with their health
                        </p>
                        <div class="flex flex-col xs:flex-row gap-2 sm:gap-3 md:gap-4 justify-center animate-slide-in-up animation-delay-400">
                            <a href="{{ route('customer.medicines.index') }}" 
                               class="bg-white text-blue-600 px-4 py-2.5 sm:px-5 sm:py-3 md:px-6 md:py-4 rounded-lg sm:rounded-xl font-semibold hover:shadow-xl sm:hover:shadow-2xl transition-all duration-300 hover:-translate-y-0.5 sm:hover:-translate-y-1 transform flex items-center justify-center gap-1.5 sm:gap-2 text-xs sm:text-sm md:text-base w-full xs:w-auto">
                                <i class="fas fa-shopping-cart text-xs sm:text-sm"></i>
                                <span>Start Shopping Now</span>
                            </a>
                            @guest
                            <a href="{{ route('register') }}" 
                               class="bg-transparent border border-white sm:border-2 text-white px-4 py-2.5 sm:px-5 sm:py-3 md:px-6 md:py-4 rounded-lg sm:rounded-xl font-semibold hover:bg-white hover:text-blue-600 transition-all duration-300 hover:-translate-y-0.5 sm:hover:-translate-y-1 transform flex items-center justify-center gap-1.5 sm:gap-2 text-xs sm:text-sm md:text-base w-full xs:w-auto">
                                <i class="fas fa-user-plus text-xs sm:text-sm"></i>
                                <span>Create Free Account</span>
                            </a>
                            @endguest
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- Custom CSS for sliding animations -->
<style>
    /* Animation keyframes */
    @keyframes gradient-x {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }
    
    @keyframes blob {
        0% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(20px, -30px) scale(1.1); }
        66% { transform: translate(-10px, 15px) scale(0.9); }
        100% { transform: translate(0px, 0px) scale(1); }
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    
    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes slideInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes pulse-slow {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.8; }
    }
    
    /* Animation classes */
    .animate-gradient-x {
        background-size: 200% 200%;
        animation: gradient-x 15s ease infinite;
    }
    
    .animate-blob {
        animation: blob 7s infinite;
    }
    
    .animate-float {
        animation: float 6s ease-in-out infinite;
    }
    
    .animate-slide-in-left {
        animation: slideInLeft 0.8s ease-out forwards;
    }
    
    .animate-slide-in-right {
        animation: slideInRight 0.8s ease-out forwards;
    }
    
    .animate-slide-in-up {
        animation: slideInUp 0.8s ease-out forwards;
    }
    
    .animate-slide-in-down {
        animation: slideInDown 0.8s ease-out forwards;
    }
    
    .animate-pulse-slow {
        animation: pulse-slow 2s ease-in-out infinite;
    }
    
    /* Animation delays */
    .animation-delay-200 {
        animation-delay: 200ms;
    }
    
    .animation-delay-400 {
        animation-delay: 400ms;
    }
    
    .animation-delay-600 {
        animation-delay: 600ms;
    }
    
    .animation-delay-800 {
        animation-delay: 800ms;
    }
    
    .animation-delay-2000 {
        animation-delay: 2000ms;
    }
    
    .animation-delay-4000 {
        animation-delay: 4000ms;
    }
    
    /* Initial state for animations */
    .animate-slide-in-left,
    .animate-slide-in-right,
    .animate-slide-in-up,
    .animate-slide-in-down {
        opacity: 0;
    }
    
    /* Responsive breakpoints */
    @media (max-width: 475px) {
        .xs\:grid-cols-3 {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        }
        
        .xs\:inline {
            display: inline !important;
        }
        
        .xs\:w-auto {
            width: auto !important;
        }
        
        .xs\:flex-row {
            flex-direction: row !important;
        }
        
        .xs\:justify-between {
            justify-content: space-between !important;
        }
        
        .xs\:items-center {
            align-items: center !important;
        }
        
        .xs\:gap-0 {
            gap: 0 !important;
        }
        
        .xs\:block {
            display: block !important;
        }
    }
    
    @media (max-width: 640px) {
        .xs\:grid-cols-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        }
    }
    
    /* Extra small devices */
    @media (max-width: 360px) {
        .container {
            padding-left: 0.5rem !important;
            padding-right: 0.5rem !important;
        }
        
        section {
            padding-left: 0.5rem !important;
            padding-right: 0.5rem !important;
        }
        
        .text-2xl {
            font-size: 1.5rem !important;
            line-height: 2rem !important;
        }
        
        .grid-cols-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        }
    }
    
    /* Prevent animation on mobile for performance */
    @media (prefers-reduced-motion: reduce) {
        * {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
        }
    }
    
    /* Touch-friendly tap targets */
    @media (max-width: 768px) {
        a, button {
            min-height: 44px !important;
            min-width: 44px !important;
        }
        
        input, select, textarea {
            font-size: 16px !important; /* Prevents zoom on iOS */
        }
    }
    
    /* Improve text readability on small screens */
    @media (max-width: 640px) {
        body {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        p, span, a {
            line-height: 1.5 !important;
        }
    }
    
    /* Optimize images for mobile */
    img {
        max-width: 100%;
        height: auto;
        display: block;
    }
    
    /* Smooth scrolling */
    html {
        scroll-behavior: smooth;
    }
</style>

<!-- JavaScript for scroll animations -->
<script>
    // Wait for DOM to be fully loaded
    document.addEventListener('DOMContentLoaded', function() {
        // Optimize animations for mobile
        const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        
        // Reduce animations on mobile for better performance
        if (isMobile) {
            document.querySelectorAll('.animate-blob, .animate-float').forEach(el => {
                el.style.animation = 'none';
            });
            
            // Reduce animation duration for mobile
            document.querySelectorAll('.animate-slide-in-left, .animate-slide-in-right, .animate-slide-in-up, .animate-slide-in-down').forEach(el => {
                el.style.animationDuration = '0.5s';
            });
        }
        
        // Handle touch interactions
        document.querySelectorAll('.group').forEach(element => {
            element.addEventListener('touchstart', function(e) {
                this.classList.add('active');
                e.preventDefault();
            });
            
            element.addEventListener('touchend', function() {
                this.classList.remove('active');
            });
        });
        
        // Add loading="lazy" to all images for better performance
        document.querySelectorAll('img').forEach(img => {
            if (!img.hasAttribute('loading')) {
                img.setAttribute('loading', 'lazy');
            }
        });
        
        // Handle orientation change
        window.addEventListener('orientationchange', function() {
            // Force a repaint to fix layout issues
            setTimeout(function() {
                window.dispatchEvent(new Event('resize'));
            }, 100);
        });
    });
</script>
@endsection