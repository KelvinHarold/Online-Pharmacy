@extends('layouts.admin')

@section('title', 'Role Details')
@section('page-title', 'Role Details')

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
                    <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between mb-8 gap-6">
                        <!-- Back Button -->
                        <a href="{{ route('admin.roles.index') }}" 
                           class="group inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 font-bold rounded-xl hover:from-gray-200 hover:to-gray-300 transition-all duration-300 transform hover:-translate-y-1 mb-4 lg:mb-0">
                            <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
                            Back to Roles
                        </a>
                        
                        <!-- Action Buttons -->
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('admin.roles.edit', $role) }}" 
                               class="group inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-bold rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                                <i class="fas fa-edit group-hover:rotate-12 transition-transform duration-300"></i>
                                Edit Role
                            </a>
                            @if(!in_array($role->name, ['admin', 'customer']))
                            <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" 
                                  onsubmit="return confirmDeleteRole('{{ $role->name }}');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="group inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-red-500 to-red-600 text-white font-bold rounded-xl hover:from-red-600 hover:to-red-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                                    <i class="fas fa-trash group-hover:shake transition-transform duration-300"></i>
                                    Delete Role
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Role Header Card -->
                    <div class="bg-gradient-to-r from-white to-blue-50 rounded-2xl shadow-xl border border-blue-100 p-8 slide-in-up" style="--slide-delay: 0.2s">
                        <div class="flex flex-col lg:flex-row items-center lg:items-start gap-8">
                            <!-- Role Icon -->
                            <div class="w-32 h-32 rounded-full 
                                @if($role->name == 'admin') bg-gradient-to-r from-purple-500 to-pink-600
                                @elseif($role->name == 'customer') bg-gradient-to-r from-green-500 to-teal-600
                                @else bg-gradient-to-r from-blue-500 to-cyan-600 @endif
                                flex items-center justify-center shadow-2xl">
                                <i class="fas fa-user-shield text-white text-5xl"></i>
                            </div>
                            
                            <!-- Role Info -->
                            <div class="flex-1">
                                <div class="flex flex-col lg:flex-row lg:items-center justify-between mb-6">
                                    <div>
                                        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2 capitalize">{{ $role->name }}</h1>
                                        <div class="flex items-center gap-4 flex-wrap">
                                            <div class="flex items-center text-gray-600">
                                                <i class="fas fa-shield-alt mr-2 text-blue-500"></i>
                                                <span class="font-medium">{{ $role->guard_name }} Guard</span>
                                            </div>
                                            <div class="flex items-center text-gray-600">
                                                <i class="fas fa-hashtag mr-2 text-gray-400"></i>
                                                <span>ID: {{ $role->id }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Status Badge -->
                                    <div class="mt-4 lg:mt-0">
                                        @if($role->name == 'admin')
                                        <span class="px-4 py-2 bg-gradient-to-r from-purple-100 to-pink-100 text-purple-800 font-bold rounded-full border border-purple-200">
                                            <i class="fas fa-crown mr-2"></i> Admin Role
                                        </span>
                                        @elseif($role->name == 'customer')
                                        <span class="px-4 py-2 bg-gradient-to-r from-green-100 to-teal-100 text-green-800 font-bold rounded-full border border-green-200">
                                            <i class="fas fa-users mr-2"></i> Customer Role
                                        </span>
                                        @else
                                        <span class="px-4 py-2 bg-gradient-to-r from-blue-100 to-cyan-100 text-blue-800 font-bold rounded-full border border-blue-200">
                                            <i class="fas fa-user-tag mr-2"></i> Custom Role
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                
                                <!-- Quick Stats -->
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    <!-- Permissions Card -->
                                    <div class="bg-gradient-to-r from-purple-50 to-purple-100 p-6 rounded-xl">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <div class="text-sm font-bold text-purple-800 mb-1">Permissions</div>
                                                <div class="text-3xl font-bold text-purple-900">{{ $role->permissions->count() }}</div>
                                            </div>
                                            <div class="w-14 h-14 rounded-full bg-gradient-to-r from-purple-500 to-purple-600 flex items-center justify-center">
                                                <i class="fas fa-key text-white text-xl"></i>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Users Card -->
                                    <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-6 rounded-xl">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <div class="text-sm font-bold text-blue-800 mb-1">Assigned Users</div>
                                                <div class="text-3xl font-bold text-blue-900">{{ $role->users->count() }}</div>
                                            </div>
                                            <div class="w-14 h-14 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                                <i class="fas fa-users text-white text-xl"></i>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Created Card -->
                                    <div class="bg-gradient-to-r from-green-50 to-green-100 p-6 rounded-xl">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <div class="text-sm font-bold text-green-800 mb-1">Created</div>
                                                <div class="text-lg font-bold text-green-900">{{ $role->created_at->format('M d, Y') }}</div>
                                            </div>
                                            <div class="w-14 h-14 rounded-full bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center">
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
                    <!-- Left Column - Role Details -->
                    <div class="lg:col-span-2">
                        <!-- Permissions Overview -->
                        <div class="bg-gradient-to-b from-white to-purple-50 rounded-2xl shadow-xl overflow-hidden border border-purple-100 mb-8 slide-in-left" style="--slide-delay: 0.3s">
                            <div class="px-8 py-6 bg-gradient-to-r from-purple-50 to-white border-b border-purple-200">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-purple-500 to-pink-600 flex items-center justify-center">
                                            <i class="fas fa-key text-white"></i>
                                        </div>
                                        <div>
                                            <h2 class="text-xl font-bold text-gray-900">Assigned Permissions</h2>
                                            <p class="text-gray-600">Permissions granted to this role</p>
                                        </div>
                                    </div>
                                    <span class="px-4 py-2 bg-gradient-to-r from-purple-500 to-purple-600 text-white font-bold rounded-full">
                                        {{ $role->permissions->count() }} total
                                    </span>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                @if($role->permissions->count() > 0)
                                    <!-- Permission Groups -->
                                    <div class="space-y-6">
                                        @php
                                            $groupedPermissions = $role->permissions->groupBy(function($permission) {
                                                return explode('.', $permission->name)[0] ?? 'general';
                                            });
                                        @endphp
                                        
                                        @foreach($groupedPermissions as $group => $permissions)
                                        <div class="bg-gradient-to-r from-gray-50 to-white rounded-xl border-2 border-gray-200 p-6 hover:border-purple-300 transition-all duration-300">
                                            <!-- Group Header -->
                                            <div class="flex items-center justify-between mb-4">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-purple-100 to-purple-200 flex items-center justify-center">
                                                        <i class="fas fa-folder text-purple-600"></i>
                                                    </div>
                                                    <h3 class="font-bold text-gray-900 capitalize">
                                                        {{ str_replace('_', ' ', $group) }}
                                                    </h3>
                                                </div>
                                                <span class="px-3 py-1 text-xs font-bold bg-gradient-to-r from-purple-100 to-purple-200 text-purple-800 rounded-full">
                                                    {{ $permissions->count() }} permission{{ $permissions->count() !== 1 ? 's' : '' }}
                                                </span>
                                            </div>
                                            
                                            <!-- Permissions List -->
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                                @foreach($permissions as $permission)
                                                <div class="flex items-center p-3 bg-gradient-to-r from-white to-gray-50 rounded-lg border border-gray-200 hover:border-purple-300 hover:shadow-sm transition-all duration-200 group">
                                                    <div class="w-8 h-8 rounded-full bg-gradient-to-r from-green-100 to-green-200 flex items-center justify-center mr-3 group-hover:from-green-200 group-hover:to-green-300 transition-all duration-300">
                                                        <i class="fas fa-check text-green-600 text-xs"></i>
                                                    </div>
                                                    <span class="text-sm text-gray-700 font-medium">
                                                        {{ str_replace('.', ' ∙ ', $permission->name) }}
                                                    </span>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    
                                    <!-- Summary -->
                                    <div class="mt-8 p-6 bg-gradient-to-r from-green-50 to-green-100 rounded-xl">
                                        <div class="flex items-start">
                                            <i class="fas fa-check-circle text-green-600 text-2xl mr-4 mt-1"></i>
                                            <div>
                                                <h4 class="font-bold text-green-800 mb-2">Permission Summary</h4>
                                                <ul class="text-green-700 space-y-2">
                                                    <li class="flex items-center">
                                                        <i class="fas fa-check mr-2 text-green-500"></i>
                                                        <span>This role has {{ $role->permissions->count() }} assigned permission{{ $role->permissions->count() !== 1 ? 's' : '' }}</span>
                                                    </li>
                                                    <li class="flex items-center">
                                                        <i class="fas fa-check mr-2 text-green-500"></i>
                                                        <span>Permissions are organized into {{ $groupedPermissions->count() }} categorie{{ $groupedPermissions->count() !== 1 ? 's' : '' }}</span>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <!-- Empty State -->
                                    <div class="text-center py-12">
                                        <div class="w-32 h-32 mx-auto bg-gradient-to-r from-gray-200 to-gray-300 rounded-full flex items-center justify-center mb-6">
                                            <i class="fas fa-lock text-gray-400 text-5xl"></i>
                                        </div>
                                        <h3 class="text-2xl font-bold text-gray-600 mb-3">No Permissions Assigned</h3>
                                        <p class="text-gray-500 mb-8 max-w-md mx-auto">This role doesn't have any permissions assigned yet.</p>
                                        <a href="{{ route('admin.roles.edit', $role) }}" 
                                           class="inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-purple-500 to-purple-600 text-white font-bold rounded-xl hover:from-purple-600 hover:to-purple-700 transition-all duration-300">
                                            <i class="fas fa-plus-circle"></i>
                                            Add Permissions
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- All Permissions Overview -->
                        @if(isset($allPermissions) && $allPermissions->count() > 0)
                        <div class="bg-gradient-to-b from-white to-blue-50 rounded-2xl shadow-xl overflow-hidden border border-blue-100 slide-in-left" style="--slide-delay: 0.4s">
                            <div class="px-8 py-6 bg-gradient-to-r from-blue-50 to-white border-b border-blue-200">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                        <i class="fas fa-list text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-xl font-bold text-gray-900">All System Permissions</h2>
                                        <p class="text-gray-600">Complete list of available permissions</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                <div class="space-y-6">
                                    @php
                                        $allGroupedPermissions = $allPermissions->groupBy(function($permission) {
                                            return explode('.', $permission->name)[0] ?? 'general';
                                        });
                                    @endphp
                                    
                                    @foreach($allGroupedPermissions as $group => $groupPermissions)
                                    <div class="bg-gradient-to-r from-gray-50 to-white rounded-xl border-2 border-gray-200 p-6 hover:border-blue-300 transition-all duration-300">
                                        <!-- Group Header -->
                                        <div class="flex items-center justify-between mb-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-100 to-blue-200 flex items-center justify-center">
                                                    <i class="fas fa-layer-group text-blue-600"></i>
                                                </div>
                                                <h3 class="font-bold text-gray-900 capitalize">
                                                    {{ str_replace('_', ' ', $group) }}
                                                </h3>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                @php
                                                    $assignedCount = $groupPermissions->filter(function($permission) use ($role) {
                                                        return $role->hasPermissionTo($permission);
                                                    })->count();
                                                @endphp
                                                <span class="px-3 py-1 text-xs font-bold bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800 rounded-full">
                                                    {{ $assignedCount }} assigned
                                                </span>
                                                <span class="px-3 py-1 text-xs font-bold bg-gradient-to-r from-gray-100 to-gray-200 text-gray-800 rounded-full">
                                                    {{ $groupPermissions->count() }} total
                                                </span>
                                            </div>
                                        </div>
                                        
                                        <!-- Permissions Grid -->
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                            @foreach($groupPermissions as $permission)
                                            <div class="flex items-center p-3 bg-gradient-to-r from-white to-gray-50 rounded-lg border {{ $role->hasPermissionTo($permission) ? 'border-green-300 bg-green-50' : 'border-gray-200' }} hover:shadow-sm transition-all duration-200">
                                                @if($role->hasPermissionTo($permission))
                                                <div class="w-8 h-8 rounded-full bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center mr-3">
                                                    <i class="fas fa-check text-white text-xs"></i>
                                                </div>
                                                <span class="text-sm text-gray-700 font-medium">
                                                    {{ $permission->name }}
                                                </span>
                                                @else
                                                <div class="w-8 h-8 rounded-full bg-gradient-to-r from-gray-200 to-gray-300 flex items-center justify-center mr-3">
                                                    <i class="fas fa-times text-gray-500 text-xs"></i>
                                                </div>
                                                <span class="text-sm text-gray-500">
                                                    {{ $permission->name }}
                                                </span>
                                                @endif
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                
                                <!-- System Summary -->
                                <div class="mt-8 p-6 bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl">
                                    <div class="flex items-start">
                                        <i class="fas fa-server text-blue-600 text-2xl mr-4 mt-1"></i>
                                        <div>
                                            <h4 class="font-bold text-blue-800 mb-2">System Summary</h4>
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                    <p class="text-blue-700">
                                                        <i class="fas fa-hashtag mr-2 text-blue-500"></i>
                                                        Total System Permissions: {{ $allPermissions->count() }}
                                                    </p>
                                                    <p class="text-blue-700">
                                                        <i class="fas fa-folder mr-2 text-blue-500"></i>
                                                        Permission Groups: {{ $allGroupedPermissions->count() }}
                                                    </p>
                                                </div>
                                                <div>
                                                    <p class="text-blue-700">
                                                        <i class="fas fa-percentage mr-2 text-blue-500"></i>
                                                        Assigned to this role: {{ number_format(($role->permissions->count() / $allPermissions->count() * 100), 1) }}%
                                                    </p>
                                                    <p class="text-blue-700">
                                                        <i class="fas fa-key mr-2 text-blue-500"></i>
                                                        Available: {{ $allPermissions->count() - $role->permissions->count() }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                    
                    <!-- Right Column - Sidebar -->
                    <div>
                        <!-- Role Information -->
                        <div class="bg-gradient-to-b from-white to-indigo-50 rounded-2xl shadow-xl overflow-hidden border border-indigo-100 mb-8 slide-in-right" style="--slide-delay: 0.3s">
                            <div class="px-6 py-5 bg-gradient-to-r from-indigo-50 to-white border-b border-indigo-200">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-indigo-500 to-indigo-600 flex items-center justify-center">
                                        <i class="fas fa-info-circle text-white"></i>
                                    </div>
                                    <h3 class="font-bold text-gray-900">Role Information</h3>
                                </div>
                            </div>
                            
                            <div class="p-6">
                                <div class="space-y-4">
                                    <div>
                                        <div class="text-sm font-bold text-gray-500 mb-1">Role Name</div>
                                        <div class="text-gray-900 capitalize font-medium">{{ $role->name }}</div>
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-gray-500 mb-1">Guard Name</div>
                                        <div class="text-gray-900 font-medium">{{ $role->guard_name }}</div>
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-gray-500 mb-1">Role ID</div>
                                        <div class="text-gray-900 font-medium">#{{ $role->id }}</div>
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-gray-500 mb-1">Created Date</div>
                                        <div class="text-gray-900 font-medium">{{ $role->created_at->format('M d, Y') }}</div>
                                        <div class="text-xs text-gray-500">{{ $role->created_at->format('h:i A') }}</div>
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-gray-500 mb-1">Last Updated</div>
                                        <div class="text-gray-900 font-medium">{{ $role->updated_at->format('M d, Y') }}</div>
                                        <div class="text-xs text-gray-500">{{ $role->updated_at->format('h:i A') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Assigned Users -->
                        <div class="bg-gradient-to-b from-white to-green-50 rounded-2xl shadow-xl overflow-hidden border border-green-100 mb-8 slide-in-right" style="--slide-delay: 0.4s">
                            <div class="px-6 py-5 bg-gradient-to-r from-green-50 to-white border-b border-green-200">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center">
                                            <i class="fas fa-users text-white"></i>
                                        </div>
                                        <h3 class="font-bold text-gray-900">Assigned Users</h3>
                                    </div>
                                    <span class="px-3 py-1 text-xs font-bold bg-gradient-to-r from-green-500 to-green-600 text-white rounded-full">
                                        {{ $role->users->count() }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="p-6">
                                @if($role->users->count() > 0)
                                    <div class="space-y-3">
                                        @foreach($role->users->take(6) as $user)
                                        <a href="{{ route('admin.users.show', $user) }}" 
                                           class="group flex items-center gap-3 p-3 bg-gradient-to-r from-white to-gray-50 rounded-lg border border-gray-200 hover:border-green-300 hover:shadow-sm transition-all duration-200">
                                            <div class="relative">
                                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-100 to-blue-200 flex items-center justify-center">
                                                    <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                                        <i class="fas fa-user text-white text-sm"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="font-medium text-gray-900 truncate group-hover:text-blue-600">
                                                    {{ $user->name }}
                                                </div>
                                                <div class="text-xs text-gray-500 truncate">{{ $user->email }}</div>
                                            </div>
                                            <i class="fas fa-chevron-right text-gray-400 group-hover:text-green-500 group-hover:translate-x-1 transition-transform"></i>
                                        </a>
                                        @endforeach
                                        
                                        @if($role->users->count() > 6)
                                        <div class="text-center pt-2">
                                            <a href="{{ route('admin.users.index') }}?role={{ $role->name }}" 
                                               class="text-green-600 hover:text-green-800 text-sm font-medium flex items-center justify-center gap-2">
                                                <span>View all {{ $role->users->count() }} users</span>
                                                <i class="fas fa-arrow-right"></i>
                                            </a>
                                        </div>
                                        @endif
                                    </div>
                                @else
                                    <div class="text-center py-8">
                                        <div class="w-20 h-20 mx-auto bg-gradient-to-r from-gray-200 to-gray-300 rounded-full flex items-center justify-center mb-4">
                                            <i class="fas fa-user-times text-gray-400 text-3xl"></i>
                                        </div>
                                        <h4 class="font-bold text-gray-600 mb-2">No Users Assigned</h4>
                                        <p class="text-gray-500 text-sm mb-4">This role hasn't been assigned to any users yet.</p>
                                        <a href="{{ route('admin.users.index') }}" 
                                           class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-green-500 to-green-600 text-white font-bold rounded-lg hover:from-green-600 hover:to-green-700 transition-all duration-300 text-sm">
                                            <i class="fas fa-user-plus"></i>
                                            Assign Users
                                        </a>
                                    </div>
                                @endif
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
                                    <!-- Edit Permissions -->
                                    <a href="{{ route('admin.roles.edit', $role) }}" 
                                       class="group flex items-center gap-3 p-4 bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl hover:from-blue-100 hover:to-blue-200 transition-all duration-300">
                                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                            <i class="fas fa-edit text-white"></i>
                                        </div>
                                        <div class="flex-1">
                                            <div class="font-bold text-gray-900">Edit Permissions</div>
                                            <div class="text-sm text-gray-600">Modify assigned permissions</div>
                                        </div>
                                        <i class="fas fa-arrow-right text-blue-500 group-hover:translate-x-2 transition-transform"></i>
                                    </a>
                                    
                                    <!-- Clone Role -->
                                    <a href="{{ route('admin.roles.create') }}?clone={{ $role->id }}" 
                                       class="group flex items-center gap-3 p-4 bg-gradient-to-r from-purple-50 to-purple-100 rounded-xl hover:from-purple-100 hover:to-purple-200 transition-all duration-300">
                                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-purple-500 to-purple-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                            <i class="fas fa-copy text-white"></i>
                                        </div>
                                        <div class="flex-1">
                                            <div class="font-bold text-gray-900">Clone Role</div>
                                            <div class="text-sm text-gray-600">Create a copy of this role</div>
                                        </div>
                                        <i class="fas fa-arrow-right text-purple-500 group-hover:translate-x-2 transition-transform"></i>
                                    </a>
                                    
                                    <!-- View Activity -->
                                    <button onclick="showActivityLog()" 
                                            class="group flex items-center gap-3 p-4 bg-gradient-to-r from-green-50 to-green-100 rounded-xl hover:from-green-100 hover:to-green-200 transition-all duration-300 w-full text-left">
                                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                            <i class="fas fa-history text-white"></i>
                                        </div>
                                        <div class="flex-1">
                                            <div class="font-bold text-gray-900">Activity Log</div>
                                            <div class="text-sm text-gray-600">View role activity history</div>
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
        // Confirm delete role
        window.confirmDeleteRole = function(roleName) {
            Swal.fire({
                title: 'Delete Role?',
                html: `<div class="text-center">
                    <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-r from-red-100 to-red-200 rounded-full flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-red-600 text-3xl"></i>
                    </div>
                    <p class="text-lg font-bold text-gray-900 mb-2">"${roleName}"</p>
                    <p class="text-gray-600">This action cannot be undone. All users with this role will be affected.</p>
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
        
        // Show activity log
        window.showActivityLog = function() {
            Swal.fire({
                title: 'Activity Log',
                html: `<div class="text-left max-h-96 overflow-y-auto pr-4">
                    <div class="space-y-4">
                        <div class="p-4 bg-gradient-to-r from-gray-50 to-gray-100 rounded-lg">
                            <div class="flex items-center justify-between mb-2">
                                <div class="font-bold text-gray-900">Role Created</div>
                                <span class="text-xs text-gray-500">Just now</span>
                            </div>
                            <p class="text-sm text-gray-600">Role "{{ $role->name }}" was created by system administrator</p>
                        </div>
                        <div class="p-4 bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg">
                            <div class="flex items-center justify-between mb-2">
                                <div class="font-bold text-gray-900">Permissions Updated</div>
                                <span class="text-xs text-gray-500">2 hours ago</span>
                            </div>
                            <p class="text-sm text-gray-600">Permissions were updated for this role</p>
                        </div>
                        <div class="p-4 bg-gradient-to-r from-green-50 to-green-100 rounded-lg">
                            <div class="flex items-center justify-between mb-2">
                                <div class="font-bold text-gray-900">Users Assigned</div>
                                <span class="text-xs text-gray-500">Yesterday</span>
                            </div>
                            <p class="text-sm text-gray-600">5 users were assigned to this role</p>
                        </div>
                    </div>
                </div>`,
                width: 600,
                showConfirmButton: false,
                showCloseButton: true
            });
        };
        
        // Copy role ID to clipboard
        function copyRoleId() {
            const roleId = "{{ $role->id }}";
            navigator.clipboard.writeText(roleId).then(() => {
                showNotification('Role ID copied to clipboard!', 'success');
            });
        }
        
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