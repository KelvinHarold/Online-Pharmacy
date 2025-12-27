@extends('layouts.admin')

@section('title', 'Create Category')
@section('page-title', 'Create New Category')

@section('content')
<!-- Animated Background -->
<div class="relative min-h-screen overflow-hidden">
    <!-- Gradient Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-green-50 via-emerald-50 to-teal-50"></div>
    
    <!-- Floating Elements -->
    <div class="absolute top-10 left-10 w-72 h-72 bg-green-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    <div class="absolute bottom-10 right-10 w-72 h-72 bg-teal-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    <div class="absolute top-1/2 left-1/4 w-64 h-64 bg-emerald-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    
    <div class="relative z-10">
        <!-- Header Section -->
        <section class="py-8">
            <div class="container mx-auto px-4">
                <div class="mb-8 slide-in-down" style="--slide-delay: 0.1s">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-full bg-gradient-to-r from-green-500 to-emerald-600 flex items-center justify-center">
                                <i class="fas fa-tags text-white text-xl"></i>
                            </div>
                            <div>
                                <h1 class="text-3xl md:text-4xl font-bold text-gray-900">Create New Category</h1>
                                <p class="text-gray-600 mt-2">Add a new medicine category to organize your products</p>
                            </div>
                        </div>
                        <a href="{{ route('admin.categories.index') }}" 
                           class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 font-bold rounded-xl hover:from-gray-200 hover:to-gray-300 transition-all duration-300 transform hover:-translate-y-1">
                            <i class="fas fa-arrow-left"></i>
                            Back to Categories
                        </a>
                    </div>
                    
                    <!-- Progress Steps -->
                    <div class="flex items-center justify-center max-w-2xl mx-auto mb-8 slide-in-up" style="--slide-delay: 0.2s">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-green-500 to-green-600 text-white flex items-center justify-center">
                                <span class="font-bold">1</span>
                            </div>
                            <div class="ml-3">
                                <div class="text-sm font-bold text-green-600">Basic Info</div>
                                <div class="text-xs text-gray-500">Category details</div>
                            </div>
                        </div>
                        
                        <div class="w-16 h-1 bg-gradient-to-r from-green-600 to-emerald-600 mx-4 rounded-full"></div>
                        
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-emerald-500 to-emerald-600 text-white flex items-center justify-center">
                                <span class="font-bold">2</span>
                            </div>
                            <div class="ml-3">
                                <div class="text-sm font-bold text-emerald-600">Image</div>
                                <div class="text-xs text-gray-500">Upload photo</div>
                            </div>
                        </div>
                        
                        <div class="w-16 h-1 bg-gradient-to-r from-emerald-600 to-teal-600 mx-4 rounded-full"></div>
                        
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-teal-500 to-teal-600 text-white flex items-center justify-center">
                                <span class="font-bold">3</span>
                            </div>
                            <div class="ml-3">
                                <div class="text-sm font-bold text-teal-600">Status</div>
                                <div class="text-xs text-gray-500">Visibility settings</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Form -->
        <section class="py-6">
            <div class="container mx-auto px-4">
                <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="max-w-3xl mx-auto">
                        <!-- Basic Information Card -->
                        <div class="bg-gradient-to-b from-white to-green-50 rounded-2xl shadow-xl overflow-hidden border border-green-100 mb-8 slide-in-left" style="--slide-delay: 0.3s">
                            <div class="px-8 py-6 bg-gradient-to-r from-green-50 to-white border-b border-green-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center">
                                        <i class="fas fa-info-circle text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-xl font-bold text-gray-900">Basic Information</h2>
                                        <p class="text-gray-600">Category name and description</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                <div class="space-y-6">
                                    <!-- Name Field -->
                                    <div>
                                        <label for="name" class="block text-sm font-bold text-gray-700 mb-3">
                                            <i class="fas fa-tag mr-2 text-green-500"></i>
                                            Category Name *
                                        </label>
                                        <div class="relative">
                                            <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                                   class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-300"
                                                   placeholder="e.g., Antibiotics, Painkillers, Vitamins">
                                            <div class="absolute right-4 top-4">
                                                <i class="fas fa-pills text-gray-400"></i>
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
                                        <div class="mt-3 p-3 bg-gradient-to-r from-green-50 to-green-100 rounded-lg">
                                            <div class="flex items-center text-sm text-green-700">
                                                <i class="fas fa-lightbulb mr-2 text-green-500"></i>
                                                <span>Choose a clear, descriptive name for easy identification</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Description Field -->
                                    <div>
                                        <label for="description" class="block text-sm font-bold text-gray-700 mb-3">
                                            <i class="fas fa-align-left mr-2 text-emerald-500"></i>
                                            Description
                                        </label>
                                        <div class="relative">
                                            <textarea id="description" name="description" rows="4"
                                                      class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all duration-300 resize-none"
                                                      placeholder="Describe this category, its purpose, and typical uses...">{{ old('description') }}</textarea>
                                            <div class="absolute right-4 top-4">
                                                <i class="fas fa-pen text-gray-400"></i>
                                            </div>
                                        </div>
                                        @error('description')
                                            <div class="mt-3 p-3 bg-gradient-to-r from-red-50 to-red-100 rounded-lg border border-red-200">
                                                <div class="flex items-center text-red-600">
                                                    <i class="fas fa-exclamation-circle mr-3"></i>
                                                    <span class="font-medium">{{ $message }}</span>
                                                </div>
                                            </div>
                                        @enderror
                                        <div class="mt-3 flex justify-between items-center text-sm text-gray-500">
                                            <div class="flex items-center">
                                                <i class="fas fa-info-circle mr-2 text-emerald-500"></i>
                                                <span>Optional but recommended for better organization</span>
                                            </div>
                                            <span id="charCount" class="font-medium">0/500 characters</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Category Image Card -->
                        <div class="bg-gradient-to-b from-white to-emerald-50 rounded-2xl shadow-xl overflow-hidden border border-emerald-100 mb-8 slide-in-right" style="--slide-delay: 0.4s">
                            <div class="px-8 py-6 bg-gradient-to-r from-emerald-50 to-white border-b border-emerald-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-emerald-500 to-teal-600 flex items-center justify-center">
                                        <i class="fas fa-image text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-xl font-bold text-gray-900">Category Image</h2>
                                        <p class="text-gray-600">Upload an image for visual identification</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                <!-- Image Preview -->
                                <div id="imagePreview" class="{{ old('image') ? '' : 'hidden' }} mb-8">
                                    <div class="relative inline-block group">
                                        <div class="w-48 h-48 rounded-2xl bg-gradient-to-r from-emerald-100 to-teal-100 border-4 border-white shadow-2xl overflow-hidden">
                                            <img id="previewImage" class="w-full h-full object-cover">
                                        </div>
                                        <button type="button" id="removeImage" 
                                                class="absolute -top-3 -right-3 w-10 h-10 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-full flex items-center justify-center hover:from-red-600 hover:to-red-700 transition-all duration-300 shadow-lg transform hover:scale-110 group-hover:opacity-100 opacity-0">
                                            <i class="fas fa-times"></i>
                                        </button>
                                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-4 rounded-b-2xl">
                                            <p class="text-white text-sm font-medium">Preview</p>
                                            <p id="fileName" class="text-white/80 text-xs"></p>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Upload Area -->
                                <div id="uploadArea" class="mb-6">
                                    <label for="image" class="block text-sm font-bold text-gray-700 mb-4">
                                        <i class="fas fa-cloud-upload-alt mr-2 text-emerald-500"></i>
                                        Upload Image
                                    </label>
                                    <div class="relative">
                                        <input type="file" id="image" name="image" 
                                               class="hidden"
                                               accept="image/*">
                                        <label for="image" 
                                               class="cursor-pointer block w-full p-12 border-4 border-dashed border-emerald-200 rounded-2xl bg-gradient-to-r from-emerald-50 to-white hover:border-emerald-300 hover:from-emerald-100 hover:to-white transition-all duration-300 group">
                                            <div class="text-center">
                                                <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-gradient-to-r from-emerald-100 to-emerald-200 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                                    <i class="fas fa-image text-emerald-600 text-3xl"></i>
                                                </div>
                                                <h3 class="text-lg font-bold text-gray-900 mb-2">Drop your image here</h3>
                                                <p class="text-gray-600 mb-4">or click to browse files</p>
                                                <div class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white rounded-full font-medium">
                                                    <i class="fas fa-upload"></i>
                                                    Choose Image
                                                </div>
                                                <p class="text-xs text-gray-500 mt-4">PNG, JPG, GIF up to 5MB</p>
                                            </div>
                                        </label>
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
                                
                                <!-- Image Guidelines -->
                                <div class="p-6 bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl">
                                    <div class="flex items-start">
                                        <i class="fas fa-lightbulb text-blue-600 text-2xl mr-4 mt-1"></i>
                                        <div>
                                            <h4 class="font-bold text-blue-800 mb-2">Image Guidelines</h4>
                                            <ul class="text-blue-700 space-y-2">
                                                <li class="flex items-center">
                                                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                                    <span>Use high-quality, clear images</span>
                                                </li>
                                                <li class="flex items-center">
                                                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                                    <span>Recommended size: 512x512 pixels</span>
                                                </li>
                                                <li class="flex items-center">
                                                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                                    <span>Use medical or pharmacy-related imagery</span>
                                                </li>
                                                <li class="flex items-center">
                                                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                                    <span>Keep background clean and professional</span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Status Card -->
                        <div class="bg-gradient-to-b from-white to-teal-50 rounded-2xl shadow-xl overflow-hidden border border-teal-100 mb-8 slide-in-left" style="--slide-delay: 0.5s">
                            <div class="px-8 py-6 bg-gradient-to-r from-teal-50 to-white border-b border-teal-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-teal-500 to-teal-600 flex items-center justify-center">
                                        <i class="fas fa-toggle-on text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-xl font-bold text-gray-900">Status Settings</h2>
                                        <p class="text-gray-600">Control category visibility and availability</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                <!-- Active Status -->
                                <div class="space-y-4">
                                    <div class="flex items-start gap-4 p-6 bg-gradient-to-r from-teal-50 to-teal-100 rounded-xl border-2 border-teal-200">
                                        <div class="relative">
                                            <input type="hidden" name="is_active" value="0">
                                            <input type="checkbox" id="is_active" name="is_active" value="1"
                                                   class="peer sr-only"
                                                   {{ old('is_active', true) ? 'checked' : '' }}>
                                            <label for="is_active" 
                                                   class="relative w-14 h-8 bg-gray-300 rounded-full cursor-pointer transition-all duration-300 peer-checked:bg-gradient-to-r peer-checked:from-green-500 peer-checked:to-teal-600">
                                                <span class="absolute top-1 left-1 w-6 h-6 bg-white rounded-full transition-all duration-300 peer-checked:left-7"></span>
                                            </label>
                                        </div>
                                        <div class="flex-1">
                                            <label for="is_active" class="block">
                                                <div class="font-bold text-gray-900">Active Category</div>
                                                <p class="text-gray-600 text-sm mt-1">When active, this category will be visible to customers and available for product assignment</p>
                                            </label>
                                        </div>
                                        <div class="px-4 py-2 bg-gradient-to-r from-green-100 to-green-200 text-green-800 font-bold rounded-full">
                                            <span id="statusText">{{ old('is_active', true) ? 'Active' : 'Inactive' }}</span>
                                        </div>
                                    </div>
                                    
                                    @error('is_active')
                                        <div class="p-4 bg-gradient-to-r from-red-50 to-red-100 rounded-xl border border-red-200">
                                            <div class="flex items-center text-red-600">
                                                <i class="fas fa-exclamation-circle mr-3"></i>
                                                <span class="font-medium">{{ $message }}</span>
                                            </div>
                                        </div>
                                    @enderror
                                    
                                    <!-- Status Summary -->
                                    <div class="p-6 bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl">
                                        <div class="flex items-start">
                                            <i class="fas fa-info-circle text-gray-600 text-2xl mr-4 mt-1"></i>
                                            <div>
                                                <h4 class="font-bold text-gray-800 mb-2">Status Information</h4>
                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                    <div class="space-y-2">
                                                        <div class="flex items-center text-gray-700">
                                                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                                            <span class="text-sm">Active: Visible to customers</span>
                                                        </div>
                                                        <div class="flex items-center text-gray-700">
                                                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                                            <span class="text-sm">Can be assigned to products</span>
                                                        </div>
                                                    </div>
                                                    <div class="space-y-2">
                                                        <div class="flex items-center text-gray-700">
                                                            <i class="fas fa-times-circle text-gray-400 mr-2"></i>
                                                            <span class="text-sm">Inactive: Hidden from customers</span>
                                                        </div>
                                                        <div class="flex items-center text-gray-700">
                                                            <i class="fas fa-times-circle text-gray-400 mr-2"></i>
                                                            <span class="text-sm">Products remain assigned</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="bg-gradient-to-b from-white to-gray-50 rounded-2xl shadow-xl overflow-hidden border border-gray-200 slide-in-up" style="--slide-delay: 0.6s">
                            <div class="p-8">
                                <div class="flex flex-col md:flex-row items-center justify-between">
                                    <div class="mb-4 md:mb-0">
                                        <div class="flex items-center text-gray-700">
                                            <i class="fas fa-exclamation-circle text-yellow-500 mr-3 text-xl"></i>
                                            <div>
                                                <p class="font-bold">All fields marked with * are required</p>
                                                <p class="text-sm text-gray-600">Review information before creating the category</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="flex space-x-4">
                                        <a href="{{ route('admin.categories.index') }}" 
                                           class="px-8 py-4 border-2 border-gray-300 text-gray-700 font-bold rounded-xl hover:bg-gray-50 hover:border-gray-400 transition-all duration-300 transform hover:-translate-y-1">
                                            <i class="fas fa-times mr-2"></i>
                                            Cancel
                                        </a>
                                        <button type="submit"
                                                class="px-8 py-4 bg-gradient-to-r from-green-500 to-emerald-600 text-white font-bold rounded-xl hover:from-green-600 hover:to-emerald-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 group">
                                            <i class="fas fa-plus-circle mr-2 group-hover:rotate-180 transition-transform duration-500"></i>
                                            Create Category
                                            <i class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Category Preview -->
                                <div class="mt-8 pt-6 border-t border-gray-200">
                                    <h4 class="text-lg font-bold text-gray-900 mb-4">Category Preview</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="bg-gradient-to-r from-green-50 to-green-100 p-5 rounded-xl">
                                            <div class="flex items-center mb-3">
                                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center mr-4">
                                                    <i class="fas fa-tag text-white"></i>
                                                </div>
                                                <div>
                                                    <div class="font-bold text-green-800" id="previewName">Category Name</div>
                                                    <div class="text-sm text-green-700" id="previewStatus">Active</div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="bg-gradient-to-r from-emerald-50 to-emerald-100 p-5 rounded-xl">
                                            <div class="flex items-center mb-3">
                                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-emerald-500 to-emerald-600 flex items-center justify-center mr-4">
                                                    <i class="fas fa-image text-white"></i>
                                                </div>
                                                <div>
                                                    <div class="font-bold text-emerald-800" id="previewImageStatus">No Image</div>
                                                    <div class="text-sm text-emerald-700">Uploaded</div>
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
        background: linear-gradient(to bottom, #10b981, #059669);
        border-radius: 4px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(to bottom, #059669, #047857);
    }
    
    /* File upload hover effect */
    #uploadArea label:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(5, 150, 105, 0.1);
    }
