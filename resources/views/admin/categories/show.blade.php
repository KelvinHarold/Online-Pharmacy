@extends('layouts.admin')

@section('title', 'Category Details')
@section('page-title', 'Category Details')

@section('content')
<!-- Animated Background -->
<div class="relative min-h-screen overflow-hidden">
    <!-- Gradient Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-teal-50 via-cyan-50 to-sky-50"></div>
    
    <!-- Floating Elements -->
    <div class="absolute top-10 left-10 w-72 h-72 bg-teal-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    <div class="absolute bottom-10 right-10 w-72 h-72 bg-sky-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    <div class="absolute top-1/2 left-1/4 w-64 h-64 bg-cyan-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    
    <div class="relative z-10">
        <!-- Header Section -->
        <section class="py-8">
            <div class="container mx-auto px-4">
                <div class="mb-8 slide-in-down" style="--slide-delay: 0.1s">
                    <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between mb-8 gap-6">
                        <!-- Back Button -->
                        <a href="{{ route('admin.categories.index') }}" 
                           class="group inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 font-bold rounded-xl hover:from-gray-200 hover:to-gray-300 transition-all duration-300 transform hover:-translate-y-1 mb-4 lg:mb-0">
                            <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
                            Back to Categories
                        </a>
                        
                        <!-- Action Buttons -->
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('admin.categories.edit', $category) }}" 
                               class="group inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-bold rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                                <i class="fas fa-edit group-hover:rotate-12 transition-transform duration-300"></i>
                                Edit Category
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" 
                                  onsubmit="return confirmDeleteCategory('{{ $category->name }}');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="group inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-red-500 to-red-600 text-white font-bold rounded-xl hover:from-red-600 hover:to-red-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                                    <i class="fas fa-trash group-hover:shake transition-transform duration-300"></i>
                                    Delete Category
                                </button>
                            </form>
                            <a href="{{ route('admin.medicines.create') }}?category={{ $category->id }}" 
                               class="group inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white font-bold rounded-xl hover:from-emerald-600 hover:to-emerald-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                                <i class="fas fa-plus-circle group-hover:rotate-180 transition-transform duration-500"></i>
                                Add Medicine
                            </a>
                        </div>
                    </div>
                    
                    <!-- Category Header Card -->
                    <div class="bg-gradient-to-r from-white to-teal-50 rounded-2xl shadow-xl border border-teal-100 p-8 slide-in-up" style="--slide-delay: 0.2s">
                        <div class="flex flex-col lg:flex-row items-center lg:items-start gap-8">
                            <!-- Category Image -->
                            <div class="relative">
                                @if($category->image)
                                <div class="w-32 h-32 rounded-2xl bg-gradient-to-r from-teal-100 to-cyan-100 border-4 border-white shadow-2xl overflow-hidden">
                                    <img src="{{ asset('storage/' . $category->image) }}" 
                                         alt="{{ $category->name }}"
                                         class="w-full h-full object-cover">
                                </div>
                                @else
                                <div class="w-32 h-32 rounded-2xl bg-gradient-to-r from-gray-100 to-gray-200 border-4 border-white shadow-2xl flex items-center justify-center">
                                    <i class="fas fa-tags text-gray-400 text-5xl"></i>
                                </div>
                                @endif
                                <div class="absolute -bottom-3 -right-3 w-12 h-12 rounded-full bg-gradient-to-r from-teal-500 to-teal-600 flex items-center justify-center shadow-xl">
                                    <i class="fas fa-tag text-white text-lg"></i>
                                </div>
                            </div>
                            
                            <!-- Category Info -->
                            <div class="flex-1">
                                <div class="flex flex-col lg:flex-row lg:items-center justify-between mb-6">
                                    <div>
                                        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">{{ $category->name }}</h1>
                                        <div class="flex items-center gap-4 flex-wrap">
                                            <div class="flex items-center text-gray-600">
                                                <i class="fas fa-link mr-2 text-teal-500"></i>
                                                <code class="text-sm font-mono">{{ $category->slug }}</code>
                                            </div>
                                            <div class="flex items-center text-gray-600">
                                                <i class="fas fa-hashtag mr-2 text-gray-400"></i>
                                                <span>ID: {{ $category->id }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Status Badge -->
                                    <div class="mt-4 lg:mt-0">
                                        @if($category->is_active)
                                        <span class="px-4 py-2 bg-gradient-to-r from-green-100 to-green-200 text-green-800 font-bold rounded-full border border-green-200 shadow-sm">
                                            <i class="fas fa-check-circle mr-2"></i> Active
                                        </span>
                                        @else
                                        <span class="px-4 py-2 bg-gradient-to-r from-red-100 to-red-200 text-red-800 font-bold rounded-full border border-red-200 shadow-sm">
                                            <i class="fas fa-times-circle mr-2"></i> Inactive
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                
                                <!-- Quick Stats -->
                                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                                    <!-- Medicines Card -->
                                    <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-6 rounded-xl">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <div class="text-sm font-bold text-blue-800 mb-1">Medicines</div>
                                                <div class="text-3xl font-bold text-blue-900">{{ $medicines->total() }}</div>
                                            </div>
                                            <div class="w-14 h-14 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                                <i class="fas fa-pills text-white text-xl"></i>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Active Medicines -->
                                    <div class="bg-gradient-to-r from-green-50 to-green-100 p-6 rounded-xl">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <div class="text-sm font-bold text-green-800 mb-1">Active</div>
                                                @php
                                                    $activeMedicinesCount = 0;
                                                    $inactiveMedicinesCount = 0;
                                                    $totalValue = 0;
                                                    $lowStockCount = 0;
                                                    foreach ($medicines as $medicine) {
                                                        if ($medicine->is_active) {
                                                            $activeMedicinesCount++;
                                                        } else {
                                                            $inactiveMedicinesCount++;
                                                        }
                                                        $totalValue += $medicine->price ?? 0;
                                                        if ($medicine->stock_quantity < 10) {
                                                            $lowStockCount++;
                                                        }
                                                    }
                                                    $averagePrice = $medicines->count() > 0 ? $totalValue / $medicines->count() : 0;
                                                @endphp
                                                <div class="text-3xl font-bold text-green-900">{{ $activeMedicinesCount }}</div>
                                            </div>
                                            <div class="w-14 h-14 rounded-full bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center">
                                                <i class="fas fa-check-circle text-white text-xl"></i>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Inactive Medicines -->
                                    <div class="bg-gradient-to-r from-yellow-50 to-yellow-100 p-6 rounded-xl">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <div class="text-sm font-bold text-yellow-800 mb-1">Inactive</div>
                                                <div class="text-3xl font-bold text-yellow-900">{{ $inactiveMedicinesCount }}</div>
                                            </div>
                                            <div class="w-14 h-14 rounded-full bg-gradient-to-r from-yellow-500 to-yellow-600 flex items-center justify-center">
                                                <i class="fas fa-times-circle text-white text-xl"></i>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Created Card -->
                                    <div class="bg-gradient-to-r from-purple-50 to-purple-100 p-6 rounded-xl">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <div class="text-sm font-bold text-purple-800 mb-1">Created</div>
                                                <div class="text-lg font-bold text-purple-900">{{ $category->created_at->format('M d, Y') }}</div>
                                            </div>
                                            <div class="w-14 h-14 rounded-full bg-gradient-to-r from-purple-500 to-purple-600 flex items-center justify-center">
                                                <i class="fas fa-calendar text-white text-xl"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Details Section -->
        <section class="py-6">
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Left Column - Category Details -->
                    <div class="lg:col-span-2">
                        <!-- Description Card -->
                        <div class="bg-gradient-to-b from-white to-cyan-50 rounded-2xl shadow-xl overflow-hidden border border-cyan-100 mb-8 slide-in-left" style="--slide-delay: 0.3s">
                            <div class="px-8 py-6 bg-gradient-to-r from-cyan-50 to-white border-b border-cyan-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-cyan-500 to-cyan-600 flex items-center justify-center">
                                        <i class="fas fa-align-left text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-xl font-bold text-gray-900">Category Description</h2>
                                        <p class="text-gray-600">Detailed information about this category</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                @if($category->description)
                                <div class="prose max-w-none">
                                    <p class="text-gray-700 text-lg leading-relaxed">{{ $category->description }}</p>
                                </div>
                                @else
                                <div class="text-center py-12">
                                    <div class="w-24 h-24 mx-auto bg-gradient-to-r from-gray-200 to-gray-300 rounded-full flex items-center justify-center mb-6">
                                        <i class="fas fa-file-alt text-gray-400 text-4xl"></i>
                                    </div>
                                    <h3 class="text-2xl font-bold text-gray-600 mb-3">No Description</h3>
                                    <p class="text-gray-500 mb-8 max-w-md mx-auto">This category doesn't have a description yet.</p>
                                    <a href="{{ route('admin.categories.edit', $category) }}" 
                                       class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-cyan-500 to-cyan-600 text-white font-bold rounded-xl hover:from-cyan-600 hover:to-cyan-700 transition-all duration-300">
                                        <i class="fas fa-plus-circle"></i>
                                        Add Description
                                    </a>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Medicines Card -->
                        <div class="bg-gradient-to-b from-white to-blue-50 rounded-2xl shadow-xl overflow-hidden border border-blue-100 slide-in-left" style="--slide-delay: 0.4s">
                            <div class="px-8 py-6 bg-gradient-to-r from-blue-50 to-white border-b border-blue-200">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                            <i class="fas fa-pills text-white"></i>
                                        </div>
                                        <div>
                                            <h2 class="text-xl font-bold text-gray-900">Medicines in this Category</h2>
                                            <p class="text-gray-600">List of all medicines in this category</p>
                                        </div>
                                    </div>
                                    <span class="px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-bold rounded-full">
                                        {{ $medicines->total() }} total
                                    </span>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                @if($medicines->count() > 0)
                                    <!-- Medicines Grid -->
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                        @foreach($medicines as $medicine)
                                        <a href="{{ route('admin.medicines.show', $medicine) }}" 
                                           class="group bg-gradient-to-r from-white to-gray-50 rounded-2xl border-2 border-gray-200 p-6 hover:border-blue-300 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                                            <!-- Medicine Image -->
                                            <div class="relative mb-4">
                                                @if($medicine->image)
                                                <div class="w-full h-48 rounded-xl bg-gradient-to-r from-gray-100 to-gray-200 overflow-hidden">
                                                    <img src="{{ asset('storage/' . $medicine->image) }}" 
                                                         alt="{{ $medicine->name }}"
                                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                                </div>
                                                @else
                                                <div class="w-full h-48 rounded-xl bg-gradient-to-r from-gray-100 to-gray-200 flex items-center justify-center">
                                                    <i class="fas fa-pills text-gray-300 text-5xl"></i>
                                                </div>
                                                @endif
                                                
                                                <!-- Status Badge -->
                                                <div class="absolute top-3 right-3">
                                                    @if($medicine->is_active)
                                                    <span class="px-3 py-1 text-xs font-bold bg-gradient-to-r from-green-500 to-green-600 text-white rounded-full">
                                                        Active
                                                    </span>
                                                    @else
                                                    <span class="px-3 py-1 text-xs font-bold bg-gradient-to-r from-red-500 to-red-600 text-white rounded-full">
                                                        Inactive
                                                    </span>
                                                    @endif
                                                </div>
                                                
                                                <!-- Stock Indicator -->
                                                <div class="absolute bottom-3 left-3">
                                                    <div class="flex items-center gap-1 px-3 py-1 bg-black/60 backdrop-blur-sm rounded-full">
                                                        <div class="w-2 h-2 rounded-full {{ $medicine->stock_quantity > 10 ? 'bg-green-400' : ($medicine->stock_quantity > 0 ? 'bg-yellow-400' : 'bg-red-400') }}"></div>
                                                        <span class="text-white text-xs font-bold">{{ $medicine->stock_quantity }} in stock</span>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Medicine Info -->
                                            <div>
                                                <h3 class="font-bold text-gray-900 text-lg mb-1 group-hover:text-blue-600">{{ $medicine->name }}</h3>
                                                @if($medicine->generic_name)
                                                <p class="text-sm text-gray-600 mb-3">{{ $medicine->generic_name }}</p>
                                                @endif
                                                
                                                <!-- Price -->
                                                <div class="flex items-center justify-between mb-4">
                                                    <div>
                                                        <div class="text-2xl font-bold text-blue-600">${{ number_format($medicine->price, 2) }}</div>
                                                        @if($medicine->discount_price)
                                                        <div class="text-sm text-gray-400 line-through">${{ number_format($medicine->discount_price, 2) }}</div>
                                                        @endif
                                                    </div>
                                                    <div class="text-sm text-gray-500">
                                                        {{ $medicine->dosage_form ?? 'Tablet' }}
                                                    </div>
                                                </div>
                                                
                                                <!-- Quick Actions -->
                                                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                                    <span class="text-xs text-gray-500">
                                                        <i class="far fa-calendar mr-1"></i>
                                                        {{ $medicine->created_at->format('M Y') }}
                                                    </span>
                                                    <div class="flex items-center gap-2">
                                                        <span class="text-xs px-2 py-1 rounded-full 
                                                            {{ $medicine->requires_prescription ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800' }}">
                                                            {{ $medicine->requires_prescription ? 'RX' : 'OTC' }}
                                                        </span>
                                                        <i class="fas fa-arrow-right text-blue-500 group-hover:translate-x-2 transition-transform"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                        @endforeach
                                    </div>
                                    
                                    <!-- Pagination -->
                                    @if($medicines->hasPages())
                                    <div class="mt-8 pt-6 border-t border-gray-200">
                                        <div class="flex flex-col md:flex-row items-center justify-between">
                                            <div class="text-gray-700 mb-4 md:mb-0">
                                                <div class="flex items-center gap-2">
                                                    <i class="fas fa-info-circle text-blue-500"></i>
                                                    <span class="font-bold">Showing {{ $medicines->firstItem() }}-{{ $medicines->lastItem() }} of {{ $medicines->total() }} medicines</span>
                                                </div>
                                            </div>
                                            
                                            <div class="flex items-center gap-2">
                                                @if($medicines->onFirstPage())
                                                <span class="px-4 py-2 bg-gradient-to-r from-gray-200 to-gray-300 text-gray-500 rounded-xl cursor-not-allowed">
                                                    <i class="fas fa-chevron-left"></i>
                                                </span>
                                                @else
                                                <a href="{{ $medicines->previousPageUrl() }}" 
                                                   class="px-4 py-2 bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800 rounded-xl hover:from-blue-200 hover:to-blue-300 transition-all duration-300">
                                                    <i class="fas fa-chevron-left"></i>
                                                </a>
                                                @endif
                                                
                                                @foreach($medicines->getUrlRange(max(1, $medicines->currentPage()-2), min($medicines->lastPage(), $medicines->currentPage()+2)) as $page => $url)
                                                <a href="{{ $url }}" 
                                                   class="px-4 py-2 rounded-xl font-bold transition-all duration-300 {{ $page == $medicines->currentPage() ? 'bg-gradient-to-r from-blue-500 to-blue-600 text-white shadow-lg' : 'bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 hover:from-gray-200 hover:to-gray-300' }}">
                                                    {{ $page }}
                                                </a>
                                                @endforeach
                                                
                                                @if($medicines->hasMorePages())
                                                <a href="{{ $medicines->nextPageUrl() }}" 
                                                   class="px-4 py-2 bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800 rounded-xl hover:from-blue-200 hover:to-blue-300 transition-all duration-300">
                                                    <i class="fas fa-chevron-right"></i>
                                                </a>
                                                @else
                                                <span class="px-4 py-2 bg-gradient-to-r from-gray-200 to-gray-300 text-gray-500 rounded-xl cursor-not-allowed">
                                                    <i class="fas fa-chevron-right"></i>
                                                </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    
                                    <!-- View All Link -->
                                    <div class="mt-6 text-center">
                                        <a href="{{ route('admin.medicines.index') }}?category={{ $category->id }}" 
                                           class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-bold rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-300">
                                            <i class="fas fa-list"></i>
                                            View All Medicines in This Category
                                        </a>
                                    </div>
                                @else
                                    <!-- Empty State -->
                                    <div class="text-center py-12">
                                        <div class="w-32 h-32 mx-auto bg-gradient-to-r from-gray-200 to-gray-300 rounded-full flex items-center justify-center mb-6">
                                            <i class="fas fa-pills text-gray-400 text-5xl"></i>
                                        </div>
                                        <h3 class="text-2xl font-bold text-gray-600 mb-3">No Medicines Found</h3>
                                        <p class="text-gray-500 mb-8 max-w-md mx-auto">There are no medicines in this category yet.</p>
                                        <a href="{{ route('admin.medicines.create') }}?category={{ $category->id }}" 
                                           class="inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white font-bold rounded-xl hover:from-emerald-600 hover:to-emerald-700 transition-all duration-300">
                                            <i class="fas fa-plus-circle"></i>
                                            Add First Medicine
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Column - Sidebar -->
                    <div>
                        <!-- Category Information -->
                        <div class="bg-gradient-to-b from-white to-teal-50 rounded-2xl shadow-xl overflow-hidden border border-teal-100 mb-8 slide-in-right" style="--slide-delay: 0.3s">
                            <div class="px-6 py-5 bg-gradient-to-r from-teal-50 to-white border-b border-teal-200">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-teal-500 to-teal-600 flex items-center justify-center">
                                        <i class="fas fa-info-circle text-white"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-900">Category Information</h3>
                                </div>
                            </div>
                            
                            <div class="p-6">
                                <div class="space-y-4">
                                    <div>
                                        <div class="text-sm font-bold text-gray-500 mb-1">Category ID</div>
                                        <div class="text-gray-900 font-medium">#{{ $category->id }}</div>
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-gray-500 mb-1">Category Slug</div>
                                        <div class="font-mono text-sm text-gray-800">{{ $category->slug }}</div>
                                        <button onclick="copyToClipboard('{{ $category->slug }}')" 
                                                class="mt-1 text-xs text-teal-600 hover:text-teal-800 flex items-center gap-1">
                                            <i class="fas fa-copy"></i>
                                            Copy slug
                                        </button>
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-gray-500 mb-1">Status</div>
                                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full font-bold
                                            {{ $category->is_active ? 
                                                'bg-gradient-to-r from-green-100 to-green-200 text-green-800' : 
                                                'bg-gradient-to-r from-red-100 to-red-200 text-red-800' }}">
                                            <div class="w-2 h-2 rounded-full {{ $category->is_active ? 'bg-green-500' : 'bg-red-500' }}"></div>
                                            {{ $category->is_active ? 'Active' : 'Inactive' }}
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-gray-500 mb-1">Created Date</div>
                                        <div class="text-gray-900 font-medium">{{ $category->created_at->format('M d, Y') }}</div>
                                        <div class="text-xs text-gray-500">{{ $category->created_at->format('h:i A') }}</div>
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-gray-500 mb-1">Last Updated</div>
                                        <div class="text-gray-900 font-medium">{{ $category->updated_at->format('M d, Y') }}</div>
                                        <div class="text-xs text-gray-500">{{ $category->updated_at->format('h:i A') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Category Statistics -->
                        <div class="bg-gradient-to-b from-white to-purple-50 rounded-2xl shadow-xl overflow-hidden border border-purple-100 mb-8 slide-in-right" style="--slide-delay: 0.4s">
                            <div class="px-6 py-5 bg-gradient-to-r from-purple-50 to-white border-b border-purple-200">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-purple-500 to-purple-600 flex items-center justify-center">
                                            <i class="fas fa-chart-bar text-white"></i>
                                        </div>
                                        <h3 class="font-bold text-gray-900">Statistics</h3>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-6">
                                <div class="space-y-4">
                                    <!-- Total Value -->
                                    <div class="p-4 bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <div class="text-sm font-bold text-blue-800 mb-1">Total Value</div>
                                                <div class="text-2xl font-bold text-blue-900">${{ number_format($totalValue, 2) }}</div>
                                            </div>
                                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                                <i class="fas fa-dollar-sign text-white"></i>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Active Ratio -->
                                    <div class="p-4 bg-gradient-to-r from-green-50 to-green-100 rounded-xl">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <div class="text-sm font-bold text-green-800 mb-1">Active Medicines</div>
                                                <div class="text-2xl font-bold text-green-900">{{ $medicines->total() > 0 ? round(($activeMedicinesCount / $medicines->total()) * 100) : 0 }}%</div>
                                                <div class="text-sm text-green-700">{{ $activeMedicinesCount }}/{{ $medicines->total() }} active</div>
                                            </div>
                                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center">
                                                <i class="fas fa-percentage text-white"></i>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Average Price -->
                                    <div class="p-4 bg-gradient-to-r from-yellow-50 to-yellow-100 rounded-xl">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <div class="text-sm font-bold text-yellow-800 mb-1">Avg Price</div>
                                                <div class="text-2xl font-bold text-yellow-900">${{ number_format($averagePrice, 2) }}</div>
                                                <div class="text-sm text-yellow-700">per medicine</div>
                                            </div>
                                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-yellow-500 to-yellow-600 flex items-center justify-center">
                                                <i class="fas fa-tag text-white"></i>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Stock Status -->
                                    <div class="p-4 bg-gradient-to-r from-red-50 to-red-100 rounded-xl">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <div class="text-sm font-bold text-red-800 mb-1">Low Stock</div>
                                                <div class="text-2xl font-bold text-red-900">{{ $lowStockCount }}</div>
                                                <div class="text-sm text-red-700">medicines</div>
                                            </div>
                                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-red-500 to-red-600 flex items-center justify-center">
                                                <i class="fas fa-exclamation-triangle text-white"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="bg-gradient-to-b from-white to-orange-50 rounded-2xl shadow-xl overflow-hidden border border-orange-100 slide-in-right" style="--slide-delay: 0.5s">
                            <div class="px-6 py-5 bg-gradient-to-r from-orange-50 to-white border-b border-orange-200">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-orange-500 to-orange-600 flex items-center justify-center">
                                        <i class="fas fa-bolt text-white"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-900">Quick Actions</h3>
                                </div>
                            </div>
                            
                            <div class="p-6">
                                <div class="space-y-3">
                                    <!-- Edit Category -->
                                    <a href="{{ route('admin.categories.edit', $category) }}" 
                                       class="group flex items-center gap-3 p-4 bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl hover:from-blue-100 hover:to-blue-200 transition-all duration-300">
                                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                            <i class="fas fa-edit text-white"></i>
                                        </div>
                                        <div class="flex-1">
                                            <div class="font-bold text-gray-900">Edit Category</div>
                                            <div class="text-sm text-gray-600">Update category details</div>
                                        </div>
                                        <i class="fas fa-arrow-right text-blue-500 group-hover:translate-x-2 transition-transform"></i>
                                    </a>
                                    
                                    <!-- Add Medicine -->
                                    <a href="{{ route('admin.medicines.create') }}?category={{ $category->id }}" 
                                       class="group flex items-center gap-3 p-4 bg-gradient-to-r from-emerald-50 to-emerald-100 rounded-xl hover:from-emerald-100 hover:to-emerald-200 transition-all duration-300">
                                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-emerald-500 to-emerald-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                            <i class="fas fa-plus-circle text-white"></i>
                                        </div>
                                        <div class="flex-1">
                                            <div class="font-bold text-gray-900">Add Medicine</div>
                                            <div class="text-sm text-gray-600">Add new medicine to this category</div>
                                        </div>
                                        <i class="fas fa-arrow-right text-emerald-500 group-hover:translate-x-2 transition-transform"></i>
                                    </a>
                                    
                                    <!-- Duplicate Category -->
                                    <a href="{{ route('admin.categories.create') }}?duplicate={{ $category->id }}" 
                                       class="group flex items-center gap-3 p-4 bg-gradient-to-r from-purple-50 to-purple-100 rounded-xl hover:from-purple-100 hover:to-purple-200 transition-all duration-300">
                                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-purple-500 to-purple-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                            <i class="fas fa-copy text-white"></i>
                                        </div>
                                        <div class="flex-1">
                                            <div class="font-bold text-gray-900">Duplicate</div>
                                            <div class="text-sm text-gray-600">Create a copy of this category</div>
                                        </div>
                                        <i class="fas fa-arrow-right text-purple-500 group-hover:translate-x-2 transition-transform"></i>
                                    </a>
                                    
                                    <!-- Export Medicines -->
                                    <button onclick="exportMedicines()" 
                                            class="group flex items-center gap-3 p-4 bg-gradient-to-r from-green-50 to-green-100 rounded-xl hover:from-green-100 hover:to-green-200 transition-all duration-300 w-full text-left">
                                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                            <i class="fas fa-file-export text-white"></i>
                                        </div>
                                        <div class="flex-1">
                                            <div class="font-bold text-gray-900">Export List</div>
                                            <div class="text-sm text-gray-600">Export medicines in this category</div>
                                        </div>
                                        <i class="fas fa-arrow-right text-green-500 group-hover:translate-x-2 transition-transform"></i>
                                    </button>
                                </div>
                            </div>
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
    
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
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
    
    .shake {
        animation: shake 0.5s ease-in-out;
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
        background: linear-gradient(to bottom, #0d9488, #0891b2);
        border-radius: 4px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(to bottom, #0f766e, #0e7490);
    }
    
    /* Medicine card hover effect */
    a.group:hover {
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }
</style>

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Confirm delete category
        window.confirmDeleteCategory = function(categoryName) {
            Swal.fire({
                title: 'Delete Category?',
                html: `<div class="text-center">
                    <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-r from-red-100 to-red-200 rounded-full flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-red-600 text-3xl"></i>
                    </div>
                    <p class="text-lg font-bold text-gray-900 mb-2">"${categoryName}"</p>
                    <p class="text-gray-600">This will remove the category from your system. All medicines in this category will be moved to "Uncategorized".</p>
                </div>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
                customClass: {
                    confirmButton: 'px-6 py-3 rounded-lg',
                    cancelButton: 'px-6 py-3 rounded-lg'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    return true;
                }
                return false;
            });
            
            return false;
        };
        
        // Copy slug to clipboard
        window.copyToClipboard = function(text) {
            navigator.clipboard.writeText(text).then(() => {
                showNotification('Slug copied to clipboard!', 'success');
            });
        };
        
        // Export medicines
        window.exportMedicines = function() {
            Swal.fire({
                title: 'Export Medicines',
                html: `<div class="text-left">
                    <p class="text-gray-600 mb-4">Export medicines in this category to different formats.</p>
                    <div class="space-y-3">
                        <button onclick="exportFormat('csv')" class="w-full p-3 bg-gradient-to-r from-gray-50 to-gray-100 rounded-lg hover:from-gray-100 hover:to-gray-200 transition-all duration-300 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center">
                                <i class="fas fa-file-csv text-white"></i>
                            </div>
                            <div class="text-left">
                                <div class="font-bold text-gray-900">CSV Format</div>
                                <div class="text-sm text-gray-600">Comma-separated values</div>
                            </div>
                        </button>
                        
                        <button onclick="exportFormat('pdf')" class="w-full p-3 bg-gradient-to-r from-gray-50 to-gray-100 rounded-lg hover:from-gray-100 hover:to-gray-200 transition-all duration-300 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-red-500 to-red-600 flex items-center justify-center">
                                <i class="fas fa-file-pdf text-white"></i>
                            </div>
                            <div class="text-left">
                                <div class="font-bold text-gray-900">PDF Format</div>
                                <div class="text-sm text-gray-600">Portable Document Format</div>
                            </div>
                        </button>
                        
                        <button onclick="exportFormat('excel')" class="w-full p-3 bg-gradient-to-r from-gray-50 to-gray-100 rounded-lg hover:from-gray-100 hover:to-gray-200 transition-all duration-300 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center">
                                <i class="fas fa-file-excel text-white"></i>
                            </div>
                            <div class="text-left">
                                <div class="font-bold text-gray-900">Excel Format</div>
                                <div class="text-sm text-gray-600">Microsoft Excel spreadsheet</div>
                            </div>
                        </button>
                    </div>
                </div>`,
                showConfirmButton: false,
                showCloseButton: true,
                width: 500
            });
        };
        
        // Export format handler
        window.exportFormat = function(format) {
            Swal.fire({
                title: 'Exporting...',
                text: 'Preparing your export file',
                icon: 'info',
                showConfirmButton: false,
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Simulate export process
            setTimeout(() => {
                Swal.fire({
                    title: 'Export Complete!',
                    html: `<div class="text-center">
                        <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-r from-green-100 to-green-200 rounded-full flex items-center justify-center">
                            <i class="fas fa-check text-green-600 text-3xl"></i>
                        </div>
                        <p class="text-gray-600">Your ${format.toUpperCase()} file has been generated successfully.</p>
                    </div>`,
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonText: 'Download File',
                    cancelButtonText: 'Close'
                }).then((result) => {
                    if (result.isConfirmed) {
                        showNotification(`Downloading ${format.toUpperCase()} file...`, 'success');
                        // In real implementation, this would trigger the actual download
                        setTimeout(() => {
                            showNotification('Download complete!', 'success');
                        }, 1500);
                    }
                });
            }, 2000);
        };
        
        // Show notification
        function showNotification(message, type) {
            const colors = {
                success: 'bg-gradient-to-r from-green-500 to-green-600',
                error: 'bg-gradient-to-r from-red-500 to-red-600',
                info: 'bg-gradient(to-r from-blue-500 to-blue-600'
            };
            
            const icon = {
                success: 'fa-check-circle',
                error: 'fa-exclamation-circle',
                info: 'fa-info-circle'
            };
            
            const notification = document.createElement('div');
            notification.className = `fixed top-6 right-6 ${colors[type]} text-white px-6 py-4 rounded-xl shadow-2xl z-50 transform translate-x-full transition-transform duration-500`;
            notification.innerHTML = `
                <div class="flex items-center gap-3">
                    <i class="fas ${icon[type]} text-2xl"></i>
                    <div>
                        <div class="font-bold">${message}</div>
                        <div class="text-sm opacity-90">Just now</div>
                    </div>
                </div>
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);
            
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    notification.remove();
                }, 500);
            }, 3000);
        }
        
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
    });
</script>

<!-- SweetAlert2 for modals -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection