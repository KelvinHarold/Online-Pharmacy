@extends('layouts.admin')

@section('title', 'Medicines Management')
@section('page-title', 'Medicines Management')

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
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                        <div class="flex items-center gap-4">
                            <div class="relative">
                                <div class="w-16 h-16 rounded-2xl bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg">
                                    <i class="fas fa-pills text-white text-2xl"></i>
                                </div>
                                <div class="absolute -top-2 -right-2 w-8 h-8 bg-gradient-to-r from-green-500 to-teal-600 rounded-full flex items-center justify-center text-white text-xs font-bold shadow-lg">
                                    {{ App\Models\Medicine::count() }}
                                </div>
                            </div>
                            <div>
                                <h1 class="text-3xl md:text-4xl font-bold text-gray-900">Medicines Management</h1>
                                <p class="text-gray-600 mt-2">Manage all medicines in your pharmacy inventory</p>
                            </div>
                        </div>
                        <a href="{{ route('admin.medicines.create') }}" 
                           class="group relative overflow-hidden px-8 py-4 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-bold rounded-xl hover:from-blue-600 hover:to-indigo-700 transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:-translate-y-1">
                            <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-1000"></div>
                            <i class="fas fa-plus-circle mr-2 group-hover:rotate-180 transition-transform duration-500"></i>
                            Add New Medicine
                            <i class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stock Summary Cards -->
        <section class="mb-8">
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Total Medicines -->
                    <div class="bg-gradient-to-br from-white to-blue-50 rounded-2xl shadow-lg overflow-hidden border border-blue-100 transform hover:-translate-y-2 transition-all duration-300 slide-in-left" style="--slide-delay: 0.2s">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                    <i class="fas fa-boxes text-white text-xl"></i>
                                </div>
                                <div class="text-right">
                                    <span class="text-3xl font-bold text-blue-700">{{ App\Models\Medicine::count() }}</span>
                                </div>
                            </div>
                            <p class="text-sm font-medium text-gray-700">Total Medicines</p>
                            <p class="text-xs text-gray-500 mt-1">All medicines in inventory</p>
                        </div>
                        <div class="h-1 bg-gradient-to-r from-blue-500 to-blue-600"></div>
                    </div>
                    
                    <!-- In Stock -->
                    <div class="bg-gradient-to-br from-white to-green-50 rounded-2xl shadow-lg overflow-hidden border border-green-100 transform hover:-translate-y-2 transition-all duration-300 slide-in-left" style="--slide-delay: 0.3s">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-green-500 to-teal-600 flex items-center justify-center">
                                    <i class="fas fa-check-circle text-white text-xl"></i>
                                </div>
                                <div class="text-right">
                                    <span class="text-3xl font-bold text-green-700">{{ App\Models\Medicine::where('stock_quantity', '>', 0)->count() }}</span>
                                </div>
                            </div>
                            <p class="text-sm font-medium text-gray-700">In Stock</p>
                            <p class="text-xs text-gray-500 mt-1">Available for sale</p>
                        </div>
                        <div class="h-1 bg-gradient-to-r from-green-500 to-teal-600"></div>
                    </div>
                    
                    <!-- Low Stock -->
                    <div class="bg-gradient-to-br from-white to-yellow-50 rounded-2xl shadow-lg overflow-hidden border border-yellow-100 transform hover:-translate-y-2 transition-all duration-300 slide-in-left" style="--slide-delay: 0.4s">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-yellow-500 to-orange-600 flex items-center justify-center">
                                    <i class="fas fa-exclamation-triangle text-white text-xl"></i>
                                </div>
                                <div class="text-right">
                                    <span class="text-3xl font-bold text-yellow-700">{{ App\Models\Medicine::whereColumn('stock_quantity', '<=', 'minimum_stock')->where('stock_quantity', '>', 0)->count() }}</span>
                                </div>
                            </div>
                            <p class="text-sm font-medium text-gray-700">Low Stock</p>
                            <p class="text-xs text-gray-500 mt-1">Need reorder attention</p>
                        </div>
                        <div class="h-1 bg-gradient-to-r from-yellow-500 to-orange-600"></div>
                    </div>
                    
                    <!-- Out of Stock -->
                    <div class="bg-gradient-to-br from-white to-red-50 rounded-2xl shadow-lg overflow-hidden border border-red-100 transform hover:-translate-y-2 transition-all duration-300 slide-in-left" style="--slide-delay: 0.5s">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-red-500 to-pink-600 flex items-center justify-center">
                                    <i class="fas fa-times-circle text-white text-xl"></i>
                                </div>
                                <div class="text-right">
                                    <span class="text-3xl font-bold text-red-700">{{ App\Models\Medicine::where('stock_quantity', 0)->count() }}</span>
                                </div>
                            </div>
                            <p class="text-sm font-medium text-gray-700">Out of Stock</p>
                            <p class="text-xs text-gray-500 mt-1">Need immediate restock</p>
                        </div>
                        <div class="h-1 bg-gradient-to-r from-red-500 to-pink-600"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Content -->
        <section>
            <div class="container mx-auto px-4">
                <!-- Search and Filter Card -->
                <div class="bg-gradient-to-b from-white to-gray-50 rounded-2xl shadow-xl overflow-hidden border border-gray-200 mb-8 slide-in-up" style="--slide-delay: 0.6s">
                    <div class="px-8 py-6 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                <i class="fas fa-search text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-lg font-bold text-gray-900">Search & Filter</h2>
                                <p class="text-gray-600">Find medicines quickly</p>
                            </div>
                        </div>
                    </div>
                    
                    <form action="{{ route('admin.medicines.index') }}" method="GET" class="p-8">
                        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 mb-6">
                            <!-- Search Input -->
                            <div class="lg:col-span-2">
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-search mr-2 text-blue-500"></i>
                                    Search Medicines
                                </label>
                                <div class="relative">
                                    <input type="text" name="search" value="{{ request('search') }}" 
                                           placeholder="Search by name, generic name, manufacturer..."
                                           class="w-full px-5 py-3 pl-12 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300">
                                    <div class="absolute left-4 top-3">
                                        <i class="fas fa-search text-gray-400"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Category Filter -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-tags mr-2 text-indigo-500"></i>
                                    Category
                                </label>
                                <select name="category" 
                                        class="w-full px-5 py-3 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-300 appearance-none">
                                    <option value="">All Categories</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <!-- Status Filter -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-toggle-on mr-2 text-green-500"></i>
                                    Status
                                </label>
                                <select name="status" 
                                        class="w-full px-5 py-3 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-300 appearance-none">
                                    <option value="">All Status</option>
                                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                            
                            <!-- Stock Filter -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-boxes mr-2 text-orange-500"></i>
                                    Stock
                                </label>
                                <select name="stock" 
                                        class="w-full px-5 py-3 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all duration-300 appearance-none">
                                    <option value="">All Stock</option>
                                    <option value="in_stock" {{ request('stock') == 'in_stock' ? 'selected' : '' }}>In Stock</option>
                                    <option value="out_of_stock" {{ request('stock') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                                    <option value="low_stock" {{ request('stock') == 'low_stock' ? 'selected' : '' }}>Low Stock</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                            <div class="flex gap-3">
                                <button type="submit"
                                        class="group px-8 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-bold rounded-xl hover:from-blue-600 hover:to-indigo-700 transition-all duration-300 shadow-lg transform hover:-translate-y-1">
                                    <i class="fas fa-filter mr-2 group-hover:rotate-90 transition-transform"></i>
                                    Apply Filters
                                </button>
                                <a href="{{ route('admin.medicines.index') }}" 
                                   class="px-8 py-3 border-2 border-gray-300 text-gray-700 font-bold rounded-xl hover:bg-gray-50 hover:border-gray-400 transition-all duration-300 transform hover:-translate-y-1">
                                    <i class="fas fa-redo mr-2"></i>
                                    Reset Filters
                                </a>
                            </div>
                            
                            <div class="px-4 py-2 bg-gradient-to-r from-gray-100 to-gray-200 text-gray-800 font-bold rounded-full">
                                <i class="fas fa-hashtag mr-2"></i>
                                {{ $medicines->total() }} medicines found
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Medicines Table Card -->
                @if($medicines->count() > 0)
                    <div class="bg-gradient-to-b from-white to-blue-50 rounded-2xl shadow-xl overflow-hidden border border-blue-100 slide-in-up" style="--slide-delay: 0.7s">
                        <div class="px-8 py-6 bg-gradient-to-r from-blue-50 to-white border-b border-blue-200">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                    <i class="fas fa-list text-white"></i>
                                </div>
                                <div>
                                    <h2 class="text-lg font-bold text-gray-900">Medicines List</h2>
                                    <p class="text-gray-600">Showing {{ $medicines->firstItem() }}-{{ $medicines->lastItem() }} of {{ $medicines->total() }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="bg-gradient-to-r from-blue-50 to-indigo-50">
                                        <th class="px-8 py-4 text-left">
                                            <div class="flex items-center text-sm font-bold text-gray-700 uppercase">
                                                <i class="fas fa-hashtag mr-2 text-blue-600"></i>
                                                ID
                                            </div>
                                        </th>
                                        <th class="px-8 py-4 text-left">
                                            <div class="flex items-center text-sm font-bold text-gray-700 uppercase">
                                                <i class="fas fa-image mr-2 text-purple-600"></i>
                                                Image
                                            </div>
                                        </th>
                                        <th class="px-8 py-4 text-left">
                                            <div class="flex items-center text-sm font-bold text-gray-700 uppercase">
                                                <i class="fas fa-pills mr-2 text-indigo-600"></i>
                                                Medicine
                                            </div>
                                        </th>
                                        <th class="px-8 py-4 text-left">
                                            <div class="flex items-center text-sm font-bold text-gray-700 uppercase">
                                                <i class="fas fa-tags mr-2 text-green-600"></i>
                                                Category
                                            </div>
                                        </th>
                                        <th class="px-8 py-4 text-left">
                                            <div class="flex items-center text-sm font-bold text-gray-700 uppercase">
                                                <i class="fas fa-money-bill-wave mr-2 text-yellow-600"></i>
                                                Price
                                            </div>
                                        </th>
                                        <th class="px-8 py-4 text-left">
                                            <div class="flex items-center text-sm font-bold text-gray-700 uppercase">
                                                <i class="fas fa-boxes mr-2 text-orange-600"></i>
                                                Stock
                                            </div>
                                        </th>
                                        <th class="px-8 py-4 text-left">
                                            <div class="flex items-center text-sm font-bold text-gray-700 uppercase">
                                                <i class="fas fa-toggle-on mr-2 text-teal-600"></i>
                                                Status
                                            </div>
                                        </th>
                                        <th class="px-8 py-4 text-left">
                                            <div class="flex items-center text-sm font-bold text-gray-700 uppercase">
                                                <i class="fas fa-cogs mr-2 text-gray-600"></i>
                                                Actions
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($medicines as $medicine)
                                    <tr class="group hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-white transition-all duration-300">
                                        <td class="px-8 py-6">
                                            <div class="flex items-center">
                                                <div class="w-10 h-10 rounded-xl bg-gradient-to-r from-gray-100 to-gray-200 flex items-center justify-center mr-3">
                                                    <span class="font-bold text-gray-700">#{{ $medicine->id }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <div class="relative group/image">
                                                @if($medicine->image)
                                                    <img src="{{ asset('storage/' . $medicine->image) }}" 
                                                         alt="{{ $medicine->name }}"
                                                         class="w-14 h-14 object-cover rounded-xl border-2 border-white shadow-lg transform group-hover/image:scale-110 transition-transform duration-300">
                                                @else
                                                    <div class="w-14 h-14 rounded-xl bg-gradient-to-r from-gray-100 to-gray-200 border-2 border-white shadow-lg flex items-center justify-center transform group-hover/image:scale-110 transition-transform duration-300">
                                                        <i class="fas fa-pills text-gray-400 text-xl"></i>
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <div class="space-y-1">
                                                <div class="font-bold text-gray-900 group-hover:text-blue-700 transition-colors">{{ $medicine->name }}</div>
                                                @if($medicine->generic_name)
                                                    <div class="text-sm text-gray-600">
                                                        <i class="fas fa-flask mr-1 text-purple-500"></i>
                                                        {{ $medicine->generic_name }}
                                                    </div>
                                                @endif
                                                @if($medicine->manufacturer)
                                                    <div class="text-xs text-gray-500">
                                                        <i class="fas fa-industry mr-1 text-green-500"></i>
                                                        {{ $medicine->manufacturer }}
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800">
                                                <i class="fas fa-tag mr-2"></i>
                                                {{ $medicine->category->name }}
                                            </span>
                                        </td>
                                        <td class="px-8 py-6">
                                            <div class="font-bold text-xl text-blue-600 bg-gradient-to-r from-blue-50 to-blue-100 py-2 px-4 rounded-xl inline-block">
                                                {{ $medicine->formatted_price }}
                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <div class="space-y-2">
                                                <div class="flex items-center">
                                                    <div class="w-32 bg-gray-200 rounded-full h-2">
                                                        @php
                                                            $stockPercentage = $medicine->minimum_stock > 0 ? 
                                                                min(100, ($medicine->stock_quantity / $medicine->minimum_stock) * 100) : 
                                                                ($medicine->stock_quantity > 0 ? 100 : 0);
                                                            $bgColor = $medicine->stock_quantity <= 0 ? 'bg-gradient-to-r from-red-500 to-pink-600' :
                                                                      ($medicine->isLowStock() ? 'bg-gradient-to-r from-yellow-500 to-orange-600' : 'bg-gradient-to-r from-green-500 to-teal-600');
                                                        @endphp
                                                        <div class="h-2 rounded-full {{ $bgColor }}" 
                                                             style="width: {{ $stockPercentage }}%"></div>
                                                    </div>
                                                    <span class="ml-3 font-bold {{ $medicine->stock_quantity <= 0 ? 'text-red-600' : ($medicine->isLowStock() ? 'text-yellow-600' : 'text-green-600') }}">
                                                        {{ $medicine->stock_quantity }}
                                                    </span>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    @if($medicine->isLowStock() && $medicine->stock_quantity > 0)
                                                        <span class="text-xs font-bold px-2 py-1 rounded-full bg-gradient-to-r from-yellow-100 to-yellow-200 text-yellow-800">
                                                            <i class="fas fa-exclamation-triangle mr-1"></i>Low
                                                        </span>
                                                    @endif
                                                    @if($medicine->requires_prescription)
                                                        <span class="text-xs font-bold px-2 py-1 rounded-full bg-gradient-to-r from-purple-100 to-purple-200 text-purple-800">
                                                            <i class="fas fa-prescription mr-1"></i>Rx Required
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            @if($medicine->is_active)
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-gradient-to-r from-green-100 to-green-200 text-green-800">
                                                    <i class="fas fa-check-circle mr-2"></i>
                                                    Active
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-gradient-to-r from-red-100 to-red-200 text-red-800">
                                                    <i class="fas fa-times-circle mr-2"></i>
                                                    Inactive
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-8 py-6">
                                            <div class="flex items-center gap-2">
                                                <!-- View Button -->
                                                <a href="{{ route('admin.medicines.show', $medicine) }}" 
                                                   class="group relative p-3 rounded-xl bg-gradient-to-r from-blue-50 to-blue-100 text-blue-600 hover:from-blue-100 hover:to-blue-200 transition-all duration-300 transform hover:scale-110 hover:-translate-y-1"
                                                   data-tooltip="View Details">
                                                    <i class="fas fa-eye"></i>
                                                    <span class="tooltip-text">View Details</span>
                                                </a>
                                                
                                                <!-- Edit Button -->
                                                <a href="{{ route('admin.medicines.edit', $medicine) }}" 
                                                   class="group relative p-3 rounded-xl bg-gradient-to-r from-green-50 to-green-100 text-green-600 hover:from-green-100 hover:to-green-200 transition-all duration-300 transform hover:scale-110 hover:-translate-y-1"
                                                   data-tooltip="Edit">
                                                    <i class="fas fa-edit"></i>
                                                    <span class="tooltip-text">Edit</span>
                                                </a>
                                                
                                                <!-- Delete Button -->
                                                <form action="{{ route('admin.medicines.destroy', $medicine) }}" method="POST" 
                                                      class="inline delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" 
                                                            class="group relative p-3 rounded-xl bg-gradient-to-r from-red-50 to-red-100 text-red-600 hover:from-red-100 hover:to-red-200 transition-all duration-300 transform hover:scale-110 hover:-translate-y-1 delete-btn"
                                                            data-tooltip="Delete"
                                                            data-name="{{ $medicine->name }}">
                                                        <i class="fas fa-trash"></i>
                                                        <span class="tooltip-text">Delete</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        @if($medicines->hasPages())
                        <div class="px-8 py-6 border-t border-blue-200">
                            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                                <div class="text-sm text-gray-600">
                                    <i class="fas fa-info-circle mr-2 text-blue-500"></i>
                                    Showing {{ $medicines->firstItem() }}-{{ $medicines->lastItem() }} of {{ $medicines->total() }} medicines
                                </div>
                                <div class="flex items-center gap-2">
                                    {{ $medicines->links('vendor.pagination.custom') }}
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="bg-gradient-to-b from-white to-blue-50 rounded-2xl shadow-xl overflow-hidden border border-blue-100 text-center py-16 slide-in-up" style="--slide-delay: 0.7s">
                        <div class="max-w-md mx-auto">
                            <div class="w-24 h-24 mx-auto mb-6 rounded-2xl bg-gradient-to-r from-blue-100 to-blue-200 flex items-center justify-center">
                                <i class="fas fa-pills text-blue-600 text-4xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-3">No Medicines Found</h3>
                            <p class="text-gray-600 mb-8">Start building your pharmacy inventory by adding your first medicine</p>
                            <a href="{{ route('admin.medicines.create') }}" 
                               class="group inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-bold rounded-xl hover:from-blue-600 hover:to-indigo-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                                <i class="fas fa-plus-circle text-xl group-hover:rotate-180 transition-transform duration-500"></i>
                                Add Your First Medicine
                                <i class="fas fa-arrow-right group-hover:translate-x-2 transition-transform"></i>
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>

<!-- Font Awesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Custom Pagination View -->
@if(!view()->exists('vendor.pagination.custom'))
<div class="hidden">
    This is a placeholder for custom pagination. Create resources/views/vendor/pagination/custom.blade.php for custom styling.
</div>
@endif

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
    
    /* Tooltip styling */
    [data-tooltip] {
        position: relative;
    }
    
    .tooltip-text {
        position: absolute;
        bottom: 125%;
        left: 50%;
        transform: translateX(-50%);
        background: linear-gradient(to right, #1e3a8a, #1e40af);
        color: white;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 500;
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        z-index: 1000;
    }
    
    .tooltip-text::after {
        content: '';
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        border-width: 6px;
        border-style: solid;
        border-color: #1e3a8a transparent transparent transparent;
    }
    
    [data-tooltip]:hover .tooltip-text {
        opacity: 1;
        visibility: visible;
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
        // Delete confirmation with SweetAlert
        const deleteButtons = document.querySelectorAll('.delete-btn');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('.delete-form');
                const medicineName = this.getAttribute('data-name');
                
                Swal.fire({
                    title: 'Are you sure?',
                    html: `You are about to delete <strong>${medicineName}</strong>. This action cannot be undone.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel',
                    background: 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                    color: 'white',
                    backdrop: 'rgba(0,0,0,0.5)'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
        
        // Real-time stock status updates
        function updateStockBadges() {
            const stockCells = document.querySelectorAll('td:nth-child(6)');
            stockCells.forEach(cell => {
                const stockText = cell.querySelector('.font-bold');
                if (stockText) {
                    const stockValue = parseInt(stockText.textContent);
                    const lowStockBadge = cell.querySelector('.bg-yellow-100');
                    
                    if (stockValue <= 0) {
                        stockText.classList.remove('text-green-600', 'text-yellow-600');
                        stockText.classList.add('text-red-600');
                    } else if (lowStockBadge && stockValue > 0) {
                        stockText.classList.remove('text-green-600', 'text-red-600');
                        stockText.classList.add('text-yellow-600');
                    }
                }
            });
        }
        
        updateStockBadges();
        
        // Search input focus effect
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput) {
            searchInput.addEventListener('focus', function() {
                this.parentElement.classList.add('ring-2', 'ring-blue-500');
            });
            
            searchInput.addEventListener('blur', function() {
                this.parentElement.classList.remove('ring-2', 'ring-blue-500');
            });
        }
        
        // Filter select styling
        const selectElements = document.querySelectorAll('select');
        selectElements.forEach(select => {
            select.addEventListener('change', function() {
                if (this.value) {
                    this.classList.add('border-blue-500');
                } else {
                    this.classList.remove('border-blue-500');
                }
            });
            
            // Set initial state
            if (select.value) {
                select.classList.add('border-blue-500');
            }
        });
        
        // Table row click effects
        const tableRows = document.querySelectorAll('tbody tr');
        tableRows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.classList.add('shadow-lg');
            });
            
            row.addEventListener('mouseleave', function() {
                this.classList.remove('shadow-lg');
            });
            
            // Make entire row clickable for view action
            row.addEventListener('click', function(e) {
                // Don't trigger if clicking on action buttons
                if (!e.target.closest('a') && !e.target.closest('button') && !e.target.closest('form')) {
                    const viewLink = this.querySelector('a[href*="show"]');
                    if (viewLink) {
                        window.location.href = viewLink.href;
                    }
                }
            });
        });
        
        // Loading animation for filter buttons
        const filterButtons = document.querySelectorAll('button[type="submit"], a[href*="index"]');
        filterButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                if (this.type === 'submit') {
                    const originalText = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Loading...';
                    this.disabled = true;
                    
                    setTimeout(() => {
                        this.innerHTML = originalText;
                        this.disabled = false;
                    }, 2000);
                }
            });
        });
        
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
        
        // Stock level warnings
        function checkStockWarnings() {
            const stockProgressBars = document.querySelectorAll('.h-2 > div');
            stockProgressBars.forEach(bar => {
                const width = parseInt(bar.style.width);
                if (width <= 25) {
                    bar.classList.add('animate-pulse');
                }
            });
        }
        
        checkStockWarnings();
        
        // Add keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + F for search focus
            if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
                e.preventDefault();
                const searchInput = document.querySelector('input[name="search"]');
                if (searchInput) {
                    searchInput.focus();
                }
            }
            
            // Ctrl/Cmd + N for new medicine
            if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
                e.preventDefault();
                const newBtn = document.querySelector('a[href*="create"]');
                if (newBtn) {
                    window.location.href = newBtn.href;
                }
            }
        });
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