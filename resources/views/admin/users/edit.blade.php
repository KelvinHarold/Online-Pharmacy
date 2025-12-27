@extends('layouts.admin')

@section('title', 'Edit User')
@section('page-title', 'Edit User')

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
                                <div class="w-14 h-14 rounded-full bg-gradient-to-r from-yellow-500 to-orange-600 flex items-center justify-center">
                                    <i class="fas fa-user-edit text-white text-xl"></i>
                                </div>
                                <div>
                                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900">Edit User</h1>
                                    <p class="text-gray-600 mt-2">Update user information and permissions</p>
                                </div>
                            </div>
                            
                            <!-- User Info Badge -->
                            <div class="inline-flex items-center gap-3 px-4 py-2 bg-gradient-to-r from-blue-100 to-blue-200 rounded-xl">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                    <i class="fas fa-user text-white text-xs"></i>
                                </div>
                                <div>
                                    <span class="font-medium text-blue-800">{{ $user->name }}</span>
                                    <span class="text-sm text-blue-600 ml-2">{{ $user->email }}</span>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('admin.users.index') }}" 
                           class="inline-flex items-center gap-2 px-5 py-3 bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 font-medium rounded-xl hover:from-gray-200 hover:to-gray-300 transition-all duration-300 transform hover:-translate-y-1">
                            <i class="fas fa-arrow-left"></i>
                            Back to Users
                        </a>
                    </div>
                    
                    <!-- Progress Steps -->
                    <div class="flex items-center justify-center max-w-2xl mx-auto mb-8 slide-in-up" style="--slide-delay: 0.2s">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 text-white flex items-center justify-center">
                                <span class="font-bold">1</span>
                            </div>
                            <div class="ml-3">
                                <div class="text-sm font-bold text-blue-600">Personal Info</div>
                                <div class="text-xs text-gray-500">Update details</div>
                            </div>
                        </div>
                        
                        <div class="w-16 h-1 bg-gradient-to-r from-blue-600 to-green-600 mx-4 rounded-full"></div>
                        
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-green-500 to-green-600 text-white flex items-center justify-center">
                                <span class="font-bold">2</span>
                            </div>
                            <div class="ml-3">
                                <div class="text-sm font-bold text-green-600">Password</div>
                                <div class="text-xs text-gray-500">Optional change</div>
                            </div>
                        </div>
                        
                        <div class="w-16 h-1 bg-gradient-to-r from-green-600 to-purple-600 mx-4 rounded-full"></div>
                        
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-purple-500 to-purple-600 text-white flex items-center justify-center">
                                <span class="font-bold">3</span>
                            </div>
                            <div class="ml-3">
                                <div class="text-sm font-bold text-purple-600">Roles</div>
                                <div class="text-xs text-gray-500">Permissions</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Form -->
        <section class="py-6">
            <div class="container mx-auto px-4">
                <form action="{{ route('admin.users.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="max-w-4xl mx-auto">
                        <!-- Personal Information Card -->
                        <div class="bg-gradient-to-b from-white to-blue-50 rounded-2xl shadow-xl overflow-hidden border border-blue-100 mb-8 slide-in-left" style="--slide-delay: 0.3s">
                            <div class="px-8 py-6 bg-gradient-to-r from-blue-50 to-white border-b border-blue-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                        <i class="fas fa-user-circle text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-xl font-bold text-gray-900">Personal Information</h2>
                                        <p class="text-gray-600">Update user details</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <!-- Name Field -->
                                    <div>
                                        <label for="name" class="block text-sm font-bold text-gray-700 mb-3">
                                            <i class="fas fa-user mr-2 text-blue-500"></i>
                                            Full Name *
                                        </label>
                                        <div class="relative">
                                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                                                   class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300"
                                                   placeholder="Enter full name">
                                            <div class="absolute right-4 top-4">
                                                <i class="fas fa-user text-gray-400"></i>
                                            </div>
                                        </div>
                                        @error('name')
                                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                                <i class="fas fa-exclamation-circle mr-2"></i>
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>
                                    
                                    <!-- Email Field -->
                                    <div>
                                        <label for="email" class="block text-sm font-bold text-gray-700 mb-3">
                                            <i class="fas fa-envelope mr-2 text-blue-500"></i>
                                            Email Address *
                                        </label>
                                        <div class="relative">
                                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                                                   class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300"
                                                   placeholder="user@example.com">
                                            <div class="absolute right-4 top-4">
                                                <i class="fas fa-envelope text-gray-400"></i>
                                            </div>
                                        </div>
                                        @error('email')
                                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                                <i class="fas fa-exclamation-circle mr-2"></i>
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>
                                    
                                    <!-- Phone Field -->
                                    <div>
                                        <label for="phone" class="block text-sm font-bold text-gray-700 mb-3">
                                            <i class="fas fa-phone mr-2 text-green-500"></i>
                                            Phone Number
                                        </label>
                                        <div class="relative">
                                            <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                                                   class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-300"
                                                   placeholder="+1234567890">
                                            <div class="absolute right-4 top-4">
                                                <i class="fas fa-phone text-gray-400"></i>
                                            </div>
                                        </div>
                                        @error('phone')
                                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                                <i class="fas fa-exclamation-circle mr-2"></i>
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>
                                    
                                    <!-- Gender Field -->
                                    <div>
                                        <label for="gender" class="block text-sm font-bold text-gray-700 mb-3">
                                            <i class="fas fa-venus-mars mr-2 text-purple-500"></i>
                                            Gender
                                        </label>
                                        <div class="relative">
                                            <select id="gender" name="gender"
                                                    class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all duration-300 appearance-none">
                                                <option value="">Select Gender</option>
                                                <option value="male" {{ (old('gender', $user->gender) == 'male') ? 'selected' : '' }}>Male</option>
                                                <option value="female" {{ (old('gender', $user->gender) == 'female') ? 'selected' : '' }}>Female</option>
                                                <option value="other" {{ (old('gender', $user->gender) == 'other') ? 'selected' : '' }}>Other</option>
                                            </select>
                                            <div class="absolute right-4 top-4 pointer-events-none">
                                                <i class="fas fa-chevron-down text-gray-400"></i>
                                            </div>
                                        </div>
                                        @error('gender')
                                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                                <i class="fas fa-exclamation-circle mr-2"></i>
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>
                                    
                                    <!-- Date of Birth Field -->
                                    <div>
                                        <label for="date_of_birth" class="block text-sm font-bold text-gray-700 mb-3">
                                            <i class="fas fa-birthday-cake mr-2 text-yellow-500"></i>
                                            Date of Birth
                                        </label>
                                        <div class="relative">
                                            <input type="date" id="date_of_birth" name="date_of_birth" 
                                                   value="{{ old('date_of_birth', $user->date_of_birth ? $user->date_of_birth->format('Y-m-d') : '') }}"
                                                   class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-all duration-300">
                                            <div class="absolute right-4 top-4">
                                                <i class="fas fa-calendar-alt text-gray-400"></i>
                                            </div>
                                        </div>
                                        @error('date_of_birth')
                                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                                <i class="fas fa-exclamation-circle mr-2"></i>
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>
                                    
                                    <!-- Address Field -->
                                    <div class="md:col-span-2">
                                        <label for="address" class="block text-sm font-bold text-gray-700 mb-3">
                                            <i class="fas fa-map-marker-alt mr-2 text-red-500"></i>
                                            Address
                                        </label>
                                        <div class="relative">
                                            <textarea id="address" name="address" rows="3"
                                                      class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-300 resize-none"
                                                      placeholder="Enter complete address">{{ old('address', $user->address) }}</textarea>
                                            <div class="absolute right-4 top-4">
                                                <i class="fas fa-home text-gray-400"></i>
                                            </div>
                                        </div>
                                        @error('address')
                                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                                <i class="fas fa-exclamation-circle mr-2"></i>
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Password Change Card -->
                        <div class="bg-gradient-to-b from-white to-green-50 rounded-2xl shadow-xl overflow-hidden border border-green-100 mb-8 slide-in-right" style="--slide-delay: 0.4s">
                            <div class="px-8 py-6 bg-gradient-to-r from-green-50 to-white border-b border-green-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-green-500 to-emerald-600 flex items-center justify-center">
                                        <i class="fas fa-key text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-xl font-bold text-gray-900">Change Password</h2>
                                        <p class="text-gray-600">Optional password update</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                <div class="mb-6 p-4 bg-gradient-to-r from-yellow-50 to-orange-100 rounded-xl border border-yellow-200">
                                    <div class="flex items-center">
                                        <i class="fas fa-info-circle text-yellow-500 text-xl mr-3"></i>
                                        <p class="text-yellow-700">
                                            Leave password fields blank if you don't want to change the password
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <!-- Password Field -->
                                    <div>
                                        <label for="password" class="block text-sm font-bold text-gray-700 mb-3">
                                            <i class="fas fa-lock mr-2 text-green-500"></i>
                                            New Password
                                        </label>
                                        <div class="relative">
                                            <input type="password" id="password" name="password"
                                                   class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-300 password-toggle"
                                                   placeholder="••••••••">
                                            <div class="absolute right-4 top-4 cursor-pointer toggle-password">
                                                <i class="fas fa-eye text-gray-400 hover:text-green-500"></i>
                                            </div>
                                        </div>
                                        @error('password')
                                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                                <i class="fas fa-exclamation-circle mr-2"></i>
                                                {{ $message }}
                                            </p>
                                        @enderror
                                        <div class="mt-3 p-3 bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg">
                                            <div class="flex items-center text-sm text-blue-700">
                                                <i class="fas fa-info-circle mr-2 text-blue-500"></i>
                                                <span>Minimum 8 characters</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Confirm Password Field -->
                                    <div>
                                        <label for="password_confirmation" class="block text-sm font-bold text-gray-700 mb-3">
                                            <i class="fas fa-lock mr-2 text-green-500"></i>
                                            Confirm New Password
                                        </label>
                                        <div class="relative">
                                            <input type="password" id="password_confirmation" name="password_confirmation"
                                                   class="w-full px-5 py-4 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-300 password-toggle"
                                                   placeholder="••••••••">
                                            <div class="absolute right-4 top-4 cursor-pointer toggle-password">
                                                <i class="fas fa-eye text-gray-400 hover:text-green-500"></i>
                                            </div>
                                        </div>
                                        @error('password_confirmation')
                                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                                <i class="fas fa-exclamation-circle mr-2"></i>
                                                {{ $message }}
                                            </p>
                                        @enderror
                                        <div class="mt-3 p-3 bg-gradient-to-r from-green-50 to-green-100 rounded-lg">
                                            <div class="flex items-center text-sm text-green-700">
                                                <i class="fas fa-check-circle mr-2 text-green-500"></i>
                                                <span>Passwords must match</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Current User Info -->
                                <div class="mt-8 p-6 bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center mr-4">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-gray-900">Current User Status</h4>
                                                <p class="text-sm text-gray-600">Last updated: {{ $user->updated_at->diffForHumans() }}</p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-sm font-bold text-gray-700">Account Created</div>
                                            <div class="text-xs text-gray-500">{{ $user->created_at->format('M d, Y') }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Roles Assignment Card -->
                        <div class="bg-gradient-to-b from-white to-purple-50 rounded-2xl shadow-xl overflow-hidden border border-purple-100 mb-8 slide-in-left" style="--slide-delay: 0.5s">
                            <div class="px-8 py-6 bg-gradient-to-r from-purple-50 to-white border-b border-purple-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-purple-500 to-pink-600 flex items-center justify-center">
                                        <i class="fas fa-user-shield text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-xl font-bold text-gray-900">Roles Assignment *</h2>
                                        <p class="text-gray-600">Update user permissions and access levels</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                <!-- Current Roles -->
                                <div class="mb-8">
                                    <h4 class="text-lg font-bold text-gray-900 mb-4">Current Roles</h4>
                                    <div class="flex flex-wrap gap-3">
                                        @foreach($user->roles as $role)
                                        <div class="px-4 py-2 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-full flex items-center gap-2">
                                            <i class="fas fa-shield-alt"></i>
                                            <span class="font-medium">{{ $role->name }}</span>
                                            <span class="text-xs bg-white/20 px-2 py-1 rounded-full">
                                                {{ $role->permissions->count() }} perms
                                            </span>
                                        </div>
                                        @endforeach
                                        @if($user->roles->isEmpty())
                                        <div class="px-4 py-2 bg-gradient-to-r from-gray-400 to-gray-500 text-white rounded-full">
                                            <i class="fas fa-exclamation-circle mr-2"></i>
                                            No roles assigned
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                
                                <!-- Assign New Roles -->
                                <div>
                                    <h4 class="text-lg font-bold text-gray-900 mb-4">Assign New Roles</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                        @foreach($roles as $role)
                                        <div class="bg-gradient-to-r from-gray-50 to-white rounded-xl p-6 border-2 {{ in_array($role->id, old('roles', $user->roles->pluck('id')->toArray())) ? 'border-purple-400' : 'border-gray-200' }} hover:border-purple-400 transition-all duration-300 transform hover:-translate-y-1 role-checkbox">
                                            <label for="role_{{ $role->id }}" class="cursor-pointer">
                                                <div class="flex items-start">
                                                    <input type="checkbox" id="role_{{ $role->id }}" name="roles[]" value="{{ $role->id }}"
                                                           class="h-5 w-5 text-purple-600 focus:ring-purple-500 border-gray-300 rounded mt-1"
                                                           {{ in_array($role->id, old('roles', $user->roles->pluck('id')->toArray())) ? 'checked' : '' }}>
                                                    <div class="ml-4 flex-1">
                                                        <div class="flex items-center justify-between">
                                                            <div>
                                                                <h4 class="font-bold {{ in_array($role->id, old('roles', $user->roles->pluck('id')->toArray())) ? 'text-purple-700' : 'text-gray-900' }}">{{ $role->name }}</h4>
                                                                <div class="text-sm text-gray-600 mt-1">
                                                                    <i class="fas fa-shield-alt {{ in_array($role->id, old('roles', $user->roles->pluck('id')->toArray())) ? 'text-purple-500' : 'text-gray-400' }} text-xs mr-2"></i>
                                                                    {{ $role->permissions->count() }} permissions
                                                                </div>
                                                            </div>
                                                            <div class="{{ in_array($role->id, old('roles', $user->roles->pluck('id')->toArray())) ? 'text-purple-600' : 'text-gray-300' }}">
                                                                <i class="fas fa-check-circle"></i>
                                                            </div>
                                                        </div>
                                                        <div class="mt-4">
                                                            <div class="text-xs text-gray-500">Access to:</div>
                                                            <div class="mt-2 flex flex-wrap gap-1">
                                                                @php
                                                                    $permissionNames = $role->permissions->take(3)->pluck('name')->toArray();
                                                                @endphp
                                                                @foreach($permissionNames as $permission)
                                                                <span class="px-2 py-1 bg-purple-100 text-purple-700 text-xs rounded">
                                                                    {{ Str::limit($permission, 15) }}
                                                                </span>
                                                                @endforeach
                                                                @if($role->permissions->count() > 3)
                                                                    <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">
                                                                        +{{ $role->permissions->count() - 3 }} more
                                                                    </span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                        @endforeach
                                    </div>
                                    @error('roles')
                                        <div class="mt-4 p-4 bg-gradient-to-r from-red-50 to-red-100 rounded-xl border border-red-200">
                                            <div class="flex items-center text-red-600">
                                                <i class="fas fa-exclamation-circle mr-3"></i>
                                                <div>
                                                    <p class="font-bold">{{ $message }}</p>
                                                    <p class="text-sm">Please select at least one role</p>
                                                </div>
                                            </div>
                                        </div>
                                    @enderror
                                </div>
                                
                                <!-- Role Information -->
                                <div class="mt-8 p-6 bg-gradient-to-r from-purple-50 to-purple-100 rounded-xl">
                                    <div class="flex items-start">
                                        <i class="fas fa-info-circle text-purple-600 text-xl mr-4 mt-1"></i>
                                        <div>
                                            <h4 class="font-bold text-purple-800 mb-2">Role Information</h4>
                                            <p class="text-purple-700">
                                                Each role has different permissions and access levels. 
                                                <span class="font-bold">Admin</span> has full access, 
                                                <span class="font-bold">Staff</span> can manage orders and medicines, 
                                                <span class="font-bold">Customer</span> can only place orders.
                                            </p>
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
                                                <p class="text-sm text-gray-600">Optional fields can be left empty</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="flex space-x-4">
                                        <a href="{{ route('admin.users.show', $user) }}" 
                                           class="px-8 py-4 border-2 border-gray-300 text-gray-700 font-bold rounded-xl hover:bg-gray-50 hover:border-gray-400 transition-all duration-300 transform hover:-translate-y-1">
                                            <i class="fas fa-times mr-2"></i>
                                            Cancel
                                        </a>
                                        <button type="submit"
                                                class="px-8 py-4 bg-gradient-to-r from-yellow-500 to-orange-600 text-white font-bold rounded-xl hover:from-yellow-600 hover:to-orange-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 group">
                                            <i class="fas fa-save mr-2 group-hover:rotate-12 transition-transform"></i>
                                            Update User Account
                                            <i class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Update Summary -->
                                <div class="mt-8 pt-6 border-t border-gray-200">
                                    <h4 class="text-lg font-bold text-gray-900 mb-4">Update Summary</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-5 rounded-xl">
                                            <div class="flex items-center mb-3">
                                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center mr-4">
                                                    <i class="fas fa-history text-white"></i>
                                                </div>
                                                <div>
                                                    <div class="font-bold text-blue-800">Last Updated</div>
                                                    <div class="text-sm text-blue-700">{{ $user->updated_at->diffForHumans() }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="bg-gradient-to-r from-green-50 to-green-100 p-5 rounded-xl">
                                            <div class="flex items-center mb-3">
                                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-green-500 to-emerald-600 flex items-center justify-center mr-4">
                                                    <i class="fas fa-user-check text-white"></i>
                                                </div>
                                                <div>
                                                    <div class="font-bold text-green-800">Account Status</div>
                                                    <div class="text-sm text-green-700">{{ $user->email_verified_at ? 'Verified' : 'Not Verified' }}</div>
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
    
    /* Role checkbox hover effect */
    .role-checkbox:hover {
        box-shadow: 0 10px 25px rgba(147, 51, 234, 0.1);
    }
    
    .role-checkbox input:checked + div {
        border-color: #8b5cf6;
    }
    
    .role-checkbox input:checked + div h4 {
        color: #8b5cf6;
    }
    
    /* Password toggle */
    .toggle-password:hover i {
        transform: scale(1.1);
        transition: transform 0.2s;
    }
    
    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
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
        // Password visibility toggle
        const toggleButtons = document.querySelectorAll('.toggle-password');
        toggleButtons.forEach(button => {
            button.addEventListener('click', function() {
                const input = this.parentElement.querySelector('input');
                const icon = this.querySelector('i');
                
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                    icon.classList.add('text-green-500');
                } else {
                    input.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                    icon.classList.remove('text-green-500');
                }
            });
        });
        
        // Role checkbox selection effect
        const roleCheckboxes = document.querySelectorAll('.role-checkbox');
        roleCheckboxes.forEach(box => {
            const checkbox = box.querySelector('input[type="checkbox"]');
            
            box.addEventListener('click', function(e) {
                if (e.target !== checkbox) {
                    checkbox.checked = !checkbox.checked;
                    
                    // Trigger change event
                    const event = new Event('change');
                    checkbox.dispatchEvent(event);
                }
            });
            
            checkbox.addEventListener('change', function() {
                if (this.checked) {
                    box.classList.add('border-purple-400');
                    box.style.transform = 'translateY(-4px)';
                    box.querySelector('h4').classList.add('text-purple-700');
                    box.querySelector('h4').classList.remove('text-gray-900');
                    box.querySelector('.fa-shield-alt').classList.add('text-purple-500');
                    box.querySelector('.fa-shield-alt').classList.remove('text-gray-400');
                    box.querySelector('.fa-check-circle').classList.add('text-purple-600');
                    box.querySelector('.fa-check-circle').classList.remove('text-gray-300');
                } else {
                    box.classList.remove('border-purple-400');
                    box.style.transform = 'translateY(0)';
                    box.querySelector('h4').classList.remove('text-purple-700');
                    box.querySelector('h4').classList.add('text-gray-900');
                    box.querySelector('.fa-shield-alt').classList.remove('text-purple-500');
                    box.querySelector('.fa-shield-alt').classList.add('text-gray-400');
                    box.querySelector('.fa-check-circle').classList.remove('text-purple-600');
                    box.querySelector('.fa-check-circle').classList.add('text-gray-300');
                }
            });
        });
        
        // Form validation on submit
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('password_confirmation');
            const roles = document.querySelectorAll('input[name="roles[]"]:checked');
            
            // Check password length if provided
            if (password.value && password.value.length < 8) {
                e.preventDefault();
                showError('Password must be at least 8 characters long.', password);
                return false;
            }
            
            // Check password match if provided
            if (password.value && password.value !== confirmPassword.value) {
                e.preventDefault();
                showError('Passwords do not match.', confirmPassword);
                return false;
            }
            
            // Check at least one role selected
            if (roles.length === 0) {
                e.preventDefault();
                showError('Please select at least one role.', document.querySelector('.role-checkbox'));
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
    });
</script>
@endsection