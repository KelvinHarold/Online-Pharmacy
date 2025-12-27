@extends('layouts.admin')

@section('title', 'Categories Management')
@section('page-title', 'Medicine Categories')

@section('content')
<!-- Animated Background -->
<div class="relative min-h-screen overflow-hidden">
    <!-- Gradient Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-emerald-50 via-teal-50 to-cyan-50"></div>
    
    <!-- Floating Elements -->
    <div class="absolute top-10 left-10 w-72 h-72 bg-emerald-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    <div class="absolute bottom-10 right-10 w-72 h-72 bg-cyan-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    <div class="absolute top-1/2 left-1/4 w-64 h-64 bg-teal-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    
    <div class="relative z-10">
        <!-- Header Section -->
        <section class="py-8">
            <div class="container mx-auto px-4">
                <div class="mb-8 slide-in-down" style="--slide-delay: 0.1s">
                    <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between mb-8 gap-6">
                        <div>
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-16 h-16 rounded-full bg-gradient-to-r from-emerald-500 to-teal-600 flex items-center justify-center">
                                    <i class="fas fa-tags text-white text-2xl"></i>
                                </div>
                                <div>
                                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900">Medicine Categories</h1>
                                    <p class="text-gray-600 mt-2">Organize and manage your medicine catalog</p>
                                </div>
                            </div>
                            
                            <!-- Quick Stats -->
                            <div class="flex flex-wrap gap-4">
                                @php
                                    $totalCategories = $categories->total();
                                    $activeCategories = $categories->where('is_active', true)->count();
                                    $totalMedicines = $categories->sum('active_medicines_count');
                                    $avgMedicinesPerCategory = $totalCategories > 0 ? round($totalMedicines / $totalCategories, 1) : 0;
                                @endphp
                                
                                <div class="px-5 py-3 bg-gradient-to-r from-emerald-100 to-emerald-200 rounded-xl shadow-sm">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-emerald-500 to-emerald-600 flex items-center justify-center">
                                            <i class="fas fa-tags text-white"></i>
                                        </div>
                                        <div>
                                            <div class="text-2xl font-bold text-emerald-800">{{ $totalCategories }}</div>
                                            <div class="text-sm text-emerald-700">Total Categories</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="px-5 py-3 bg-gradient-to-r from-green-100 to-green-200 rounded-xl shadow-sm">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center">
                                            <i class="fas fa-check-circle text-white"></i>
                                        </div>
                                        <div>
                                            <div class="text-2xl font-bold text-green-800">{{ $activeCategories }}</div>
                                            <div class="text-sm text-green-700">Active Categories</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="px-5 py-3 bg-gradient-to-r from-teal-100 to-teal-200 rounded-xl shadow-sm">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-teal-500 to-teal-600 flex items-center justify-center">
                                            <i class="fas fa-pills text-white"></i>
                                        </div>
                                        <div>
                                            <div class="text-2xl font-bold text-teal-800">{{ $totalMedicines }}</div>
                                            <div class="text-sm text-teal-700">Total Medicines</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="px-5 py-3 bg-gradient-to-r from-cyan-100 to-cyan-200 rounded-xl shadow-sm">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-cyan-500 to-cyan-600 flex items-center justify-center">
                                            <i class="fas fa-calculator text-white"></i>
                                        </div>
                                        <div>
                                            <div class="text-2xl font-bold text-cyan-800">{{ $avgMedicinesPerCategory }}</div>
                                            <div class="text-sm text-cyan-700">Avg per Category</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Create New Category Button -->
                        <a href="{{ route('admin.categories.create') }}" 
                           class="group inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-emerald-500 to-teal-600 text-white font-bold rounded-xl hover:from-emerald-600 hover:to-teal-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                            <i class="fas fa-plus-circle text-xl group-hover:rotate-180 transition-transform duration-500"></i>
                            Add New Category
                            <i class="fas fa-arrow-right ml-1 group-hover:translate-x-2 transition-transform"></i>
                        </a>
                    </div>
                    
                    <!-- Search and Filter -->
                    <div class="bg-gradient-to-r from-white to-teal-50 rounded-2xl shadow-xl border border-teal-100 p-6 slide-in-up" style="--slide-delay: 0.2s">
                        <form method="GET" action="{{ route('admin.categories.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-6">
                            <!-- Search -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-search mr-2 text-teal-500"></i>
                                    Search Categories
                                </label>
                                <div class="relative">
                                    <input type="text" name="search" value="{{ request('search') }}"
                                           class="w-full px-5 py-3 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all duration-300"
                                           placeholder="Search by name...">
                                    <div class="absolute right-4 top-3">
                                        <i class="fas fa-search text-gray-400"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Status Filter -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-filter mr-2 text-emerald-500"></i>
                                    Filter by Status
                                </label>
                                <div class="relative">
                                    <select name="status" 
                                            class="w-full px-5 py-3 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all duration-300 appearance-none">
                                        <option value="">All Status</option>
                                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    <div class="absolute right-4 top-3 pointer-events-none">
                                        <i class="fas fa-chevron-down text-gray-400"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Sort Options -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-sort mr-2 text-cyan-500"></i>
                                    Sort By
                                </label>
                                <div class="relative">
                                    <select name="sort" 
                                            class="w-full px-5 py-3 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all duration-300 appearance-none">
                                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name (A-Z)</option>
                                        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Name (Z-A)</option>
                                        <option value="medicines_desc" {{ request('sort') == 'medicines_desc' ? 'selected' : '' }}>Most Medicines</option>
                                        <option value="created_desc" {{ request('sort') == 'created_desc' || !request('sort') ? 'selected' : '' }}>Newest First</option>
                                        <option value="created_asc" {{ request('sort') == 'created_asc' ? 'selected' : '' }}>Oldest First</option>
                                    </select>
                                    <div class="absolute right-4 top-3 pointer-events-none">
                                        <i class="fas fa-chevron-down text-gray-400"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Items Per Page -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-list mr-2 text-gray-500"></i>
                                    Items per page
                                </label>
                                <div class="relative">
                                    <select name="per_page" 
                                            class="w-full px-5 py-3 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-gray-500 transition-all duration-300 appearance-none">
                                        <option value="10" {{ request('per_page') == '10' ? 'selected' : '' }}>10 items</option>
                                        <option value="25" {{ request('per_page') == '25' ? 'selected' : '' }}>25 items</option>
                                        <option value="50" {{ request('per_page') == '50' ? 'selected' : '' }}>50 items</option>
                                        <option value="100" {{ request('per_page') == '100' ? 'selected' : '' }}>100 items</option>
                                    </select>
                                    <div class="absolute right-4 top-3 pointer-events-none">
                                        <i class="fas fa-chevron-down text-gray-400"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Hidden submit button -->
                            <button type="submit" class="hidden">Filter</button>
                        </form>
                        
                        <!-- Quick Filter Buttons -->
                        <div class="mt-4 flex flex-wrap gap-2">
                            @if(request()->hasAny(['search', 'status', 'sort', 'per_page']))
                            <a href="{{ route('admin.categories.index') }}" 
                               class="px-4 py-2 bg-gradient-to-r from-gray-100 to-gray-200 text-gray-800 rounded-lg hover:from-gray-200 hover:to-gray-300 transition-all duration-300 flex items-center gap-2 text-sm">
                                <i class="fas fa-times"></i>
                                Clear Filters
                            </a>
                            @endif
                            <button type="button" onclick="document.querySelector('form').submit()" 
                                    class="px-4 py-2 bg-gradient-to-r from-teal-500 to-teal-600 text-white rounded-lg hover:from-teal-600 hover:to-teal-700 transition-all duration-300 flex items-center gap-2 text-sm">
                                <i class="fas fa-filter"></i>
                                Apply Filters
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Categories Section -->
        <section class="py-6">
            <div class="container mx-auto px-4">
                <!-- Main Table Card -->
                <div class="bg-gradient-to-b from-white to-gray-50 rounded-2xl shadow-xl overflow-hidden border border-gray-200 slide-in-left" style="--slide-delay: 0.3s">
                    <!-- Table Header -->
                    <div class="px-8 py-6 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                        <div class="flex flex-col md:flex-row md:items-center justify-between">
                            <div class="flex items-center gap-4 mb-4 md:mb-0">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-gray-500 to-gray-600 flex items-center justify-center">
                                    <i class="fas fa-table text-white"></i>
                                </div>
                                <div>
                                    <h2 class="text-xl font-bold text-gray-900">All Categories</h2>
                                    <p class="text-gray-600">List of all medicine categories</p>
                                </div>
                            </div>
                            
                            <!-- Table Actions -->
                            <div class="flex items-center gap-3">
                                <button onclick="printCategoriesTable()" 
                                        class="px-4 py-2 bg-gradient-to-r from-green-100 to-green-200 text-green-800 font-bold rounded-lg hover:from-green-200 hover:to-green-300 transition-all duration-300 flex items-center gap-2">
                                    <i class="fas fa-print"></i>
                                    Print
                                </button>
                                <a href="{{ route('admin.categories.index') }}" 
                                   class="px-4 py-2 bg-gradient-to-r from-teal-100 to-teal-200 text-teal-800 font-bold rounded-lg hover:from-teal-200 hover:to-teal-300 transition-all duration-300 flex items-center gap-2">
                                    <i class="fas fa-sync-alt"></i>
                                    Refresh
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Categories Grid/Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full categories-table">
                            <thead class="bg-gradient-to-r from-gray-100 to-gray-200">
                                <tr>
                                    <th class="px-8 py-4 text-left">
                                        <div class="flex items-center gap-3">
                                            <div class="w-3 h-3 bg-gradient-to-r from-emerald-500 to-emerald-600 rounded-full"></div>
                                            <span class="font-bold text-gray-700">CATEGORY</span>
                                        </div>
                                    </th>
                                    <th class="px-8 py-4 text-left">
                                        <div class="flex items-center gap-3">
                                            <div class="w-3 h-3 bg-gradient-to-r from-teal-500 to-teal-600 rounded-full"></div>
                                            <span class="font-bold text-gray-700">MEDICINES</span>
                                        </div>
                                    </th>
                                    <th class="px-8 py-4 text-left">
                                        <div class="flex items-center gap-3">
                                            <div class="w-3 h-3 bg-gradient-to-r from-cyan-500 to-cyan-600 rounded-full"></div>
                                            <span class="font-bold text-gray-700">SLUG</span>
                                        </div>
                                    </th>
                                    <th class="px-8 py-4 text-left">
                                        <div class="flex items-center gap-3">
                                            <div class="w-3 h-3 bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-full"></div>
                                            <span class="font-bold text-gray-700">STATUS</span>
                                        </div>
                                    </th>
                                    <th class="px-8 py-4 text-left">
                                        <div class="flex items-center gap-3">
                                            <div class="w-3 h-3 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full"></div>
                                            <span class="font-bold text-gray-700">CREATED</span>
                                        </div>
                                    </th>
                                    <th class="px-8 py-4 text-left">
                                        <div class="flex items-center gap-3">
                                            <div class="w-3 h-3 bg-gradient-to-r from-red-500 to-red-600 rounded-full"></div>
                                            <span class="font-bold text-gray-700">ACTIONS</span>
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($categories as $category)
                                <tr class="hover:bg-gradient-to-r hover:from-teal-50 hover:to-teal-100 transition-all duration-300 group">
                                    <!-- Category Column -->
                                    <td class="px-8 py-6">
                                        <div class="flex items-center gap-4">
                                            <!-- Image -->
                                            <div class="relative">
                                                @if($category->image)
                                                <div class="w-16 h-16 rounded-xl bg-gradient-to-r from-emerald-100 to-teal-100 border-2 border-white shadow-lg overflow-hidden">
                                                    <img src="{{ asset('storage/' . $category->image) }}" 
                                                         alt="{{ $category->name }}"
                                                         class="w-full h-full object-cover">
                                                </div>
                                                @else
                                                <div class="w-16 h-16 rounded-xl bg-gradient-to-r from-gray-100 to-gray-200 border-2 border-white shadow-lg flex items-center justify-center">
                                                    <i class="fas fa-tag text-gray-400 text-xl"></i>
                                                </div>
                                                @endif
                                                <div class="absolute -bottom-2 -right-2 w-8 h-8 rounded-full bg-gradient-to-r from-emerald-500 to-emerald-600 flex items-center justify-center">
                                                    <span class="text-white text-xs font-bold">C</span>
                                                </div>
                                            </div>
                                            
                                            <!-- Info -->
                                            <div class="flex-1">
                                                <div class="flex items-center gap-2 mb-1">
                                                    <h3 class="text-lg font-bold text-gray-900">{{ $category->name }}</h3>
                                                    @if($category->featured)
                                                    <span class="px-2 py-1 text-xs font-bold bg-gradient-to-r from-yellow-100 to-yellow-200 text-yellow-800 rounded-full">
                                                        <i class="fas fa-star mr-1"></i> Featured
                                                    </span>
                                                    @endif
                                                </div>
                                                @if($category->description)
                                                <p class="text-sm text-gray-600 line-clamp-2">{{ $category->description }}</p>
                                                @endif
                                                <div class="flex items-center text-xs text-gray-500 mt-2">
                                                    <i class="fas fa-hashtag mr-1 text-gray-400"></i>
                                                    <span>ID: {{ $category->id }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- Medicines Column -->
                                    <td class="px-8 py-6">
                                        <div class="flex items-center gap-4">
                                            <div class="relative">
                                                <div class="w-16 h-16 rounded-full bg-gradient-to-r from-teal-100 to-teal-200 flex items-center justify-center">
                                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-teal-500 to-teal-600 flex items-center justify-center">
                                                        <i class="fas fa-pills text-white"></i>
                                                    </div>
                                                </div>
                                                <div class="absolute -bottom-2 -right-2 px-2 py-1 bg-gradient-to-r from-teal-500 to-teal-600 text-white text-xs font-bold rounded-full">
                                                    {{ $category->active_medicines_count ?? 0 }}
                                                </div>
                                            </div>
                                            <div>
                                                <div class="text-2xl font-bold text-gray-900">{{ $category->active_medicines_count ?? 0 }}</div>
                                                <div class="text-sm text-gray-600">medicines</div>
                                                @if($category->active_medicines_count > 0)
                                                <a href="{{ route('admin.medicines.index') }}?category={{ $category->id }}" 
                                                   class="text-xs text-teal-600 hover:text-teal-800 mt-1 inline-flex items-center gap-1">
                                                    View all
                                                    <i class="fas fa-arrow-right text-xs"></i>
                                                </a>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- Slug Column -->
                                    <td class="px-8 py-6">
                                        <div class="p-4 bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl">
                                            <div class="font-mono text-sm text-gray-800 truncate">{{ $category->slug }}</div>
                                            <button onclick="copyToClipboard('{{ $category->slug }}')" 
                                                    class="mt-2 text-xs text-cyan-600 hover:text-cyan-800 flex items-center gap-1">
                                                <i class="fas fa-copy"></i>
                                                Copy slug
                                            </button>
                                        </div>
                                    </td>
                                    
                                    <!-- Status Column -->
                                    <td class="px-8 py-6">
                                        <div class="space-y-2">
                                            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full font-bold
                                                {{ $category->is_active ? 
                                                    'bg-gradient-to-r from-green-100 to-green-200 text-green-800 border border-green-200' : 
                                                    'bg-gradient-to-r from-red-100 to-red-200 text-red-800 border border-red-200' }}">
                                                <div class="w-2 h-2 rounded-full {{ $category->is_active ? 'bg-green-500' : 'bg-red-500' }}"></div>
                                                {{ $category->is_active ? 'Active' : 'Inactive' }}
                                            </div>
                                            @if($category->is_active)
                                            <div class="text-xs text-green-600 flex items-center">
                                                <i class="fas fa-eye mr-1"></i>
                                                <span>Visible to customers</span>
                                            </div>
                                            @else
                                            <div class="text-xs text-red-600 flex items-center">
                                                <i class="fas fa-eye-slash mr-1"></i>
                                                <span>Hidden from customers</span>
                                            </div>
                                            @endif
                                        </div>
                                    </td>
                                    
                                    <!-- Created Column -->
                                    <td class="px-8 py-6">
                                        <div class="space-y-2">
                                            <div class="flex items-center gap-2 text-gray-900">
                                                <i class="fas fa-calendar text-blue-500"></i>
                                                <span class="font-bold">{{ $category->created_at->format('M d, Y') }}</span>
                                            </div>
                                            <div class="text-xs text-gray-500 bg-gradient-to-r from-gray-50 to-gray-100 px-3 py-1 rounded-full">
                                                {{ $category->created_at->diffForHumans() }}
                                            </div>
                                            @if($category->updated_at->gt($category->created_at))
                                            <div class="text-xs text-gray-400 flex items-center">
                                                <i class="fas fa-history mr-1"></i>
                                                Updated {{ $category->updated_at->diffForHumans() }}
                                            </div>
                                            @endif
                                        </div>
                                    </td>
                                    
                                    <!-- Actions Column -->
                                    <td class="px-8 py-6">
                                        <div class="flex items-center gap-2">
                                            <!-- View Button -->
                                            <a href="{{ route('admin.categories.show', $category) }}" 
                                               class="p-3 bg-gradient-to-r from-blue-50 to-blue-100 text-blue-700 rounded-xl hover:from-blue-100 hover:to-blue-200 hover:text-blue-800 hover:shadow-md transition-all duration-300 group/action"
                                               data-tooltip="View Details">
                                                <i class="fas fa-eye group-hover/action:scale-110 transition-transform"></i>
                                            </a>
                                            
                                            <!-- Edit Button -->
                                            <a href="{{ route('admin.categories.edit', $category) }}" 
                                               class="p-3 bg-gradient-to-r from-green-50 to-green-100 text-green-700 rounded-xl hover:from-green-100 hover:to-green-200 hover:text-green-800 hover:shadow-md transition-all duration-300 group/action"
                                               data-tooltip="Edit Category">
                                                <i class="fas fa-edit group-hover/action:scale-110 transition-transform"></i>
                                            </a>
                                            
                                            <!-- Delete Button -->
                                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" 
                                                  onsubmit="return confirmDeleteCategory(this, '{{ $category->name }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="p-3 bg-gradient-to-r from-red-50 to-red-100 text-red-700 rounded-xl hover:from-red-100 hover:to-red-200 hover:text-red-800 hover:shadow-md transition-all duration-300 group/action"
                                                        data-tooltip="Delete Category">
                                                    <i class="fas fa-trash group-hover/action:scale-110 transition-transform"></i>
                                                </button>
                                            </form>
                                            
                                            <!-- Quick Actions Menu -->
                                            <div class="relative">
                                                <button onclick="toggleQuickMenu({{ $category->id }})" 
                                                        class="p-3 bg-gradient-to-r from-gray-50 to-gray-100 text-gray-700 rounded-xl hover:from-gray-100 hover:to-gray-200 hover:text-gray-800 hover:shadow-md transition-all duration-300 group/action"
                                                        data-tooltip="More Actions">
                                                    <i class="fas fa-ellipsis-h group-hover/action:scale-110 transition-transform"></i>
                                                </button>
                                                <div id="quickMenu-{{ $category->id }}" class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-2xl border border-gray-200 z-10 hidden">
                                                    <div class="py-1">
                                                        <!-- Toggle Status -->
                                                        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="block">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="is_active" value="{{ $category->is_active ? 0 : 1 }}">
                                                            <button type="submit" 
                                                                    class="w-full text-left px-4 py-3 text-sm hover:bg-gray-50 flex items-center gap-2">
                                                                <i class="fas fa-power-off {{ $category->is_active ? 'text-red-500' : 'text-green-500' }}"></i>
                                                                {{ $category->is_active ? 'Deactivate' : 'Activate' }} Category
                                                            </button>
                                                        </form>
                                                        
                                                        <!-- Duplicate -->
                                                        <a href="{{ route('admin.categories.create') }}?duplicate={{ $category->id }}" 
                                                           class="block px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 flex items-center gap-2">
                                                            <i class="fas fa-copy text-purple-500"></i>
                                                            Duplicate Category
                                                        </a>
                                                        
                                                        <!-- View Medicines -->
                                                        <a href="{{ route('admin.medicines.index') }}?category={{ $category->id }}" 
                                                           class="block px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 flex items-center gap-2">
                                                            <i class="fas fa-list text-blue-500"></i>
                                                            View Medicines
                                                        </a>
                                                        
                                                        <!-- Analytics -->
                                                        <button onclick="viewAnalytics({{ $category->id }})" 
                                                                class="w-full text-left px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 flex items-center gap-2">
                                                            <i class="fas fa-chart-line text-orange-500"></i>
                                                            View Analytics
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-8 py-12">
                                        <div class="text-center">
                                            <div class="w-32 h-32 mx-auto bg-gradient-to-r from-gray-200 to-gray-300 rounded-full flex items-center justify-center mb-6">
                                                <i class="fas fa-tags text-gray-400 text-5xl"></i>
                                            </div>
                                            <h3 class="text-2xl font-bold text-gray-600 mb-3">No Categories Found</h3>
                                            <p class="text-gray-500 mb-8 max-w-md mx-auto">Organize your medicines by creating categories. This helps customers find products easily.</p>
                                            <a href="{{ route('admin.categories.create') }}" 
                                               class="inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-emerald-500 to-teal-600 text-white font-bold rounded-xl hover:from-emerald-600 hover:to-teal-700 transition-all duration-300">
                                                <i class="fas fa-plus-circle"></i>
                                                Create Your First Category
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Table Footer -->
                    @if($categories->hasPages())
                    <div class="px-8 py-6 bg-gradient-to-r from-gray-50 to-gray-100 border-t border-gray-200">
                        <div class="flex flex-col md:flex-row items-center justify-between">
                            <div class="text-gray-700 mb-4 md:mb-0">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-info-circle text-teal-500"></i>
                                    <span class="font-bold">Showing {{ $categories->firstItem() }}-{{ $categories->lastItem() }} of {{ $categories->total() }} categories</span>
                                </div>
                                <div class="text-sm text-gray-600 mt-1">
                                    Page {{ $categories->currentPage() }} of {{ $categories->lastPage() }}
                                </div>
                            </div>
                            
                            <!-- Pagination -->
                            <div class="flex items-center gap-2">
                                @if($categories->onFirstPage())
                                <span class="px-4 py-2 bg-gradient-to-r from-gray-200 to-gray-300 text-gray-500 rounded-xl cursor-not-allowed">
                                    <i class="fas fa-chevron-left"></i>
                                </span>
                                @else
                                <a href="{{ $categories->previousPageUrl() }}" 
                                   class="px-4 py-2 bg-gradient-to-r from-teal-100 to-teal-200 text-teal-800 rounded-xl hover:from-teal-200 hover:to-teal-300 transition-all duration-300">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                                @endif
                                
                                @foreach($categories->getUrlRange(max(1, $categories->currentPage()-2), min($categories->lastPage(), $categories->currentPage()+2)) as $page => $url)
                                <a href="{{ $url }}" 
                                   class="px-4 py-2 rounded-xl font-bold transition-all duration-300 {{ $page == $categories->currentPage() ? 'bg-gradient-to-r from-emerald-500 to-teal-600 text-white shadow-lg' : 'bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 hover:from-gray-200 hover:to-gray-300' }}">
                                    {{ $page }}
                                </a>
                                @endforeach
                                
                                @if($categories->hasMorePages())
                                <a href="{{ $categories->nextPageUrl() }}" 
                                   class="px-4 py-2 bg-gradient-to-r from-teal-100 to-teal-200 text-teal-800 rounded-xl hover:from-teal-200 hover:to-teal-300 transition-all duration-300">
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
                </div>
            </div>
        </section>

        <!-- Statistics Section -->
        <section class="py-8">
            <div class="container mx-auto px-4">
                <div class="bg-gradient-to-b from-white to-blue-50 rounded-2xl shadow-xl overflow-hidden border border-blue-100 slide-in-right" style="--slide-delay: 0.4s">
                    <div class="px-8 py-6 bg-gradient-to-r from-blue-50 to-white border-b border-blue-200">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                <i class="fas fa-chart-bar text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-900">Category Statistics</h2>
                                <p class="text-gray-600">Overview of your medicine categories</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                            <!-- Most Medicines -->
                            @php
                                $mostMedicinesCategory = $categories->sortByDesc('active_medicines_count')->first();
                                $leastMedicinesCategory = $categories->where('active_medicines_count', '>', 0)->sortBy('active_medicines_count')->first();
                            @endphp
                            
                            <div class="bg-gradient-to-r from-purple-50 to-purple-100 p-6 rounded-xl">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-sm font-bold text-purple-800 mb-1">Most Medicines</div>
                                        <div class="text-lg font-bold text-purple-900 truncate">{{ $mostMedicinesCategory->name ?? 'N/A' }}</div>
                                        <div class="text-sm text-purple-700">{{ $mostMedicinesCategory->active_medicines_count ?? 0 }} medicines</div>
                                    </div>
                                    <div class="w-14 h-14 rounded-full bg-gradient-to-r from-purple-500 to-purple-600 flex items-center justify-center">
                                        <i class="fas fa-chart-line text-white text-xl"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Least Medicines -->
                            <div class="bg-gradient-to-r from-red-50 to-red-100 p-6 rounded-xl">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-sm font-bold text-red-800 mb-1">Least Medicines</div>
                                        <div class="text-lg font-bold text-red-900 truncate">{{ $leastMedicinesCategory->name ?? 'N/A' }}</div>
                                        <div class="text-sm text-red-700">{{ $leastMedicinesCategory->active_medicines_count ?? 0 }} medicines</div>
                                    </div>
                                    <div class="w-14 h-14 rounded-full bg-gradient-to-r from-red-500 to-red-600 flex items-center justify-center">
                                        <i class="fas fa-chart-line text-white text-xl"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Active/Inactive Ratio -->
                            <div class="bg-gradient-to-r from-green-50 to-green-100 p-6 rounded-xl">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-sm font-bold text-green-800 mb-1">Active Ratio</div>
                                        <div class="text-2xl font-bold text-green-900">{{ $totalCategories > 0 ? round(($activeCategories / $totalCategories) * 100) : 0 }}%</div>
                                        <div class="text-sm text-green-700">{{ $activeCategories }}/{{ $totalCategories }} active</div>
                                    </div>
                                    <div class="w-14 h-14 rounded-full bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center">
                                        <i class="fas fa-percentage text-white text-xl"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Average Medicines -->
                            <div class="bg-gradient-to-r from-cyan-50 to-cyan-100 p-6 rounded-xl">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-sm font-bold text-cyan-800 mb-1">Avg per Category</div>
                                        <div class="text-2xl font-bold text-cyan-900">{{ $avgMedicinesPerCategory }}</div>
                                        <div class="text-sm text-cyan-700">medicines average</div>
                                    </div>
                                    <div class="w-14 h-14 rounded-full bg-gradient-to-r from-cyan-500 to-cyan-600 flex items-center justify-center">
                                        <i class="fas fa-balance-scale text-white text-xl"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Distribution Chart -->
                        <div class="mt-8 p-6 bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl">
                            <div class="flex items-start">
                                <i class="fas fa-chart-pie text-gray-600 text-2xl mr-4 mt-1"></i>
                                <div class="flex-1">
                                    <h4 class="font-bold text-gray-800 mb-4">Category Distribution</h4>
                                    <div class="space-y-3">
                                        @foreach($categories->take(5) as $category)
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                @if($category->image)
                                                <div class="w-8 h-8 rounded-full bg-cover bg-center" style="background-image: url('{{ asset('storage/' . $category->image) }}')"></div>
                                                @else
                                                <div class="w-8 h-8 rounded-full bg-gradient-to-r from-gray-200 to-gray-300 flex items-center justify-center">
                                                    <i class="fas fa-tag text-gray-400 text-xs"></i>
                                                </div>
                                                @endif
                                                <span class="text-sm font-medium text-gray-700">{{ $category->name }}</span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <div class="w-32 h-2 bg-gray-200 rounded-full overflow-hidden">
                                                    <div class="h-full bg-gradient-to-r from-teal-500 to-teal-600 rounded-full" 
                                                         style="width: {{ $totalMedicines > 0 ? ($category->active_medicines_count / $totalMedicines * 100) : 0 }}%"></div>
                                                </div>
                                                <span class="text-xs font-bold text-gray-700">{{ $category->active_medicines_count }}</span>
                                            </div>
                                        </div>
                                        @endforeach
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
    
    /* Tooltip */
    [data-tooltip] {
        position: relative;
    }
    
    [data-tooltip]:hover::before {
        content: attr(data-tooltip);
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%);
        background: linear-gradient(to right, #10b981, #0d9488);
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
        z-index: 1000;
        margin-bottom: 8px;
    }
    
    [data-tooltip]:hover::after {
        content: '';
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%);
        border: 6px solid transparent;
        border-top-color: #10b981;
        margin-bottom: 2px;
    }
    
    /* Line clamp for description */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    /* Custom scrollbar */
    .categories-table {
        min-width: 1200px;
    }
    
    .overflow-x-auto {
        scrollbar-width: thin;
        scrollbar-color: #0d9488 #e5e7eb;
    }
    
    .overflow-x-auto::-webkit-scrollbar {
        height: 8px;
    }
    
    .overflow-x-auto::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }
    
    .overflow-x-auto::-webkit-scrollbar-thumb {
        background: linear-gradient(to right, #10b981, #0d9488);
        border-radius: 4px;
    }
    
    .overflow-x-auto::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(to right, #0d9488, #0f766e);
    }
</style>

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-submit form when filters change
        document.querySelectorAll('select[name="status"], select[name="sort"], select[name="per_page"]').forEach(select => {
            select.addEventListener('change', function() {
                this.form.submit();
            });
        });
        
        // Print functionality
        window.printCategoriesTable = function() {
            const printWindow = window.open('', '', 'height=600,width=800');
            printWindow.document.write('<html><head><title>Categories Report</title>');
            printWindow.document.write('<style>');
            printWindow.document.write(`
                body { font-family: Arial, sans-serif; padding: 20px; }
                h1 { color: #333; text-align: center; margin-bottom: 30px; }
                table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                th { background-color: #f8f9fa; padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; }
                td { padding: 10px; border-bottom: 1px solid #dee2e6; }
                .badge { background-color: #e9ecef; padding: 3px 8px; border-radius: 12px; font-size: 12px; }
                .stat { display: flex; justify-content: space-between; margin-bottom: 20px; }
                .stat-item { flex: 1; text-align: center; padding: 15px; background: #f8f9fa; margin: 0 10px; border-radius: 8px; }
            `);
            printWindow.document.write('</style></head><body>');
            
            printWindow.document.write('<h1>Medicine Categories Report</h1>');
            printWindow.document.write('<p>Generated on: ' + new Date().toLocaleDateString() + ' ' + new Date().toLocaleTimeString() + '</p>');
            
            // Statistics
            printWindow.document.write('<div class="stat">');
            printWindow.document.write('<div class="stat-item"><h3>Total Categories</h3><p>' + {{ $totalCategories }} + '</p></div>');
            printWindow.document.write('<div class="stat-item"><h3>Active Categories</h3><p>' + {{ $activeCategories }} + '</p></div>');
            printWindow.document.write('<div class="stat-item"><h3>Total Medicines</h3><p>' + {{ $totalMedicines }} + '</p></div>');
            printWindow.document.write('</div>');
            
            // Table
            printWindow.document.write('<table>');
            printWindow.document.write('<tr><th>Name</th><th>Medicines</th><th>Status</th><th>Created</th></tr>');
            
            document.querySelectorAll('tbody tr').forEach(row => {
                if (row.style.display !== 'none') {
                    const name = row.querySelector('h3').textContent;
                    const medicines = row.querySelector('.text-2xl.font-bold.text-gray-900').textContent;
                    const status = row.querySelector('.inline-flex.items-center.gap-2').textContent.trim();
                    const created = row.querySelector('.font-bold').textContent;
                    
                    printWindow.document.write(`<tr>
                        <td>${name}</td>
                        <td>${medicines}</td>
                        <td>${status}</td>
                        <td>${created}</td>
                    </tr>`);
                }
            });
            
            printWindow.document.write('</table>');
            printWindow.document.write('</body></html>');
            printWindow.document.close();
            printWindow.focus();
            setTimeout(() => {
                printWindow.print();
                printWindow.close();
            }, 500);
        };
        
        // Copy slug to clipboard
        window.copyToClipboard = function(text) {
            navigator.clipboard.writeText(text).then(() => {
                showNotification('Slug copied to clipboard!', 'success');
            });
        };
        
        // Toggle quick action menu
        window.toggleQuickMenu = function(categoryId) {
            const menu = document.getElementById(`quickMenu-${categoryId}`);
            const isVisible = !menu.classList.contains('hidden');
            
            // Hide all other menus
            document.querySelectorAll('[id^="quickMenu-"]').forEach(m => {
                m.classList.add('hidden');
            });
            
            // Toggle current menu
            if (isVisible) {
                menu.classList.add('hidden');
            } else {
                menu.classList.remove('hidden');
            }
            
            // Close menu when clicking outside
            setTimeout(() => {
                document.addEventListener('click', function closeMenu(e) {
                    if (!menu.contains(e.target) && !e.target.closest(`[onclick="toggleQuickMenu(${categoryId})"]`)) {
                        menu.classList.add('hidden');
                        document.removeEventListener('click', closeMenu);
                    }
                });
            }, 10);
        };
        
        // View analytics
        window.viewAnalytics = function(categoryId) {
            Swal.fire({
                title: 'Category Analytics',
                html: `<div class="text-left">
                    <p class="text-gray-600 mb-4">Loading analytics data...</p>
                </div>`,
                showConfirmButton: false,
                showCancelButton: true,
                cancelButtonText: 'Close'
            });
        };
        
        // Confirm delete category
        window.confirmDeleteCategory = function(form, categoryName) {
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
                    form.submit();
                }
            });
            
            return false;
        };
        
        // Show notification
        function showNotification(message, type) {
            const colors = {
                success: 'bg-gradient-to-r from-green-500 to-green-600',
                error: 'bg-gradient-to-r from-red-500 to-red-600',
                info: 'bg-gradient-to-r from-blue-500 to-blue-600',
                warning: 'bg-gradient-to-r from-yellow-500 to-yellow-600'
            };
            
            const icon = {
                success: 'fa-check-circle',
                error: 'fa-exclamation-circle',
                info: 'fa-info-circle',
                warning: 'fa-exclamation-triangle'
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
        
        // Add animation to table rows
        document.querySelectorAll('tbody tr').forEach((row, index) => {
            row.style.animationDelay = `${index * 0.05}s`;
            row.classList.add('fade-in-up');
        });
        
        // Add CSS for fade animations
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            .fade-in-up {
                animation: fadeInUp 0.5s ease-out forwards;
                opacity: 0;
            }
        `;
        document.head.appendChild(style);
    });
</script>

<!-- SweetAlert2 for modals -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection