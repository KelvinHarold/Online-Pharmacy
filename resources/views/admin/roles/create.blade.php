@extends('layouts.admin')

@section('title', 'Create Role')
@section('page-title', 'Create New Role')

@section('content')
<!-- Animated Background -->
<div class="relative min-h-screen overflow-hidden">
    <!-- Gradient Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50"></div>
    
    <!-- Floating Elements -->
    <div class="absolute top-20 left-10 w-72 h-72 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    <div class="absolute bottom-20 right-10 w-72 h-72 bg-green-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    <div class="absolute top-1/2 left-1/4 w-64 h-64 bg-purple-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    
    <div class="relative z-10">
        <!-- Header Section -->
        <section class="py-6">
            <div class="container mx-auto px-4">
                <div class="mb-8 slide-in-down" style="--slide-delay: 0.1s">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-14 h-14 rounded-full bg-gradient-to-r from-purple-500 to-pink-600 flex items-center justify-center">
                                    <i class="fas fa-user-shield text-white text-xl"></i>
                                </div>
                                <div>
                                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900">Create New Role</h1>
                                    <p class="text-gray-600 mt-2">Define a new role with specific permissions</p>
                                </div>
                            </div>
                            
                            <!-- Quick Stats -->
                            <div class="flex flex-wrap gap-4">
                                <div class="px-4 py-2 bg-gradient-to-r from-blue-100 to-blue-200 rounded-full">
                                    <span class="text-blue-800 font-medium">{{ $permissions->flatten()->count() }} Total Permissions</span>
                                </div>
                                <div class="px-4 py-2 bg-gradient-to-r from-purple-100 to-purple-200 rounded-full">
                                    <span class="text-purple-800 font-medium">{{ count($permissions) }} Permission Groups</span>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('admin.roles.index') }}" 
                           class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 font-bold rounded-xl hover:from-gray-200 hover:to-gray-300 transition-all duration-300 transform hover:-translate-y-1">
                            <i class="fas fa-arrow-left"></i>
                            Back to Roles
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
                                <div class="text-xs text-gray-500">Role details</div>
                            </div>
                        </div>
                        
                        <div class="w-16 h-1 bg-gradient-to-r from-blue-600 to-purple-600 mx-4 rounded-full"></div>
                        
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-purple-500 to-purple-600 text-white flex items-center justify-center">
                                <span class="font-bold">2</span>
                            </div>
                            <div class="ml-3">
                                <div class="text-sm font-bold text-purple-600">Permissions</div>
                                <div class="text-xs text-gray-500">Access levels</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Form -->
        <section class="py-6">
            <div class="container mx-auto px-4">
                <form action="{{ route('admin.roles.store') }}" method="POST">
                    @csrf
                    
                    <div class="max-w-4xl mx-auto">
                        <!-- Basic Information Card -->
                        <div class="bg-gradient-to-b from-white to-blue-50 rounded-2xl shadow-xl overflow-hidden border border-blue-100 mb-8 slide-in-left" style="--slide-delay: 0.3s">
                            <div class="px-8 py-6 bg-gradient-to-r from-blue-50 to-white border-b border-blue-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                        <i class="fas fa-info-circle text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-xl font-bold text-gray-900">Basic Information</h2>
                                        <p class="text-gray-600">Role name and access type</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <!-- Name Field -->
                                    <div>
                                        <label for="name" class="block text-sm font-bold text-gray-700 mb-3">
                                            <i class="fas fa-tag mr-2 text-blue-500"></i>
                                            Role Name *
                                        </label>
                                        <div class="relative">
                                            <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                                   class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300"
                                                   placeholder="e.g., manager, moderator">
                                            <div class="absolute right-4 top-4">
                                                <i class="fas fa-user-shield text-gray-400"></i>
                                            </div>
                                        </div>
                                        @error('name')
                                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                                <i class="fas fa-exclamation-circle mr-2"></i>
                                                {{ $message }}
                                            </p>
                                        @enderror
                                        <div class="mt-3 p-3 bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg">
                                            <div class="flex items-center text-sm text-blue-700">
                                                <i class="fas fa-info-circle mr-2 text-blue-500"></i>
                                                <span>Use lowercase letters and underscores only</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Guard Name Field -->
                                    <div>
                                        <label for="guard_name" class="block text-sm font-bold text-gray-700 mb-3">
                                            <i class="fas fa-shield-alt mr-2 text-purple-500"></i>
                                            Guard Name
                                        </label>
                                        <div class="relative">
                                            <select id="guard_name" name="guard_name"
                                                    class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all duration-300 appearance-none">
                                                <option value="web" selected>Web Guard</option>
                                                <option value="api">API Guard</option>
                                            </select>
                                            <div class="absolute right-4 top-4 pointer-events-none">
                                                <i class="fas fa-chevron-down text-gray-400"></i>
                                            </div>
                                        </div>
                                        @error('guard_name')
                                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                                <i class="fas fa-exclamation-circle mr-2"></i>
                                                {{ $message }}
                                            </p>
                                        @enderror
                                        <div class="mt-3 p-3 bg-gradient-to-r from-purple-50 to-purple-100 rounded-lg">
                                            <div class="flex items-center text-sm text-purple-700">
                                                <i class="fas fa-info-circle mr-2 text-purple-500"></i>
                                                <span>Select where this role can be used</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Permissions Card -->
                        <div class="bg-gradient-to-b from-white to-purple-50 rounded-2xl shadow-xl overflow-hidden border border-purple-100 mb-8 slide-in-right" style="--slide-delay: 0.4s">
                            <div class="px-8 py-6 bg-gradient-to-r from-purple-50 to-white border-b border-purple-200">
                                <div class="flex flex-col md:flex-row md:items-center justify-between">
                                    <div class="flex items-center gap-4 mb-4 md:mb-0">
                                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-purple-500 to-pink-600 flex items-center justify-center">
                                            <i class="fas fa-key text-white"></i>
                                        </div>
                                        <div>
                                            <h2 class="text-xl font-bold text-gray-900">Permissions Assignment</h2>
                                            <p class="text-gray-600">Select access permissions for this role</p>
                                        </div>
                                    </div>
                                    
                                    <!-- Select All Toggle -->
                                    <div class="flex items-center px-4 py-2 bg-gradient-to-r from-purple-100 to-purple-200 rounded-full cursor-pointer select-all-container hover:from-purple-200 hover:to-purple-300 transition-all duration-300">
                                        <input type="checkbox" id="selectAll" class="h-5 w-5 text-purple-600 focus:ring-purple-500 border-gray-300 rounded cursor-pointer">
                                        <label for="selectAll" class="ml-2 text-sm font-bold text-purple-700 cursor-pointer">
                                            Select All Permissions
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                <!-- Permission Groups -->
                                <div class="space-y-6">
                                    @foreach($permissions as $group => $groupPermissions)
                                    <div class="bg-gradient-to-r from-gray-50 to-white rounded-xl border-2 border-gray-200 p-6 permission-group hover:border-purple-400 transition-all duration-300">
                                        <!-- Group Header -->
                                        <div class="flex items-center mb-4 p-3 bg-gradient-to-r from-purple-50 to-purple-100 rounded-lg">
                                            <input type="checkbox" id="group_{{ $group }}" 
                                                   class="group-selector h-5 w-5 text-purple-600 focus:ring-purple-500 border-gray-300 rounded cursor-pointer">
                                            <label for="group_{{ $group }}" class="ml-3 font-bold text-gray-900 capitalize cursor-pointer flex items-center gap-2">
                                                <i class="fas fa-folder text-purple-500"></i>
                                                {{ str_replace('_', ' ', $group) }}
                                                <span class="text-xs font-normal text-purple-600 bg-purple-100 px-2 py-1 rounded-full ml-2">
                                                    {{ count($groupPermissions) }} permissions
                                                </span>
                                            </label>
                                        </div>
                                        
                                        <!-- Permissions Grid -->
                                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                                            @foreach($groupPermissions as $permission)
                                            <div class="flex items-center p-3 bg-gradient-to-r from-gray-50 to-white rounded-lg border border-gray-200 hover:border-blue-300 hover:shadow-sm transition-all duration-200 permission-item">
                                                <input type="checkbox" id="permission_{{ $permission->id }}" 
                                                       name="permissions[]" value="{{ $permission->id }}"
                                                       class="permission-checkbox h-5 w-5 text-blue-600 focus:ring-blue-500 border-gray-300 rounded cursor-pointer"
                                                       {{ in_array($permission->id, old('permissions', [])) ? 'checked' : '' }}>
                                                <label for="permission_{{ $permission->id }}" 
                                                       class="ml-3 text-sm text-gray-700 cursor-pointer flex items-center gap-2">
                                                    <i class="fas fa-key text-blue-400 text-xs"></i>
                                                    {{ str_replace('.', ' ∙ ', $permission->name) }}
                                                </label>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                
                                @error('permissions')
                                    <div class="mt-6 p-4 bg-gradient-to-r from-red-50 to-red-100 rounded-xl border border-red-200">
                                        <div class="flex items-center text-red-600">
                                            <i class="fas fa-exclamation-circle mr-3 text-lg"></i>
                                            <div>
                                                <p class="font-bold">{{ $message }}</p>
                                                <p class="text-sm">Please select at least one permission</p>
                                            </div>
                                        </div>
                                    </div>
                                @enderror
                                
                                <!-- Permission Summary -->
                                <div class="mt-8 p-6 bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl">
                                    <div class="flex items-start">
                                        <i class="fas fa-info-circle text-blue-600 text-2xl mr-4 mt-1"></i>
                                        <div>
                                            <h4 class="font-bold text-blue-800 mb-2">Permission Guidelines</h4>
                                            <ul class="text-blue-700 space-y-2">
                                                <li class="flex items-center">
                                                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                                    <span>Select permissions based on the role's responsibilities</span>
                                                </li>
                                                <li class="flex items-center">
                                                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                                    <span>Start with minimal permissions and add as needed</span>
                                                </li>
                                                <li class="flex items-center">
                                                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                                    <span>Review permission assignments regularly</span>
                                                </li>
                                                <li class="flex items-center">
                                                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                                    <span>Use groups to organize related permissions</span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="bg-gradient-to-b from-white to-gray-50 rounded-2xl shadow-xl overflow-hidden border border-gray-200 slide-in-up" style="--slide-delay: 0.5s">
                            <div class="p-8">
                                <div class="flex flex-col md:flex-row items-center justify-between">
                                    <div class="mb-4 md:mb-0">
                                        <div class="flex items-center text-gray-700">
                                            <i class="fas fa-exclamation-circle text-yellow-500 mr-3 text-xl"></i>
                                            <div>
                                                <p class="font-bold">All fields marked with * are required</p>
                                                <p class="text-sm text-gray-600">Review permissions before creating the role</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="flex space-x-4">
                                        <a href="{{ route('admin.roles.index') }}" 
                                           class="px-8 py-4 border-2 border-gray-300 text-gray-700 font-bold rounded-xl hover:bg-gray-50 hover:border-gray-400 transition-all duration-300 transform hover:-translate-y-1">
                                            <i class="fas fa-times mr-2"></i>
                                            Cancel
                                        </a>
                                        <button type="submit"
                                                class="px-8 py-4 bg-gradient-to-r from-purple-500 to-pink-600 text-white font-bold rounded-xl hover:from-purple-600 hover:to-pink-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 group">
                                            <i class="fas fa-plus-circle mr-2 group-hover:rotate-180 transition-transform duration-500"></i>
                                            Create Role
                                            <i class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Role Summary -->
                                <div class="mt-8 pt-6 border-t border-gray-200">
                                    <h4 class="text-lg font-bold text-gray-900 mb-4">Role Preview</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-5 rounded-xl">
                                            <div class="flex items-center mb-3">
                                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center mr-4">
                                                    <i class="fas fa-user-shield text-white"></i>
                                                </div>
                                                <div>
                                                    <div class="font-bold text-blue-800" id="previewName">Role Name</div>
                                                    <div class="text-sm text-blue-700" id="previewGuard">web guard</div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="bg-gradient-to-r from-purple-50 to-purple-100 p-5 rounded-xl">
                                            <div class="flex items-center mb-3">
                                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-purple-500 to-purple-600 flex items-center justify-center mr-4">
                                                    <i class="fas fa-key text-white"></i>
                                                </div>
                                                <div>
                                                    <div class="font-bold text-purple-800" id="previewCount">0 Permissions</div>
                                                    <div class="text-sm text-purple-700">Selected for this role</div>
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
    
    /* Permission item hover effect */
    .permission-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }
    
    .permission-group:hover {
        box-shadow: 0 10px 30px rgba(147, 51, 234, 0.1);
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
        background: linear-gradient(to bottom, #3b82f6, #8b5cf6);
        border-radius: 4px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(to bottom, #2563eb, #7c3aed);
    }
</style>

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // DOM Elements
        const selectAllCheckbox = document.getElementById('selectAll');
        const groupSelectors = document.querySelectorAll('.group-selector');
        const permissionCheckboxes = document.querySelectorAll('.permission-checkbox');
        const roleNameInput = document.getElementById('name');
        const guardSelect = document.getElementById('guard_name');
        const previewName = document.getElementById('previewName');
        const previewGuard = document.getElementById('previewGuard');
        const previewCount = document.getElementById('previewCount');
        
        // Update role preview
        function updateRolePreview() {
            const name = roleNameInput.value.trim() || 'Role Name';
            const guard = guardSelect.value === 'web' ? 'web guard' : 'api guard';
            const selectedCount = document.querySelectorAll('.permission-checkbox:checked').length;
            
            previewName.textContent = name;
            previewGuard.textContent = guard;
            previewCount.textContent = `${selectedCount} Permission${selectedCount !== 1 ? 's' : ''}`;
        }
        
        // Initial preview update
        updateRolePreview();
        
        // Update preview on input changes
        roleNameInput.addEventListener('input', updateRolePreview);
        guardSelect.addEventListener('change', updateRolePreview);
        
        // Select all permissions functionality
        selectAllCheckbox.addEventListener('change', function() {
            const isChecked = this.checked;
            
            permissionCheckboxes.forEach(checkbox => {
                checkbox.checked = isChecked;
            });
            
            groupSelectors.forEach(selector => {
                selector.checked = isChecked;
                selector.indeterminate = false;
            });
            
            updateRolePreview();
        });
        
        // Group selector functionality
        groupSelectors.forEach(selector => {
            selector.addEventListener('change', function() {
                const groupBox = this.closest('.permission-group');
                const checkboxes = groupBox.querySelectorAll('.permission-checkbox');
                
                checkboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
                
                updateSelectAllState();
                updateRolePreview();
            });
        });
        
        // Update group selector when individual permissions change
        permissionCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const groupBox = this.closest('.permission-group');
                const groupSelector = groupBox.querySelector('.group-selector');
                const checkboxes = groupBox.querySelectorAll('.permission-checkbox');
                const allChecked = Array.from(checkboxes).every(cb => cb.checked);
                const anyChecked = Array.from(checkboxes).some(cb => cb.checked);
                
                groupSelector.checked = allChecked;
                groupSelector.indeterminate = anyChecked && !allChecked;
                
                updateSelectAllState();
                updateRolePreview();
            });
        });
        
        // Update select all checkbox state
        function updateSelectAllState() {
            const allChecked = Array.from(permissionCheckboxes).every(cb => cb.checked);
            const anyChecked = Array.from(permissionCheckboxes).some(cb => cb.checked);
            
            selectAllCheckbox.checked = allChecked;
            selectAllCheckbox.indeterminate = anyChecked && !allChecked;
        }
        
        // Form validation on submit
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const roleName = roleNameInput.value.trim();
            const selectedPermissions = document.querySelectorAll('.permission-checkbox:checked');
            
            // Validate role name
            if (!roleName) {
                e.preventDefault();
                showError('Role name is required', roleNameInput);
                return false;
            }
            
            // Validate permissions
            if (selectedPermissions.length === 0) {
                e.preventDefault();
                showError('Please select at least one permission', selectAllCheckbox);
                return false;
            }
            
            return true;
        });
        
        function showError(message, element) {
            // Create error message
            const errorDiv = document.createElement('div');
            errorDiv.className = 'mt-2 p-3 bg-gradient-to-r from-red-50 to-red-100 text-red-700 rounded-lg flex items-center';
            errorDiv.innerHTML = `
                <i class="fas fa-exclamation-circle mr-3 text-red-500"></i>
                <span>${message}</span>
            `;
            
            // Insert after the element
            element.parentNode.insertBefore(errorDiv, element.nextSibling);
            
            // Scroll to error
            errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            // Add shake animation to element
            element.style.animation = 'shake 0.5s';
            setTimeout(() => {
                element.style.animation = '';
            }, 500);
            
            // Remove error after 5 seconds
            setTimeout(() => {
                errorDiv.remove();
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
        
        // Add hover effects to permission items
        permissionCheckboxes.forEach(checkbox => {
            const item = checkbox.closest('.permission-item');
            item.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-4px)';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    });
</script>
@endsection