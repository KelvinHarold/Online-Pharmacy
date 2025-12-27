@extends('layouts.admin')

@section('title', 'Edit Medicine')
@section('page-title', 'Edit Medicine')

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
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center">
                                <i class="fas fa-pills text-white text-xl"></i>
                            </div>
                            <div>
                                <h1 class="text-3xl md:text-4xl font-bold text-gray-900">Edit Medicine</h1>
                                <p class="text-gray-600 mt-2">Update medicine information and inventory details</p>
                                <div class="flex items-center gap-3 mt-2">
                                    <span class="px-3 py-1 bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800 rounded-full text-sm font-medium">
                                        <i class="fas fa-hashtag mr-1"></i>ID: {{ $medicine->id }}
                                    </span>
                                    @if($medicine->is_active)
                                        <span class="px-3 py-1 bg-gradient-to-r from-green-100 to-green-200 text-green-800 rounded-full text-sm font-medium">
                                            <i class="fas fa-check-circle mr-1"></i>Active
                                        </span>
                                    @else
                                        <span class="px-3 py-1 bg-gradient-to-r from-red-100 to-red-200 text-red-800 rounded-full text-sm font-medium">
                                            <i class="fas fa-times-circle mr-1"></i>Inactive
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('admin.medicines.show', $medicine) }}" 
                           class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 font-bold rounded-xl hover:from-gray-200 hover:to-gray-300 transition-all duration-300 transform hover:-translate-y-1 shadow-lg">
                            <i class="fas fa-arrow-left"></i>
                            Back to Details
                        </a>
                    </div>
                    
                    <!-- Progress Steps -->
                    <div class="flex items-center justify-center max-w-2xl mx-auto mb-8 slide-in-up" style="--slide-delay: 0.2s">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 text-white flex items-center justify-center">
                                <span class="font-bold">1</span>
                            </div>
                            <div class="ml-3">
                                <div class="text-sm font-bold text-blue-600">Basic Info</div>
                                <div class="text-xs text-gray-500">Medicine details</div>
                            </div>
                        </div>
                        
                        <div class="w-16 h-1 bg-gradient-to-r from-blue-600 to-indigo-600 mx-4 rounded-full"></div>
                        
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-indigo-500 to-indigo-600 text-white flex items-center justify-center">
                                <span class="font-bold">2</span>
                            </div>
                            <div class="ml-3">
                                <div class="text-sm font-bold text-indigo-600">Pricing & Stock</div>
                                <div class="text-xs text-gray-500">Inventory details</div>
                            </div>
                        </div>
                        
                        <div class="w-16 h-1 bg-gradient-to-r from-indigo-600 to-purple-600 mx-4 rounded-full"></div>
                        
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-purple-500 to-purple-600 text-white flex items-center justify-center">
                                <span class="font-bold">3</span>
                            </div>
                            <div class="ml-3">
                                <div class="text-sm font-bold text-purple-600">Medical Info</div>
                                <div class="text-xs text-gray-500">Usage & safety</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Form -->
        <section class="py-6">
            <div class="container mx-auto px-4">
                <form action="{{ route('admin.medicines.update', $medicine) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="max-w-4xl mx-auto space-y-8">
                        <!-- Basic Information Card -->
                        <div class="bg-gradient-to-b from-white to-blue-50 rounded-2xl shadow-xl overflow-hidden border border-blue-100 slide-in-left" style="--slide-delay: 0.3s">
                            <div class="px-8 py-6 bg-gradient-to-r from-blue-50 to-white border-b border-blue-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                        <i class="fas fa-info-circle text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-xl font-bold text-gray-900">Basic Information</h2>
                                        <p class="text-gray-600">Core medicine details and classification</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <!-- Name Field -->
                                    <div class="md:col-span-2">
                                        <label for="name" class="block text-sm font-bold text-gray-700 mb-3">
                                            <i class="fas fa-pills mr-2 text-blue-500"></i>
                                            Medicine Name *
                                        </label>
                                        <div class="relative">
                                            <input type="text" id="name" name="name" value="{{ old('name', $medicine->name) }}" required
                                                   class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300"
                                                   placeholder="e.g., Paracetamol 500mg, Amoxicillin 250mg">
                                            <div class="absolute right-4 top-4">
                                                <i class="fas fa-capsules text-gray-400"></i>
                                            </div>
                                        </div>
                                        @error('name')
                                            <div class="mt-3 p-3 bg-gradient-to-r from-red-50 to-red-100 rounded-lg border border-red-200">
                                                <div class="flex items-center text-red-600">
                                                    <i class="fas fa-exclamation-circle mr-3"></i>
                                                    <span class="font-medium">{{ $message }}</span>
                                                </div>
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <!-- Category Field -->
                                    <div>
                                        <label for="category_id" class="block text-sm font-bold text-gray-700 mb-3">
                                            <i class="fas fa-tags mr-2 text-indigo-500"></i>
                                            Category *
                                        </label>
                                        <div class="relative">
                                            <select id="category_id" name="category_id" required
                                                    class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-300 appearance-none">
                                                <option value="">Select Category</option>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}" {{ old('category_id', $medicine->category_id) == $category->id ? 'selected' : '' }}
                                                            class="py-2 px-4">
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="absolute right-4 top-4 pointer-events-none">
                                                <i class="fas fa-chevron-down text-gray-400"></i>
                                            </div>
                                        </div>
                                        @error('category_id')
                                            <div class="mt-3 p-3 bg-gradient-to-r from-red-50 to-red-100 rounded-lg border border-red-200">
                                                <div class="flex items-center text-red-600">
                                                    <i class="fas fa-exclamation-circle mr-3"></i>
                                                    <span class="font-medium">{{ $message }}</span>
                                                </div>
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <!-- Generic Name -->
                                    <div>
                                        <label for="generic_name" class="block text-sm font-bold text-gray-700 mb-3">
                                            <i class="fas fa-flask mr-2 text-purple-500"></i>
                                            Generic Name
                                        </label>
                                        <input type="text" id="generic_name" name="generic_name" value="{{ old('generic_name', $medicine->generic_name) }}"
                                               class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all duration-300"
                                               placeholder="e.g., Acetaminophen, Metformin">
                                        @error('generic_name')
                                            <div class="mt-3 p-3 bg-gradient-to-r from-red-50 to-red-100 rounded-lg border border-red-200">
                                                <div class="flex items-center text-red-600">
                                                    <i class="fas fa-exclamation-circle mr-3"></i>
                                                    <span class="font-medium">{{ $message }}</span>
                                                </div>
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <!-- Manufacturer -->
                                    <div>
                                        <label for="manufacturer" class="block text-sm font-bold text-gray-700 mb-3">
                                            <i class="fas fa-industry mr-2 text-green-500"></i>
                                            Manufacturer
                                        </label>
                                        <input type="text" id="manufacturer" name="manufacturer" value="{{ old('manufacturer', $medicine->manufacturer) }}"
                                               class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-300"
                                               placeholder="e.g., Medi Pharma Ltd.">
                                        @error('manufacturer')
                                            <div class="mt-3 p-3 bg-gradient-to-r from-red-50 to-red-100 rounded-lg border border-red-200">
                                                <div class="flex items-center text-red-600">
                                                    <i class="fas fa-exclamation-circle mr-3"></i>
                                                    <span class="font-medium">{{ $message }}</span>
                                                </div>
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <!-- Description -->
                                    <div class="md:col-span-2">
                                        <label for="description" class="block text-sm font-bold text-gray-700 mb-3">
                                            <i class="fas fa-align-left mr-2 text-teal-500"></i>
                                            Description
                                        </label>
                                        <textarea id="description" name="description" rows="3"
                                                  class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all duration-300 resize-none"
                                                  placeholder="Describe this medicine, its purpose, and typical uses...">{{ old('description', $medicine->description) }}</textarea>
                                        @error('description')
                                            <div class="mt-3 p-3 bg-gradient-to-r from-red-50 to-red-100 rounded-lg border border-red-200">
                                                <div class="flex items-center text-red-600">
                                                    <i class="fas fa-exclamation-circle mr-3"></i>
                                                    <span class="font-medium">{{ $message }}</span>
                                                </div>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pricing & Stock Card -->
                        <div class="bg-gradient-to-b from-white to-indigo-50 rounded-2xl shadow-xl overflow-hidden border border-indigo-100 slide-in-right" style="--slide-delay: 0.4s">
                            <div class="px-8 py-6 bg-gradient-to-r from-indigo-50 to-white border-b border-indigo-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-indigo-500 to-indigo-600 flex items-center justify-center">
                                        <i class="fas fa-chart-line text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-xl font-bold text-gray-900">Pricing & Stock Information</h2>
                                        <p class="text-gray-600">Inventory management and pricing details</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                                    <!-- Price -->
                                    <div>
                                        <label for="price" class="block text-sm font-bold text-gray-700 mb-3">
                                            <i class="fas fa-money-bill-wave mr-2 text-green-500"></i>
                                            Price (TZS) *
                                        </label>
                                        <div class="relative">
                                            <input type="number" id="price" name="price" value="{{ old('price', $medicine->price) }}" required min="0" step="0.01"
                                                   class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-300"
                                                   placeholder="0.00">
                                            <div class="absolute right-4 top-4">
                                                <i class="fas fa-coins text-gray-400"></i>
                                            </div>
                                        </div>
                                        @error('price')
                                            <div class="mt-3 p-3 bg-gradient-to-r from-red-50 to-red-100 rounded-lg border border-red-200">
                                                <div class="flex items-center text-red-600">
                                                    <i class="fas fa-exclamation-circle mr-3"></i>
                                                    <span class="font-medium">{{ $message }}</span>
                                                </div>
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <!-- Stock Quantity -->
                                    <div>
                                        <label for="stock_quantity" class="block text-sm font-bold text-gray-700 mb-3">
                                            <i class="fas fa-boxes mr-2 text-orange-500"></i>
                                            Stock Quantity *
                                        </label>
                                        <div class="relative">
                                            <input type="number" id="stock_quantity" name="stock_quantity" value="{{ old('stock_quantity', $medicine->stock_quantity) }}" required min="0"
                                                   class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all duration-300">
                                            <div class="absolute right-4 top-4">
                                                <i class="fas fa-cube text-gray-400"></i>
                                            </div>
                                        </div>
                                        @error('stock_quantity')
                                            <div class="mt-3 p-3 bg-gradient-to-r from-red-50 to-red-100 rounded-lg border border-red-200">
                                                <div class="flex items-center text-red-600">
                                                    <i class="fas fa-exclamation-circle mr-3"></i>
                                                    <span class="font-medium">{{ $message }}</span>
                                                </div>
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <!-- Minimum Stock -->
                                    <div>
                                        <label for="minimum_stock" class="block text-sm font-bold text-gray-700 mb-3">
                                            <i class="fas fa-exclamation-triangle mr-2 text-yellow-500"></i>
                                            Minimum Stock *
                                        </label>
                                        <div class="relative">
                                            <input type="number" id="minimum_stock" name="minimum_stock" value="{{ old('minimum_stock', $medicine->minimum_stock) }}" required min="1"
                                                   class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-all duration-300">
                                            <div class="absolute right-4 top-4">
                                                <i class="fas fa-bell text-gray-400"></i>
                                            </div>
                                        </div>
                                        @error('minimum_stock')
                                            <div class="mt-3 p-3 bg-gradient-to-r from-red-50 to-red-100 rounded-lg border border-red-200">
                                                <div class="flex items-center text-red-600">
                                                    <i class="fas fa-exclamation-circle mr-3"></i>
                                                    <span class="font-medium">{{ $message }}</span>
                                                </div>
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <!-- Stock Status -->
                                <div id="stockAlert" class="mt-8">
                                    @php
                                        $stockStatus = $medicine->stock_quantity <= 0 ? 'danger' : 
                                                     ($medicine->stock_quantity <= $medicine->minimum_stock ? 'warning' : 'safe');
                                    @endphp
                                    <div class="p-6 rounded-xl border-2 
                                        @if($stockStatus == 'danger') bg-gradient-to-r from-red-50 to-red-100 border-red-200
                                        @elseif($stockStatus == 'warning') bg-gradient-to-r from-yellow-50 to-yellow-100 border-yellow-200
                                        @else bg-gradient-to-r from-green-50 to-green-100 border-green-200 @endif">
                                        <div class="flex items-center">
                                            <i class="fas 
                                                @if($stockStatus == 'danger') fa-exclamation-circle text-red-600
                                                @elseif($stockStatus == 'warning') fa-exclamation-triangle text-yellow-600
                                                @else fa-check-circle text-green-600 @endif 
                                                text-2xl mr-4"></i>
                                            <div>
                                                <p class="font-bold 
                                                    @if($stockStatus == 'danger') text-red-800
                                                    @elseif($stockStatus == 'warning') text-yellow-800
                                                    @else text-green-800 @endif">
                                                    @if($stockStatus == 'danger')
                                                        Out of Stock
                                                    @elseif($stockStatus == 'warning')
                                                        Low Stock Warning
                                                    @else
                                                        Stock Level Good
                                                    @endif
                                                </p>
                                                <p class="
                                                    @if($stockStatus == 'danger') text-red-700
                                                    @elseif($stockStatus == 'warning') text-yellow-700
                                                    @else text-green-700 @endif 
                                                    text-sm">
                                                    @if($stockStatus == 'danger')
                                                        Current stock: {{ $medicine->stock_quantity }} | Minimum required: {{ $medicine->minimum_stock }}
                                                    @elseif($stockStatus == 'warning')
                                                        Current stock ({{ $medicine->stock_quantity }}) is below minimum threshold ({{ $medicine->minimum_stock }})
                                                    @else
                                                        Current stock ({{ $medicine->stock_quantity }}) is above minimum threshold ({{ $medicine->minimum_stock }})
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Medical Information Card -->
                        <div class="bg-gradient-to-b from-white to-purple-50 rounded-2xl shadow-xl overflow-hidden border border-purple-100 slide-in-left" style="--slide-delay: 0.5s">
                            <div class="px-8 py-6 bg-gradient-to-r from-purple-50 to-white border-b border-purple-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-purple-500 to-purple-600 flex items-center justify-center">
                                        <i class="fas fa-stethoscope text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-xl font-bold text-gray-900">Medical Information</h2>
                                        <p class="text-gray-600">Usage instructions and safety information</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8 space-y-8">
                                <!-- Dosage -->
                                <div>
                                    <label for="dosage" class="block text-sm font-bold text-gray-700 mb-3">
                                        <i class="fas fa-prescription-bottle-alt mr-2 text-blue-500"></i>
                                        Dosage & Usage Instructions
                                    </label>
                                    <textarea id="dosage" name="dosage" rows="2"
                                              class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300"
                                              placeholder="e.g., Take one tablet every 4-6 hours as needed">{{ old('dosage', $medicine->dosage) }}</textarea>
                                    @error('dosage')
                                        <div class="mt-3 p-3 bg-gradient-to-r from-red-50 to-red-100 rounded-lg border border-red-200">
                                            <div class="flex items-center text-red-600">
                                                <i class="fas fa-exclamation-circle mr-3"></i>
                                                <span class="font-medium">{{ $message }}</span>
                                            </div>
                                        </div>
                                    @enderror
                                </div>
                                
                                <!-- Side Effects -->
                                <div>
                                    <label for="side_effects" class="block text-sm font-bold text-gray-700 mb-3">
                                        <i class="fas fa-exclamation-triangle mr-2 text-red-500"></i>
                                        Side Effects
                                    </label>
                                    <textarea id="side_effects" name="side_effects" rows="2"
                                              class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-300"
                                              placeholder="List possible side effects...">{{ old('side_effects', $medicine->side_effects) }}</textarea>
                                    @error('side_effects')
                                        <div class="mt-3 p-3 bg-gradient-to-r from-red-50 to-red-100 rounded-lg border border-red-200">
                                            <div class="flex items-center text-red-600">
                                                <i class="fas fa-exclamation-circle mr-3"></i>
                                                <span class="font-medium">{{ $message }}</span>
                                            </div>
                                        </div>
                                    @enderror
                                </div>
                                
                                <!-- Precautions -->
                                <div>
                                    <label for="precautions" class="block text-sm font-bold text-gray-700 mb-3">
                                        <i class="fas fa-shield-alt mr-2 text-green-500"></i>
                                        Precautions
                                    </label>
                                    <textarea id="precautions" name="precautions" rows="2"
                                              class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-300"
                                              placeholder="Important precautions and warnings...">{{ old('precautions', $medicine->precautions) }}</textarea>
                                    @error('precautions')
                                        <div class="mt-3 p-3 bg-gradient-to-r from-red-50 to-red-100 rounded-lg border border-red-200">
                                            <div class="flex items-center text-red-600">
                                                <i class="fas fa-exclamation-circle mr-3"></i>
                                                <span class="font-medium">{{ $message }}</span>
                                            </div>
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Additional Information Card -->
                        <div class="bg-gradient-to-b from-white to-teal-50 rounded-2xl shadow-xl overflow-hidden border border-teal-100 slide-in-right" style="--slide-delay: 0.6s">
                            <div class="px-8 py-6 bg-gradient-to-r from-teal-50 to-white border-b border-teal-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-teal-500 to-teal-600 flex items-center justify-center">
                                        <i class="fas fa-file-medical text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-xl font-bold text-gray-900">Additional Information</h2>
                                        <p class="text-gray-600">Images, expiry, and other details</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <!-- Medicine Image -->
                                    <div>
                                        <label class="block text-sm font-bold text-gray-700 mb-4">
                                            <i class="fas fa-camera mr-2 text-teal-500"></i>
                                            Medicine Image
                                        </label>
                                        
                                        <input type="hidden" name="remove_image" id="remove_image" value="0">
                                        
                                        <!-- Current Image Preview -->
                                        @if($medicine->image)
                                            <div id="currentImageSection" class="mb-6">
                                                <p class="text-sm font-bold text-gray-700 mb-3">Current Image</p>
                                                <div class="relative inline-block group mb-4">
                                                    <div class="w-48 h-48 rounded-2xl bg-gradient-to-r from-teal-100 to-blue-100 border-4 border-white shadow-2xl overflow-hidden">
                                                        <img id="currentImage" src="{{ asset('storage/' . $medicine->image) }}" 
                                                             alt="{{ $medicine->name }}"
                                                             class="w-full h-full object-cover">
                                                    </div>
                                                    <button type="button" id="removeCurrentImage" 
                                                            class="absolute -top-3 -right-3 w-10 h-10 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-full flex items-center justify-center hover:from-red-600 hover:to-red-700 transition-all duration-300 shadow-lg transform hover:scale-110 group-hover:opacity-100 opacity-0">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-4 rounded-b-2xl">
                                                        <p class="text-white text-sm font-medium">Current Image</p>
                                                        <p class="text-white/80 text-xs">Click Remove to delete</p>
                                                    </div>
                                                </div>
                                                <div id="imageRemovedAlert" class="hidden p-4 bg-gradient-to-r from-yellow-50 to-yellow-100 rounded-xl border-2 border-yellow-200">
                                                    <div class="flex items-center text-yellow-700">
                                                        <i class="fas fa-exclamation-triangle mr-3"></i>
                                                        <div>
                                                            <p class="font-bold">Image will be removed</p>
                                                            <p class="text-sm">Upload a new image or leave empty to keep no image</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        
                                        <!-- New Image Upload -->
                                        <div id="newImageUpload" class="{{ $medicine->image ? '' : 'mt-6' }}">
                                            <!-- New Image Preview -->
                                            <div id="newImagePreview" class="hidden mb-6">
                                                <p class="text-sm font-bold text-gray-700 mb-3">New Image Preview</p>
                                                <div class="relative inline-block group">
                                                    <div class="w-48 h-48 rounded-2xl bg-gradient-to-r from-teal-100 to-blue-100 border-4 border-white shadow-2xl overflow-hidden">
                                                        <img id="previewImage" class="w-full h-full object-cover">
                                                    </div>
                                                    <button type="button" id="removeNewImage" 
                                                            class="absolute -top-3 -right-3 w-10 h-10 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-full flex items-center justify-center hover:from-red-600 hover:to-red-700 transition-all duration-300 shadow-lg transform hover:scale-110 group-hover:opacity-100 opacity-0">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-4 rounded-b-2xl">
                                                        <p class="text-white text-sm font-medium">New Image</p>
                                                        <p id="fileName" class="text-white/80 text-xs"></p>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Upload Area -->
                                            <div id="uploadArea">
                                                <input type="file" id="image" name="image" 
                                                       class="hidden"
                                                       accept="image/*">
                                                <label for="image" 
                                                       class="cursor-pointer block w-full p-8 border-4 border-dashed border-teal-200 rounded-2xl bg-gradient-to-r from-teal-50 to-white hover:border-teal-300 hover:from-teal-100 hover:to-white transition-all duration-300 group">
                                                    <div class="text-center">
                                                        <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-gradient-to-r from-teal-100 to-teal-200 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                                            <i class="fas fa-upload text-teal-600 text-2xl"></i>
                                                        </div>
                                                        <h3 class="text-lg font-bold text-gray-900 mb-2">
                                                            {{ $medicine->image ? 'Change Image' : 'Upload Image' }}
                                                        </h3>
                                                        <p class="text-gray-600 mb-4">Drag & drop or click to browse</p>
                                                        <div class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-teal-500 to-teal-600 text-white rounded-full font-medium">
                                                            <i class="fas fa-cloud-upload-alt"></i>
                                                            {{ $medicine->image ? 'Choose New Image' : 'Choose Image' }}
                                                        </div>
                                                        <p class="text-xs text-gray-500 mt-4">PNG, JPG, GIF up to 2MB</p>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                        @error('image')
                                            <div class="mt-4 p-4 bg-gradient-to-r from-red-50 to-red-100 rounded-xl border border-red-200">
                                                <div class="flex items-center text-red-600">
                                                    <i class="fas fa-exclamation-circle mr-3 text-lg"></i>
                                                    <div>
                                                        <p class="font-bold">{{ $message }}</p>
                                                        <p class="text-sm">Please upload a valid image file</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <!-- Other Details -->
                                    <div class="space-y-6">
                                        <!-- Expiry Date -->
                                        <div>
                                            <label for="expiry_date" class="block text-sm font-bold text-gray-700 mb-3">
                                                <i class="fas fa-calendar-times mr-2 text-orange-500"></i>
                                                Expiry Date
                                            </label>
                                            <div class="relative">
                                                <input type="date" id="expiry_date" name="expiry_date" 
                                                       value="{{ old('expiry_date', $medicine->expiry_date ? $medicine->expiry_date->format('Y-m-d') : '') }}"
                                                       class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all duration-300">
                                                <div class="absolute right-4 top-4">
                                                    <i class="fas fa-calendar-alt text-gray-400"></i>
                                                </div>
                                            </div>
                                            @error('expiry_date')
                                                <div class="mt-3 p-3 bg-gradient-to-r from-red-50 to-red-100 rounded-lg border border-red-200">
                                                    <div class="flex items-center text-red-600">
                                                        <i class="fas fa-exclamation-circle mr-3"></i>
                                                        <span class="font-medium">{{ $message }}</span>
                                                    </div>
                                                </div>
                                            @enderror
                                            
                                            <!-- Expiry Warning -->
                                            @if($medicine->expiry_date && $medicine->expiry_date->isPast())
                                                <div class="mt-3 p-3 bg-gradient-to-r from-red-50 to-red-100 rounded-lg border border-red-200">
                                                    <div class="flex items-center text-red-600">
                                                        <i class="fas fa-exclamation-triangle mr-3"></i>
                                                        <span class="font-medium">This medicine has expired!</span>
                                                    </div>
                                                </div>
                                            @elseif($medicine->expiry_date && $medicine->expiry_date->diffInDays(now()) <= 30)
                                                <div class="mt-3 p-3 bg-gradient-to-r from-yellow-50 to-yellow-100 rounded-lg border border-yellow-200">
                                                    <div class="flex items-center text-yellow-600">
                                                        <i class="fas fa-clock mr-3"></i>
                                                        <span class="font-medium">This medicine expires in {{ $medicine->expiry_date->diffInDays(now()) }} days</span>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                        
                                        <!-- Checkboxes -->
                                        <div class="space-y-6">
                                            <div class="flex items-start gap-4 p-4 bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl border-2 border-blue-200">
                                                <div class="relative mt-1">
                                                    <input type="hidden" name="requires_prescription" value="0">
                                                    <input type="checkbox" id="requires_prescription" name="requires_prescription" value="1"
                                                           class="peer sr-only"
                                                           {{ old('requires_prescription', $medicine->requires_prescription) ? 'checked' : '' }}>
                                                    <label for="requires_prescription" 
                                                           class="relative w-12 h-6 bg-gray-300 rounded-full cursor-pointer transition-all duration-300 peer-checked:bg-gradient-to-r peer-checked:from-blue-500 peer-checked:to-indigo-600">
                                                        <span class="absolute top-1 left-1 w-4 h-4 bg-white rounded-full transition-all duration-300 peer-checked:left-7"></span>
                                                    </label>
                                                </div>
                                                <div class="flex-1">
                                                    <label for="requires_prescription" class="block">
                                                        <div class="font-bold text-gray-900">Requires Prescription</div>
                                                        <p class="text-gray-600 text-sm mt-1">Check if a doctor's prescription is required for this medicine</p>
                                                    </label>
                                                </div>
                                                <div class="px-3 py-1 bg-gradient-to-r 
                                                    @if($medicine->requires_prescription) from-blue-100 to-blue-200 text-blue-800
                                                    @else from-gray-100 to-gray-200 text-gray-800 @endif 
                                                    rounded-full text-sm font-bold">
                                                    {{ $medicine->requires_prescription ? 'Yes' : 'No' }}
                                                </div>
                                            </div>
                                            
                                            <div class="flex items-start gap-4 p-4 bg-gradient-to-r from-green-50 to-green-100 rounded-xl border-2 border-green-200">
                                                <div class="relative mt-1">
                                                    <input type="hidden" name="is_active" value="0">
                                                    <input type="checkbox" id="is_active" name="is_active" value="1"
                                                           class="peer sr-only"
                                                           {{ old('is_active', $medicine->is_active) ? 'checked' : '' }}>
                                                    <label for="is_active" 
                                                           class="relative w-12 h-6 bg-gray-300 rounded-full cursor-pointer transition-all duration-300 peer-checked:bg-gradient-to-r peer-checked:from-green-500 peer-checked:to-teal-600">
                                                        <span class="absolute top-1 left-1 w-4 h-4 bg-white rounded-full transition-all duration-300 peer-checked:left-7"></span>
                                                    </label>
                                                </div>
                                                <div class="flex-1">
                                                    <label for="is_active" class="block">
                                                        <div class="font-bold text-gray-900">Active Status</div>
                                                        <p class="text-gray-600 text-sm mt-1">Make this medicine visible and available for purchase</p>
                                                    </label>
                                                </div>
                                                <div class="px-3 py-1 bg-gradient-to-r 
                                                    @if($medicine->is_active) from-green-100 to-green-200 text-green-800
                                                    @else from-red-100 to-red-200 text-red-800 @endif 
                                                    rounded-full text-sm font-bold">
                                                    {{ $medicine->is_active ? 'Active' : 'Inactive' }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="bg-gradient-to-b from-white to-gray-50 rounded-2xl shadow-xl overflow-hidden border border-gray-200 slide-in-up" style="--slide-delay: 0.7s">
                            <div class="p-8">
                                <div class="flex flex-col md:flex-row items-center justify-between">
                                    <div class="mb-4 md:mb-0">
                                        <div class="flex items-center text-gray-700">
                                            <i class="fas fa-exclamation-circle text-yellow-500 mr-3 text-xl"></i>
                                            <div>
                                                <p class="font-bold">All fields marked with * are required</p>
                                                <p class="text-sm text-gray-600">Review changes before updating the medicine</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="flex space-x-4">
                                        <a href="{{ route('admin.medicines.show', $medicine) }}" 
                                           class="px-8 py-4 border-2 border-gray-300 text-gray-700 font-bold rounded-xl hover:bg-gray-50 hover:border-gray-400 transition-all duration-300 transform hover:-translate-y-1">
                                            <i class="fas fa-times mr-2"></i>
                                            Cancel
                                        </a>
                                        <button type="submit"
                                                class="px-8 py-4 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-bold rounded-xl hover:from-blue-600 hover:to-indigo-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 group">
                                            <i class="fas fa-save mr-2 group-hover:rotate-180 transition-transform duration-500"></i>
                                            Update Medicine
                                            <i class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Changes Summary -->
                                <div class="mt-8 pt-6 border-t border-gray-200">
                                    <h4 class="text-lg font-bold text-gray-900 mb-4">Update Summary</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                        <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-5 rounded-xl">
                                            <div class="flex items-center mb-3">
                                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center mr-4">
                                                    <i class="fas fa-pills text-white"></i>
                                                </div>
                                                <div>
                                                    <div class="font-bold text-blue-800">{{ $medicine->name }}</div>
                                                    <div class="text-sm text-blue-700">Last updated: {{ $medicine->updated_at->diffForHumans() }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="bg-gradient-to-r from-green-50 to-green-100 p-5 rounded-xl">
                                            <div class="flex items-center mb-3">
                                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center mr-4">
                                                    <i class="fas fa-money-bill-wave text-white"></i>
                                                </div>
                                                <div>
                                                    <div class="font-bold text-green-800">{{ number_format($medicine->price, 2) }} TZS</div>
                                                    <div class="text-sm text-green-700">Stock: {{ $medicine->stock_quantity }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="bg-gradient-to-r from-purple-50 to-purple-100 p-5 rounded-xl">
                                            <div class="flex items-center mb-3">
                                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-purple-500 to-purple-600 flex items-center justify-center mr-4">
                                                    <i class="fas fa-history text-white"></i>
                                                </div>
                                                <div>
                                                    <div class="font-bold text-purple-800">{{ $medicine->category->name }}</div>
                                                    <div class="text-sm text-purple-700">Added: {{ $medicine->created_at->format('M d, Y') }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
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
    
    /* File upload hover effect */
    #uploadArea label:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(5, 150, 105, 0.1);
    }
    
    /* Custom select arrow */
    select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 0.5rem center;
        background-repeat: no-repeat;
        background-size: 1.5em 1.5em;
        padding-right: 2.5rem;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
</style>

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // DOM Elements
        const nameInput = document.getElementById('name');
        const genericNameInput = document.getElementById('generic_name');
        const priceInput = document.getElementById('price');
        const stockInput = document.getElementById('stock_quantity');
        const minStockInput = document.getElementById('minimum_stock');
        const imageInput = document.getElementById('image');
        const removeImageCheckbox = document.getElementById('remove_image');
        const removeCurrentImageBtn = document.getElementById('removeCurrentImage');
        const removeNewImageBtn = document.getElementById('removeNewImage');
        const currentImageSection = document.getElementById('currentImageSection');
        const newImagePreview = document.getElementById('newImagePreview');
        const previewImage = document.getElementById('previewImage');
        const fileName = document.getElementById('fileName');
        const imageRemovedAlert = document.getElementById('imageRemovedAlert');
        const isActiveCheckbox = document.getElementById('is_active');
        const prescriptionCheckbox = document.getElementById('requires_prescription');
        
        // Check stock levels on input
        function checkStockLevels() {
            const stock = parseInt(stockInput.value) || 0;
            const minStock = parseInt(minStockInput.value) || 10;
            const stockAlert = document.getElementById('stockAlert');
            
            let status, message, bgClass, borderClass, textClass, iconClass, icon;
            
            if (stock <= 0) {
                status = 'Out of Stock';
                message = `Current stock: ${stock} | Minimum required: ${minStock}`;
                bgClass = 'bg-gradient-to-r from-red-50 to-red-100';
                borderClass = 'border-red-200';
                textClass = 'text-red-800';
                iconClass = 'text-red-600';
                icon = 'fa-exclamation-circle';
            } else if (stock <= minStock) {
                status = 'Low Stock Warning';
                message = `Current stock (${stock}) is below minimum threshold (${minStock})`;
                bgClass = 'bg-gradient-to-r from-yellow-50 to-yellow-100';
                borderClass = 'border-yellow-200';
                textClass = 'text-yellow-800';
                iconClass = 'text-yellow-600';
                icon = 'fa-exclamation-triangle';
            } else {
                status = 'Stock Level Good';
                message = `Current stock (${stock}) is above minimum threshold (${minStock})`;
                bgClass = 'bg-gradient-to-r from-green-50 to-green-100';
                borderClass = 'border-green-200';
                textClass = 'text-green-800';
                iconClass = 'text-green-600';
                icon = 'fa-check-circle';
            }
            
            stockAlert.innerHTML = `
                <div class="p-6 rounded-xl border-2 ${borderClass} ${bgClass}">
                    <div class="flex items-center">
                        <i class="fas ${icon} ${iconClass} text-2xl mr-4"></i>
                        <div>
                            <p class="font-bold ${textClass}">${status}</p>
                            <p class="${textClass.replace('800', '700')} text-sm">${message}</p>
                        </div>
                    </div>
                </div>
            `;
        }
        
        // Check stock levels on input changes
        stockInput.addEventListener('input', checkStockLevels);
        minStockInput.addEventListener('input', checkStockLevels);
        
        // Remove current image
        if (removeCurrentImageBtn) {
            removeCurrentImageBtn.addEventListener('click', function() {
                removeImageCheckbox.value = '1';
                imageRemovedAlert.classList.remove('hidden');
                this.parentElement.style.opacity = '0.5';
                this.parentElement.style.pointerEvents = 'none';
            });
        }
        
        // Image upload functionality
        imageInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                // Validate file size (2MB)
                const maxSize = 2 * 1024 * 1024;
                if (file.size > maxSize) {
                    showError('File size exceeds 2MB limit. Please choose a smaller file.', imageInput);
                    this.value = '';
                    return;
                }
                
                // Validate file type
                const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                if (!validTypes.includes(file.type)) {
                    showError('Invalid file type. Please upload JPG, PNG, or GIF images only.', imageInput);
                    this.value = '';
                    return;
                }
                
                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    fileName.textContent = file.name;
                    newImagePreview.classList.remove('hidden');
                    
                    // If removing current image, show both are being changed
                    if (removeImageCheckbox.value === '1') {
                        imageRemovedAlert.innerHTML = `
                            <div class="flex items-center text-blue-700">
                                <i class="fas fa-sync-alt mr-3"></i>
                                <div>
                                    <p class="font-bold">Replacing current image with new image</p>
                                    <p class="text-sm">Current image will be removed and replaced with the new one</p>
                                </div>
                            </div>
                        `;
                        imageRemovedAlert.classList.remove('hidden');
                    }
                }
                reader.readAsDataURL(file);
            }
        });
        
        // Remove new image
        if (removeNewImageBtn) {
            removeNewImageBtn.addEventListener('click', function() {
                imageInput.value = '';
                newImagePreview.classList.add('hidden');
                
                // Reset remove image if no new image is selected
                if (!currentImageSection) {
                    removeImageCheckbox.value = '0';
                }
            });
        }
        
        // Check expiry date
        const expiryInput = document.getElementById('expiry_date');
        if (expiryInput.value) {
            const expiryDate = new Date(expiryInput.value);
            const today = new Date();
            const daysUntilExpiry = Math.ceil((expiryDate - today) / (1000 * 60 * 60 * 24));
            
            if (daysUntilExpiry <= 0) {
                // Already expired - handled by server-side
            } else if (daysUntilExpiry <= 30) {
                // Expiring soon
                const warningDiv = document.createElement('div');
                warningDiv.className = 'mt-3 p-3 bg-gradient-to-r from-yellow-50 to-yellow-100 rounded-lg border border-yellow-200';
                warningDiv.innerHTML = `
                    <div class="flex items-center text-yellow-600">
                        <i class="fas fa-clock mr-3"></i>
                        <span class="font-medium">This medicine will expire in ${daysUntilExpiry} days</span>
                    </div>
                `;
                expiryInput.parentElement.appendChild(warningDiv);
            }
        }
        
        // Form validation
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            let isValid = true;
            
            // Validate name
            if (!nameInput.value.trim()) {
                e.preventDefault();
                showError('Medicine name is required', nameInput);
                isValid = false;
            }
            
            // Validate category
            const categorySelect = document.getElementById('category_id');
            if (!categorySelect.value) {
                e.preventDefault();
                showError('Please select a category', categorySelect);
                isValid = false;
            }
            
            // Validate price
            if (!priceInput.value || parseFloat(priceInput.value) < 0) {
                e.preventDefault();
                showError('Please enter a valid price', priceInput);
                isValid = false;
            }
            
            // Validate stock
            if (!stockInput.value || parseInt(stockInput.value) < 0) {
                e.preventDefault();
                showError('Please enter a valid stock quantity', stockInput);
                isValid = false;
            }
            
            // Validate minimum stock
            if (!minStockInput.value || parseInt(minStockInput.value) < 1) {
                e.preventDefault();
                showError('Minimum stock must be at least 1', minStockInput);
                isValid = false;
            }
            
            // Validate image if uploaded
            if (imageInput.files.length > 0) {
                const file = imageInput.files[0];
                const maxSize = 2 * 1024 * 1024;
                const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                
                if (file.size > maxSize) {
                    e.preventDefault();
                    showError('File size exceeds 2MB limit', imageInput);
                    isValid = false;
                }
                
                if (!validTypes.includes(file.type)) {
                    e.preventDefault();
                    showError('Invalid file type. Please upload JPG, PNG, or GIF only', imageInput);
                    isValid = false;
                }
            }
            
            if (!isValid) {
                return false;
            }
            
            // Show loading animation
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Updating Medicine...';
            submitBtn.disabled = true;
            
            return true;
        });
        
        // Show error function
        function showError(message, element) {
            // Remove any existing error
            const existingError = element.parentElement.querySelector('.error-message');
            if (existingError) {
                existingError.remove();
            }
            
            // Create error message
            const errorDiv = document.createElement('div');
            errorDiv.className = 'error-message mt-3 p-3 bg-gradient-to-r from-red-50 to-red-100 text-red-700 rounded-lg border border-red-200 flex items-center';
            errorDiv.innerHTML = `
                <i class="fas fa-exclamation-circle mr-3 text-red-500"></i>
                <span class="font-medium">${message}</span>
            `;
            
            // Insert after the element
            element.parentElement.insertBefore(errorDiv, element.nextSibling);
            
            // Scroll to error
            errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            // Add shake animation to element
            element.style.animation = 'shake 0.5s';
            setTimeout(() => {
                element.style.animation = '';
            }, 500);
            
            // Remove error after 5 seconds
            setTimeout(() => {
                if (errorDiv.parentElement) {
                    errorDiv.remove();
                }
            }, 5000);
        }
        
        // Add shake animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes shake {
                0%, 100% { transform: translateX(0); }
                25% { transform: translateX(-5px); }
                75% { transform: translateX(5px); }
            }
        `;
        document.head.appendChild(style);
        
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
        
        // Format price input
        priceInput.addEventListener('blur', function() {
            if (this.value) {
                this.value = parseFloat(this.value).toFixed(2);
            }
        });
        
        // Initialize stock check
        checkStockLevels();
    });
</script>
@endsection