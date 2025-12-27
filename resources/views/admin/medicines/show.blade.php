@extends('layouts.admin')

@section('title', 'Medicine Details')
@section('page-title', 'Medicine Details')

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
                                    <i class="fas fa-pills text-white text-2xl"></i>
                                </div>
                                <div class="absolute -top-2 -right-2 w-8 h-8 bg-gradient-to-r from-green-500 to-teal-600 rounded-full flex items-center justify-center text-white text-xs font-bold shadow-lg">
                                    {{ $medicine->id }}
                                </div>
                            </div>
                            <div>
                                <h1 class="text-3xl md:text-4xl font-bold text-gray-900">Medicine Details</h1>
                                <p class="text-gray-600 mt-2">Complete information about {{ $medicine->name }}</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('admin.medicines.edit', $medicine) }}" 
                               class="group relative overflow-hidden px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-bold rounded-xl hover:from-blue-600 hover:to-indigo-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                                <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-1000"></div>
                                <i class="fas fa-edit mr-2 group-hover:rotate-180 transition-transform duration-500"></i>
                                Edit Medicine
                            </a>
                            <a href="{{ route('admin.medicines.index') }}" 
                               class="px-6 py-3 border-2 border-gray-300 text-gray-700 font-bold rounded-xl hover:bg-gray-50 hover:border-gray-400 transition-all duration-300 transform hover:-translate-y-1">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Back to List
                            </a>
                        </div>
                    </div>
                    
                    <!-- Medicine Status Badges -->
                    <div class="flex flex-wrap gap-3 slide-in-up" style="--slide-delay: 0.2s">
                        @if($medicine->is_active)
                            <span class="px-4 py-2 bg-gradient-to-r from-green-100 to-green-200 text-green-800 font-bold rounded-full">
                                <i class="fas fa-check-circle mr-2"></i>Active
                            </span>
                        @else
                            <span class="px-4 py-2 bg-gradient-to-r from-red-100 to-red-200 text-red-800 font-bold rounded-full">
                                <i class="fas fa-times-circle mr-2"></i>Inactive
                            </span>
                        @endif
                        
                        <span class="px-4 py-2 bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800 font-bold rounded-full">
                            <i class="fas fa-tag mr-2"></i>{{ $medicine->category->name }}
                        </span>
                        
                        @if($medicine->requires_prescription)
                            <span class="px-4 py-2 bg-gradient-to-r from-purple-100 to-purple-200 text-purple-800 font-bold rounded-full">
                                <i class="fas fa-prescription mr-2"></i>Prescription Required
                            </span>
                        @endif
                        
                        @if($medicine->expiry_date && $medicine->expiry_date->isPast())
                            <span class="px-4 py-2 bg-gradient-to-r from-red-100 to-red-200 text-red-800 font-bold rounded-full animate-pulse">
                                <i class="fas fa-exclamation-triangle mr-2"></i>Expired
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Content -->
        <section>
            <div class="container mx-auto px-4">
                <!-- Medicine Overview Card -->
                <div class="bg-gradient-to-b from-white to-blue-50 rounded-2xl shadow-xl overflow-hidden border border-blue-100 mb-8 slide-in-left" style="--slide-delay: 0.3s">
                    <div class="p-8">
                        <div class="flex flex-col lg:flex-row items-start lg:items-center gap-8">
                            <!-- Medicine Image -->
                            <div class="relative">
                                @if($medicine->image)
                                    <div class="w-48 h-48 rounded-2xl overflow-hidden border-4 border-white shadow-2xl group">
                                        <img src="{{ asset('storage/' . $medicine->image) }}" 
                                             alt="{{ $medicine->name }}"
                                             class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                                    </div>
                                    <div class="absolute -bottom-3 -right-3 w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg">
                                        <i class="fas fa-image text-white"></i>
                                    </div>
                                @else
                                    <div class="w-48 h-48 rounded-2xl bg-gradient-to-r from-gray-100 to-gray-200 border-4 border-white shadow-2xl flex items-center justify-center">
                                        <i class="fas fa-pills text-gray-400 text-5xl"></i>
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Medicine Details -->
                            <div class="flex-1">
                                <div class="space-y-4">
                                    <div>
                                        <h1 class="text-3xl font-bold text-gray-900">{{ $medicine->name }}</h1>
                                        @if($medicine->generic_name)
                                            <div class="flex items-center text-gray-600 mt-2">
                                                <i class="fas fa-flask mr-2 text-purple-500"></i>
                                                <span class="font-medium">{{ $medicine->generic_name }}</span>
                                            </div>
                                        @endif
                                        @if($medicine->manufacturer)
                                            <div class="flex items-center text-gray-600 mt-1">
                                                <i class="fas fa-industry mr-2 text-green-500"></i>
                                                <span>{{ $medicine->manufacturer }}</span>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                        <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-4 rounded-xl">
                                            <div class="text-sm font-bold text-blue-800 mb-2">Price per Unit</div>
                                            <div class="text-3xl font-bold text-blue-600">{{ $medicine->formatted_price }}</div>
                                        </div>
                                        
                                        <div class="bg-gradient-to-r {{ $medicine->stock_quantity == 0 ? 'from-red-50 to-red-100' : ($medicine->isLowStock() ? 'from-yellow-50 to-yellow-100' : 'from-green-50 to-green-100') }} p-4 rounded-xl">
                                            <div class="text-sm font-bold {{ $medicine->stock_quantity == 0 ? 'text-red-800' : ($medicine->isLowStock() ? 'text-yellow-800' : 'text-green-800') }} mb-2">Current Stock</div>
                                            <div class="text-3xl font-bold {{ $medicine->stock_quantity == 0 ? 'text-red-600' : ($medicine->isLowStock() ? 'text-yellow-600' : 'text-green-600') }}">
                                                {{ $medicine->stock_quantity }}
                                            </div>
                                            <div class="text-xs mt-1 {{ $medicine->stock_quantity == 0 ? 'text-red-700' : ($medicine->isLowStock() ? 'text-yellow-700' : 'text-green-700') }}">
                                                Minimum: {{ $medicine->minimum_stock }}
                                            </div>
                                        </div>
                                        
                                        <div class="bg-gradient-to-r from-indigo-50 to-indigo-100 p-4 rounded-xl">
                                            <div class="text-sm font-bold text-indigo-800 mb-2">Medicine ID</div>
                                            <div class="text-2xl font-bold text-indigo-600">#{{ $medicine->id }}</div>
                                            <div class="text-xs mt-1 text-indigo-700">Slug: {{ $medicine->slug }}</div>
                                        </div>
                                    </div>
                                    
                                    @if($medicine->description)
                                    <div class="mt-6">
                                        <div class="flex items-center gap-2 mb-3">
                                            <i class="fas fa-align-left text-blue-500"></i>
                                            <h3 class="text-lg font-bold text-gray-900">Description</h3>
                                        </div>
                                        <p class="text-gray-700 bg-gradient-to-r from-gray-50 to-white p-4 rounded-xl border border-gray-200">
                                            {{ $medicine->description }}
                                        </p>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detailed Information Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
                    <!-- Left Column - Stock & Medical Info -->
                    <div class="lg:col-span-2 space-y-8">
                        <!-- Stock Status Card -->
                        <div class="bg-gradient-to-b from-white to-green-50 rounded-2xl shadow-xl overflow-hidden border border-green-100 slide-in-left" style="--slide-delay: 0.4s">
                            <div class="px-8 py-6 bg-gradient-to-r from-green-50 to-white border-b border-green-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center">
                                        <i class="fas fa-boxes text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-lg font-bold text-gray-900">Stock Status</h2>
                                        <p class="text-gray-600">Inventory management information</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                                    <div class="text-center">
                                        <div class="text-5xl font-bold mb-3 {{ $medicine->stock_quantity == 0 ? 'text-red-600' : ($medicine->isLowStock() ? 'text-yellow-600' : 'text-green-600') }}">
                                            {{ $medicine->stock_quantity }}
                                        </div>
                                        <div class="text-sm font-bold text-gray-700">Current Stock</div>
                                        <div class="text-xs text-gray-500">Units available</div>
                                    </div>
                                    
                                    <div class="text-center">
                                        <div class="text-5xl font-bold mb-3 text-blue-600">{{ $medicine->minimum_stock }}</div>
                                        <div class="text-sm font-bold text-gray-700">Minimum Stock</div>
                                        <div class="text-xs text-gray-500">Reorder threshold</div>
                                    </div>
                                    
                                    <div class="text-center">
                                        @php
                                            $stockPercentage = $medicine->minimum_stock > 0 ? 
                                                min(100, ($medicine->stock_quantity / $medicine->minimum_stock) * 100) : 
                                                ($medicine->stock_quantity > 0 ? 100 : 0);
                                            $statusColor = $medicine->stock_quantity == 0 ? 'red' : 
                                                         ($medicine->isLowStock() ? 'yellow' : 'green');
                                            $statusText = $medicine->stock_quantity == 0 ? 'Out of Stock' : 
                                                        ($medicine->isLowStock() ? 'Low Stock' : 'In Stock');
                                        @endphp
                                        <div class="w-32 h-32 mx-auto mb-3 relative">
                                            <!-- Circular Progress Bar -->
                                            <svg class="w-full h-full transform -rotate-90">
                                                <circle cx="64" cy="64" r="56" 
                                                        stroke="#e5e7eb" 
                                                        stroke-width="12" 
                                                        fill="none"/>
                                                <circle cx="64" cy="64" r="56" 
                                                        stroke="url(#gradient-{{ $statusColor }})" 
                                                        stroke-width="12" 
                                                        fill="none"
                                                        stroke-dasharray="352"
                                                        stroke-dashoffset="{{ 352 - (352 * $stockPercentage / 100) }}"
                                                        stroke-linecap="round"/>
                                                <defs>
                                                    <linearGradient id="gradient-red" x1="0%" y1="0%" x2="100%" y2="100%">
                                                        <stop offset="0%" stop-color="#f87171"/>
                                                        <stop offset="100%" stop-color="#dc2626"/>
                                                    </linearGradient>
                                                    <linearGradient id="gradient-yellow" x1="0%" y1="0%" x2="100%" y2="100%">
                                                        <stop offset="0%" stop-color="#fbbf24"/>
                                                        <stop offset="100%" stop-color="#f59e0b"/>
                                                    </linearGradient>
                                                    <linearGradient id="gradient-green" x1="0%" y1="0%" x2="100%" y2="100%">
                                                        <stop offset="0%" stop-color="#10b981"/>
                                                        <stop offset="100%" stop-color="#059669"/>
                                                    </linearGradient>
                                                </defs>
                                            </svg>
                                            <div class="absolute inset-0 flex items-center justify-center">
                                                <div class="text-center">
                                                    <div class="text-2xl font-bold text-gray-900">{{ round($stockPercentage) }}%</div>
                                                    <div class="text-xs text-gray-500">of min stock</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-sm font-bold text-gray-700">{{ $statusText }}</div>
                                    </div>
                                </div>
                                
                                @if($medicine->stock_quantity == 0 || $medicine->isLowStock())
                                <div class="p-4 rounded-xl bg-gradient-to-r {{ $medicine->stock_quantity == 0 ? 'from-red-50 to-red-100 border-red-200' : 'from-yellow-50 to-yellow-100 border-yellow-200' }} border-2">
                                    <div class="flex items-center">
                                        <i class="fas {{ $medicine->stock_quantity == 0 ? 'fa-exclamation-circle text-red-600' : 'fa-exclamation-triangle text-yellow-600' }} text-2xl mr-4"></i>
                                        <div>
                                            <p class="font-bold {{ $medicine->stock_quantity == 0 ? 'text-red-800' : 'text-yellow-800' }}">
                                                @if($medicine->stock_quantity == 0)
                                                    This medicine is out of stock!
                                                @else
                                                    Low stock alert! Reorder needed soon.
                                                @endif
                                            </p>
                                            <p class="text-sm {{ $medicine->stock_quantity == 0 ? 'text-red-700' : 'text-yellow-700' }} mt-1">
                                                Current stock: {{ $medicine->stock_quantity }} | Minimum required: {{ $medicine->minimum_stock }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Medical Information Card -->
                        <div class="bg-gradient-to-b from-white to-purple-50 rounded-2xl shadow-xl overflow-hidden border border-purple-100 slide-in-right" style="--slide-delay: 0.5s">
                            <div class="px-8 py-6 bg-gradient-to-r from-purple-50 to-white border-b border-purple-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-purple-500 to-purple-600 flex items-center justify-center">
                                        <i class="fas fa-stethoscope text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-lg font-bold text-gray-900">Medical Information</h2>
                                        <p class="text-gray-600">Usage instructions and safety details</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                <div class="space-y-8">
                                    <!-- Dosage -->
                                    @if($medicine->dosage)
                                    <div>
                                        <div class="flex items-center gap-3 mb-4">
                                            <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-blue-100 to-blue-200 flex items-center justify-center">
                                                <i class="fas fa-prescription-bottle-alt text-blue-600"></i>
                                            </div>
                                            <div>
                                                <h3 class="font-bold text-gray-900">Dosage & Usage Instructions</h3>
                                                <p class="text-sm text-gray-600">How to use this medicine</p>
                                            </div>
                                        </div>
                                        <div class="p-4 bg-gradient-to-r from-blue-50 to-white rounded-xl border border-blue-200">
                                            <p class="text-gray-700 whitespace-pre-line">{{ $medicine->dosage }}</p>
                                        </div>
                                    </div>
                                    @endif
                                    
                                    <!-- Side Effects -->
                                    @if($medicine->side_effects)
                                    <div>
                                        <div class="flex items-center gap-3 mb-4">
                                            <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-red-100 to-red-200 flex items-center justify-center">
                                                <i class="fas fa-exclamation-triangle text-red-600"></i>
                                            </div>
                                            <div>
                                                <h3 class="font-bold text-gray-900">Side Effects</h3>
                                                <p class="text-sm text-gray-600">Possible adverse reactions</p>
                                            </div>
                                        </div>
                                        <div class="p-4 bg-gradient-to-r from-red-50 to-white rounded-xl border border-red-200">
                                            <p class="text-gray-700 whitespace-pre-line">{{ $medicine->side_effects }}</p>
                                        </div>
                                    </div>
                                    @endif
                                    
                                    <!-- Precautions -->
                                    @if($medicine->precautions)
                                    <div>
                                        <div class="flex items-center gap-3 mb-4">
                                            <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-green-100 to-green-200 flex items-center justify-center">
                                                <i class="fas fa-shield-alt text-green-600"></i>
                                            </div>
                                            <div>
                                                <h3 class="font-bold text-gray-900">Precautions</h3>
                                                <p class="text-sm text-gray-600">Important safety information</p>
                                            </div>
                                        </div>
                                        <div class="p-4 bg-gradient-to-r from-green-50 to-white rounded-xl border border-green-200">
                                            <p class="text-gray-700 whitespace-pre-line">{{ $medicine->precautions }}</p>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column - Details & Activity -->
                    <div class="space-y-8">
                        <!-- Basic Details Card -->
                        <div class="bg-gradient-to-b from-white to-indigo-50 rounded-2xl shadow-xl overflow-hidden border border-indigo-100 slide-in-up" style="--slide-delay: 0.6s">
                            <div class="px-8 py-6 bg-gradient-to-r from-indigo-50 to-white border-b border-indigo-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-indigo-500 to-indigo-600 flex items-center justify-center">
                                        <i class="fas fa-info-circle text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-lg font-bold text-gray-900">Basic Details</h2>
                                        <p class="text-gray-600">Medicine specifications</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                <div class="space-y-6">
                                    <div class="flex items-center justify-between py-3 border-b border-indigo-100">
                                        <div class="flex items-center">
                                            <i class="fas fa-hashtag text-indigo-500 mr-3"></i>
                                            <span class="text-sm font-bold text-gray-700">Medicine ID</span>
                                        </div>
                                        <span class="font-bold text-gray-900">#{{ $medicine->id }}</span>
                                    </div>
                                    
                                    <div class="flex items-center justify-between py-3 border-b border-indigo-100">
                                        <div class="flex items-center">
                                            <i class="fas fa-link text-indigo-500 mr-3"></i>
                                            <span class="text-sm font-bold text-gray-700">Slug</span>
                                        </div>
                                        <span class="font-medium text-gray-900">{{ $medicine->slug }}</span>
                                    </div>
                                    
                                    <div class="flex items-center justify-between py-3 border-b border-indigo-100">
                                        <div class="flex items-center">
                                            <i class="fas fa-tags text-blue-500 mr-3"></i>
                                            <span class="text-sm font-bold text-gray-700">Category</span>
                                        </div>
                                        <span class="px-3 py-1 bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800 font-bold rounded-full text-sm">
                                            {{ $medicine->category->name }}
                                        </span>
                                    </div>
                                    
                                    @if($medicine->expiry_date)
                                    <div class="flex items-center justify-between py-3 border-b border-indigo-100">
                                        <div class="flex items-center">
                                            <i class="fas fa-calendar-times {{ $medicine->expiry_date->isPast() ? 'text-red-500' : 'text-orange-500' }} mr-3"></i>
                                            <span class="text-sm font-bold text-gray-700">Expiry Date</span>
                                        </div>
                                        <div class="text-right">
                                            <div class="font-bold {{ $medicine->expiry_date->isPast() ? 'text-red-600' : 'text-gray-900' }}">
                                                {{ $medicine->expiry_date->format('F d, Y') }}
                                            </div>
                                            @if($medicine->expiry_date->isPast())
                                                <div class="text-xs text-red-600 font-bold animate-pulse">Expired</div>
                                            @else
                                                <div class="text-xs text-gray-500">
                                                    {{ $medicine->expiry_date->diffForHumans() }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    @endif
                                    
                                    <div class="flex items-center justify-between py-3 border-b border-indigo-100">
                                        <div class="flex items-center">
                                            <i class="fas fa-calendar-plus text-green-500 mr-3"></i>
                                            <span class="text-sm font-bold text-gray-700">Created</span>
                                        </div>
                                        <div class="text-right">
                                            <div class="font-bold text-gray-900">{{ $medicine->created_at->format('F d, Y') }}</div>
                                            <div class="text-xs text-gray-500">{{ $medicine->created_at->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center justify-between py-3">
                                        <div class="flex items-center">
                                            <i class="fas fa-calendar-check text-blue-500 mr-3"></i>
                                            <span class="text-sm font-bold text-gray-700">Last Updated</span>
                                        </div>
                                        <div class="text-right">
                                            <div class="font-bold text-gray-900">{{ $medicine->updated_at->format('F d, Y') }}</div>
                                            <div class="text-xs text-gray-500">{{ $medicine->updated_at->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Activity Stats Card -->
                        <div class="bg-gradient-to-b from-white to-green-50 rounded-2xl shadow-xl overflow-hidden border border-green-100 slide-in-up" style="--slide-delay: 0.7s">
                            <div class="px-8 py-6 bg-gradient-to-r from-green-50 to-white border-b border-green-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center">
                                        <i class="fas fa-chart-line text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-lg font-bold text-gray-900">Sales Activity</h2>
                                        <p class="text-gray-600">Performance statistics</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                <div class="space-y-6">
                                    @php
                                        $totalOrders = $medicine->orderItems->count();
                                        $totalQuantity = $medicine->orderItems->sum('quantity');
                                        $totalRevenue = $medicine->orderItems->sum(function($item) {
                                            return $item->quantity * $item->price;
                                        });
                                        $avgOrderValue = $totalOrders > 0 ? $totalRevenue / $totalQuantity : 0;
                                    @endphp
                                    
                                    <div class="text-center p-4 rounded-xl bg-gradient-to-r from-green-50 to-green-100">
                                        <div class="text-4xl font-bold text-green-600 mb-2">{{ $totalOrders }}</div>
                                        <div class="text-sm font-bold text-green-800">Total Orders</div>
                                        <div class="text-xs text-green-700">All-time purchases</div>
                                    </div>
                                    
                                    <div class="grid grid-cols-2 gap-4">
                                        <div class="text-center p-3 rounded-xl bg-gradient-to-r from-blue-50 to-blue-100">
                                            <div class="text-2xl font-bold text-blue-600 mb-1">{{ $totalQuantity }}</div>
                                            <div class="text-xs font-bold text-blue-800">Units Sold</div>
                                        </div>
                                        
                                        <div class="text-center p-3 rounded-xl bg-gradient-to-r from-purple-50 to-purple-100">
                                            <div class="text-2xl font-bold text-purple-600 mb-1">TZS {{ number_format($avgOrderValue, 2) }}</div>
                                            <div class="text-xs font-bold text-purple-800">Avg. Value</div>
                                        </div>
                                    </div>
                                    
                                    <div class="p-4 rounded-xl bg-gradient-to-r from-yellow-50 to-yellow-100 border-2 border-yellow-200">
                                        <div class="text-center">
                                            <div class="text-3xl font-bold text-yellow-600 mb-2">TZS {{ number_format($totalRevenue, 2) }}</div>
                                            <div class="text-sm font-bold text-yellow-800">Total Revenue Generated</div>
                                            <div class="text-xs text-yellow-700">From all orders</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders Card -->
                <div class="bg-gradient-to-b from-white to-gray-50 rounded-2xl shadow-xl overflow-hidden border border-gray-200 slide-in-up" style="--slide-delay: 0.8s">
                    <div class="px-8 py-6 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-gray-500 to-gray-600 flex items-center justify-center">
                                    <i class="fas fa-shopping-cart text-white"></i>
                                </div>
                                <div>
                                    <h2 class="text-lg font-bold text-gray-900">Recent Orders</h2>
                                    <p class="text-gray-600">Latest transactions for this medicine</p>
                                </div>
                            </div>
                            <a href="{{ route('admin.orders.index') }}?medicine={{ $medicine->id }}" 
                               class="group inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-bold rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-300 transform hover:-translate-y-1">
                                <i class="fas fa-external-link-alt"></i>
                                View All Orders
                                <i class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                            </a>
                        </div>
                    </div>
                    
                    @php
                        $recentOrders = $medicine->orderItems()
                            ->with('order.user')
                            ->latest()
                            ->take(5)
                            ->get();
                    @endphp
                    
                    @if($recentOrders->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="bg-gradient-to-r from-gray-50 to-gray-100">
                                        <th class="px-8 py-4 text-left">
                                            <div class="flex items-center text-sm font-bold text-gray-700">
                                                <i class="fas fa-hashtag mr-2 text-blue-600"></i>
                                                Order #
                                            </div>
                                        </th>
                                        <th class="px-8 py-4 text-left">
                                            <div class="flex items-center text-sm font-bold text-gray-700">
                                                <i class="fas fa-user mr-2 text-green-600"></i>
                                                Customer
                                            </div>
                                        </th>
                                        <th class="px-8 py-4 text-left">
                                            <div class="flex items-center text-sm font-bold text-gray-700">
                                                <i class="fas fa-calendar mr-2 text-purple-600"></i>
                                                Date
                                            </div>
                                        </th>
                                        <th class="px-8 py-4 text-left">
                                            <div class="flex items-center text-sm font-bold text-gray-700">
                                                <i class="fas fa-box mr-2 text-orange-600"></i>
                                                Quantity
                                            </div>
                                        </th>
                                        <th class="px-8 py-4 text-left">
                                            <div class="flex items-center text-sm font-bold text-gray-700">
                                                <i class="fas fa-money-bill-wave mr-2 text-yellow-600"></i>
                                                Amount
                                            </div>
                                        </th>
                                        <th class="px-8 py-4 text-left">
                                            <div class="flex items-center text-sm font-bold text-gray-700">
                                                <i class="fas fa-tag mr-2 text-teal-600"></i>
                                                Status
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($recentOrders as $orderItem)
                                    <tr class="group hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-white transition-all duration-300">
                                        <td class="px-8 py-4">
                                            <a href="{{ route('admin.orders.show', $orderItem->order) }}" 
                                               class="group/link inline-flex items-center font-bold text-blue-600 hover:text-blue-800">
                                                {{ $orderItem->order->order_number }}
                                                <i class="fas fa-external-link-alt ml-2 text-sm opacity-0 group-hover/link:opacity-100 transition-opacity"></i>
                                            </a>
                                        </td>
                                        <td class="px-8 py-4">
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 rounded-full bg-gradient-to-r from-green-100 to-green-200 flex items-center justify-center mr-3">
                                                    <i class="fas fa-user text-green-600 text-sm"></i>
                                                </div>
                                                <span class="font-medium text-gray-900">{{ $orderItem->order->user->name }}</span>
                                            </div>
                                        </td>
                                        <td class="px-8 py-4">
                                            <div class="text-sm text-gray-900">{{ $orderItem->order->created_at->format('M d, Y') }}</div>
                                            <div class="text-xs text-gray-500">{{ $orderItem->order->created_at->format('h:i A') }}</div>
                                        </td>
                                        <td class="px-8 py-4">
                                            <div class="text-center">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800">
                                                    {{ $orderItem->quantity }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-8 py-4">
                                            <div class="font-bold text-green-600">{{ $orderItem->formatted_subtotal }}</div>
                                        </td>
                                        <td class="px-8 py-4">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold 
                                                @if($orderItem->order->status == 'completed') bg-gradient-to-r from-green-100 to-green-200 text-green-800
                                                @elseif($orderItem->order->status == 'processing') bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800
                                                @elseif($orderItem->order->status == 'pending') bg-gradient-to-r from-yellow-100 to-yellow-200 text-yellow-800
                                                @else bg-gradient-to-r from-red-100 to-red-200 text-red-800 @endif">
                                                <i class="fas 
                                                    @if($orderItem->order->status == 'completed') fa-check-circle
                                                    @elseif($orderItem->order->status == 'processing') fa-spinner
                                                    @elseif($orderItem->order->status == 'pending') fa-clock
                                                    @else fa-times-circle @endif mr-2"></i>
                                                {{ ucfirst($orderItem->order->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-12 text-center">
                            <div class="w-20 h-20 mx-auto mb-6 rounded-2xl bg-gradient-to-r from-gray-100 to-gray-200 flex items-center justify-center">
                                <i class="fas fa-shopping-cart text-gray-400 text-3xl"></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-3">No Orders Yet</h3>
                            <p class="text-gray-600 mb-6">This medicine hasn't been ordered yet</p>
                            <div class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 rounded-full font-medium">
                                <i class="fas fa-info-circle"></i>
                                Orders will appear here when placed
                            </div>
                        </div>
                    @endif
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
    
    /* Table styling */
    table {
        border-collapse: separate;
        border-spacing: 0;
    }
    
    table thead tr th:first-child {
        border-top-left-radius: 12px;
    }
    
    table thead tr th:last-child {
        border-top-right-radius: 12px;
    }
    
    /* Circular progress bar */
    svg circle {
        transition: stroke-dashoffset 1s ease;
    }
    
    /* Hover effects */
    .hover-lift {
        transition: transform 0.3s ease;
    }
    
    .hover-lift:hover {
        transform: translateY(-4px);
    }
    
    /* Glass morphism */
    .glass {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
</style>

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize circular progress bar animations
        function animateProgressBars() {
            const circles = document.querySelectorAll('circle[stroke-dashoffset]');
            circles.forEach(circle => {
                const finalOffset = circle.getAttribute('stroke-dashoffset');
                circle.style.strokeDashoffset = '352'; // Start from full circle
                
                setTimeout(() => {
                    circle.style.strokeDashoffset = finalOffset;
                }, 500);
            });
        }
        
        animateProgressBars();
        
        // Stock status animation
        const stockValue = {{ $medicine->stock_quantity }};
        const minStock = {{ $medicine->minimum_stock }};
        const stockElement = document.querySelector('.text-5xl.font-bold.mb-3');
        
        if (stockElement && (stockValue === 0 || stockValue <= minStock)) {
            stockElement.classList.add('animate-pulse');
            
            // Add warning sound effect if stock is critical
            if (stockValue === 0) {
                setTimeout(() => {
                    // Create subtle notification
                    const notification = document.createElement('div');
                    notification.className = 'fixed bottom-4 right-4 p-4 bg-gradient-to-r from-red-500 to-pink-600 text-white rounded-xl shadow-2xl z-50 animate-bounce';
                    notification.innerHTML = `
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-triangle text-2xl mr-3"></i>
                            <div>
                                <p class="font-bold">Stock Alert!</p>
                                <p class="text-sm">${stockElement.textContent} units remaining</p>
                            </div>
                        </div>
                    `;
                    document.body.appendChild(notification);
                    
                    // Remove after 5 seconds
                    setTimeout(() => {
                        notification.style.opacity = '0';
                        notification.style.transform = 'translateY(20px)';
                        setTimeout(() => notification.remove(), 300);
                    }, 5000);
                }, 1000);
            }
        }
        
        // Expiry date warning
        @if($medicine->expiry_date && $medicine->expiry_date->isPast())
            const expiryElement = document.querySelector('.text-red-600.font-bold');
            if (expiryElement) {
                expiryElement.classList.add('animate-pulse');
                
                // Add blinking effect
                setInterval(() => {
                    expiryElement.classList.toggle('opacity-50');
                }, 1000);
            }
        @endif
        
        // Image hover effect
        const medicineImage = document.querySelector('img[alt*="{{ $medicine->name }}"]');
        if (medicineImage) {
            medicineImage.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.1)';
            });
            
            medicineImage.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
            });
        }
        
        // Activity stats counters
        function animateCounters() {
            const counters = document.querySelectorAll('.text-4xl.font-bold, .text-5xl.font-bold');
            counters.forEach(counter => {
                if (!counter.hasAttribute('data-animated')) {
                    counter.setAttribute('data-animated', 'true');
                    const target = parseInt(counter.textContent);
                    let current = 0;
                    const increment = target / 50;
                    const timer = setInterval(() => {
                        current += increment;
                        if (current >= target) {
                            current = target;
                            clearInterval(timer);
                        }
                        counter.textContent = Math.floor(current);
                    }, 20);
                }
            });
        }
        
        // Observe when counters are in view
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounters();
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        
        document.querySelectorAll('.text-center.p-4.rounded-xl, .text-center.p-3.rounded-xl').forEach(el => {
            observer.observe(el);
        });
        
        // Table row hover effects
        const tableRows = document.querySelectorAll('tbody tr');
        tableRows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.boxShadow = '0 10px 25px rgba(0,0,0,0.1)';
                this.style.transform = 'translateY(-2px)';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.boxShadow = '';
                this.style.transform = '';
            });
        });
        
        // Order status colors based on status
        function updateOrderStatusColors() {
            const statusBadges = document.querySelectorAll('span[class*="bg-gradient-to-r"]');
            statusBadges.forEach(badge => {
                const status = badge.textContent.trim().toLowerCase();
                let newClass = '';
                
                switch(status) {
                    case 'completed':
                        newClass = 'bg-gradient-to-r from-green-100 to-green-200 text-green-800';
                        break;
                    case 'processing':
                        newClass = 'bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800';
                        break;
                    case 'pending':
                        newClass = 'bg-gradient-to-r from-yellow-100 to-yellow-200 text-yellow-800';
                        break;
                    case 'cancelled':
                        newClass = 'bg-gradient-to-r from-red-100 to-red-200 text-red-800';
                        break;
                    default:
                        newClass = 'bg-gradient-to-r from-gray-100 to-gray-200 text-gray-800';
                }
                
                badge.className = `inline-flex items-center px-3 py-1 rounded-full text-sm font-bold ${newClass}`;
            });
        }
        
        updateOrderStatusColors();
        
        // Print medicine details
        const printBtn = document.createElement('button');
        printBtn.className = 'fixed bottom-4 left-4 px-4 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-full shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300 z-40';
        printBtn.innerHTML = '<i class="fas fa-print"></i>';
        printBtn.title = 'Print Medicine Details';
        printBtn.addEventListener('click', function() {
            window.print();
        });
        document.body.appendChild(printBtn);
        
        // Copy medicine ID
        const copyIdBtn = document.createElement('button');
        copyIdBtn.className = 'fixed bottom-4 left-20 px-4 py-3 bg-gradient-to-r from-green-500 to-teal-600 text-white rounded-full shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300 z-40';
        copyIdBtn.innerHTML = '<i class="fas fa-copy"></i>';
        copyIdBtn.title = 'Copy Medicine ID';
        copyIdBtn.addEventListener('click', function() {
            navigator.clipboard.writeText('{{ $medicine->id }}');
            
            // Show notification
            const notification = document.createElement('div');
            notification.className = 'fixed bottom-20 left-4 p-3 bg-gradient-to-r from-green-500 to-teal-600 text-white rounded-xl shadow-2xl z-50';
            notification.innerHTML = `
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-xl mr-2"></i>
                    <span>Medicine ID copied!</span>
                </div>
            `;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.opacity = '0';
                notification.style.transform = 'translateY(20px)';
                setTimeout(() => notification.remove(), 300);
            }, 2000);
        });
        document.body.appendChild(copyIdBtn);
        
        // Scroll animations for main sections
        const sectionObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const element = entry.target;
                    const delay = getComputedStyle(element).getPropertyValue('--slide-delay') || '0s';
                    
                    setTimeout(() => {
                        element.style.opacity = '1';
                        element.style.transform = 'translateY(0)';
                        element.style.transform = 'translateX(0)';
                    }, parseFloat(delay) * 1000);
                    
                    sectionObserver.unobserve(element);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        document.querySelectorAll('.slide-in-left, .slide-in-right, .slide-in-up, .slide-in-down').forEach(el => {
            sectionObserver.observe(el);
        });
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