</style>

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // DOM Elements
        const nameInput = document.getElementById('name');
        const descriptionInput = document.getElementById('description');
        const charCount = document.getElementById('charCount');
        const imageInput = document.getElementById('image');
        const imagePreview = document.getElementById('imagePreview');
        const previewImage = document.getElementById('previewImage');
        const fileName = document.getElementById('fileName');
        const removeButton = document.getElementById('removeImage');
        const isActiveCheckbox = document.getElementById('is_active');
        const statusText = document.getElementById('statusText');
        const previewName = document.getElementById('previewName');
        const previewStatus = document.getElementById('previewStatus');
        const previewImageStatus = document.getElementById('previewImageStatus');
        const uploadArea = document.getElementById('uploadArea');
        
        // Update character count for description
        function updateCharCount() {
            const count = descriptionInput.value.length;
            charCount.textContent = `${count}/500 characters`;
            
            if (count > 500) {
                charCount.classList.remove('text-gray-500');
                charCount.classList.add('text-red-600', 'font-bold');
            } else {
                charCount.classList.remove('text-red-600', 'font-bold');
                charCount.classList.add('text-gray-500');
            }
        }
        
        // Update category preview
        function updateCategoryPreview() {
            const name = nameInput.value.trim() || 'Category Name';
            const status = isActiveCheckbox.checked ? 'Active' : 'Inactive';
            const hasImage = imageInput.files.length > 0;
            
            previewName.textContent = name;
            previewStatus.textContent = status;
            previewImageStatus.textContent = hasImage ? 'Image Uploaded' : 'No Image';
        }
        
        // Initial preview update
        updateCategoryPreview();
        updateCharCount();
        
        // Update preview on input changes
        nameInput.addEventListener('input', updateCategoryPreview);
        descriptionInput.addEventListener('input', updateCharCount);
        descriptionInput.addEventListener('input', updateCategoryPreview);
        
        // Update status text and preview when toggle changes
        isActiveCheckbox.addEventListener('change', function() {
            statusText.textContent = this.checked ? 'Active' : 'Inactive';
            updateCategoryPreview();
        });
        
        // Image upload functionality
        imageInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                // Validate file size (5MB)
                const maxSize = 5 * 1024 * 1024; // 5MB in bytes
                if (file.size > maxSize) {
                    showError('File size exceeds 5MB limit. Please choose a smaller file.', imageInput);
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
                    imagePreview.classList.remove('hidden');
                    updateCategoryPreview();
                }
                reader.readAsDataURL(file);
            }
        });
        
        // Remove image
        removeButton.addEventListener('click', function() {
            imageInput.value = '';
            imagePreview.classList.add('hidden');
            updateCategoryPreview();
        });
        
        // Drag and drop functionality
        uploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            e.stopPropagation();
            uploadArea.classList.add('border-emerald-300', 'bg-gradient-to-r', 'from-emerald-100', 'to-white');
        });
        
        uploadArea.addEventListener('dragleave', function(e) {
            e.preventDefault();
            e.stopPropagation();
            uploadArea.classList.remove('border-emerald-300', 'bg-gradient-to-r', 'from-emerald-100', 'to-white');
        });
        
        uploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            e.stopPropagation();
            uploadArea.classList.remove('border-emerald-300', 'bg-gradient-to-r', 'from-emerald-100', 'to-white');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                imageInput.files = files;
                imageInput.dispatchEvent(new Event('change'));
            }
        });
        
        // Form validation
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const name = nameInput.value.trim();
            const description = descriptionInput.value;
            
            // Validate name
            if (!name) {
                e.preventDefault();
                showError('Category name is required', nameInput);
                return false;
            }
            
            // Validate description length
            if (description.length > 500) {
                e.preventDefault();
                showError('Description cannot exceed 500 characters', descriptionInput);
                return false;
            }
            
            // Validate image if uploaded
            if (imageInput.files.length > 0) {
                const file = imageInput.files[0];
                const maxSize = 5 * 1024 * 1024;
                const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                
                if (file.size > maxSize) {
                    e.preventDefault();
                    showError('File size exceeds 5MB limit', imageInput);
                    return false;
                }
                
                if (!validTypes.includes(file.type)) {
                    e.preventDefault();
                    showError('Invalid file type. Please upload JPG, PNG, or GIF only', imageInput);
                    return false;
                }
            }
            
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
    });
</script>
@endsection