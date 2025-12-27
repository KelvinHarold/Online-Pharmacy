@extends('layouts.admin')

@section('title', 'Roles Management')
@section('page-title', 'Roles & Permissions')

@section('content')
<!-- Animated Background -->
<div class="relative min-h-screen overflow-hidden">
    <!-- Gradient Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-indigo-50 via-blue-50 to-cyan-50"></div>
    
    <!-- Floating Elements -->
    <div class="absolute top-10 left-10 w-80 h-80 bg-indigo-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    <div class="absolute bottom-10 right-10 w-80 h-80 bg-cyan-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    <div class="absolute top-1/2 right-1/4 w-72 h-72 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    
    <div class="relative z-10">
        <!-- Header Section -->
        <section class="py-8">
            <div class="container mx-auto px-4">
                <div class="mb-8 slide-in-down" style="--slide-delay: 0.1s">
                    <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between mb-8 gap-6">
                        <div>
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-16 h-16 rounded-full bg-gradient-to-r from-indigo-500 to-blue-600 flex items-center justify-center">
                                    <i class="fas fa-user-shield text-white text-2xl"></i>
                                </div>
                                <div>
                                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900">Roles & Permissions</h1>
                                    <p class="text-gray-600 mt-2">Manage system roles and access controls</p>
                                </div>
                            </div>
                            
                            <!-- Quick Stats -->
                            <div class="flex flex-wrap gap-4">
                                <div class="px-5 py-3 bg-gradient-to-r from-indigo-100 to-indigo-200 rounded-xl shadow-sm">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-indigo-500 to-indigo-600 flex items-center justify-center">
                                            <i class="fas fa-users text-white"></i>
                                        </div>
                                        <div>
                                            <div class="text-2xl font-bold text-indigo-800">{{ $roles->total() }}</div>
                                            <div class="text-sm text-indigo-700">Total Roles</div>
                                        </div>
                                    </div>
                                </div>
                                
                                @php
                                    $totalPermissions = collect($permissions)->flatten()->count();
                                    $totalUsers = 0;
                                    foreach ($roles as $role) {
                                        $totalUsers += $role->users_count ?? 0;
                                    }
                                @endphp
                                
                                <div class="px-5 py-3 bg-gradient-to-r from-blue-100 to-blue-200 rounded-xl shadow-sm">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                            <i class="fas fa-key text-white"></i>
                                        </div>
                                        <div>
                                            <div class="text-2xl font-bold text-blue-800">{{ $totalPermissions }}</div>
                                            <div class="text-sm text-blue-700">Total Permissions</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="px-5 py-3 bg-gradient-to-r from-purple-100 to-purple-200 rounded-xl shadow-sm">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-purple-500 to-purple-600 flex items-center justify-center">
                                            <i class="fas fa-user-check text-white"></i>
                                        </div>
                                        <div>
                                            <div class="text-2xl font-bold text-purple-800">{{ $totalUsers }}</div>
                                            <div class="text-sm text-purple-700">Assigned Users</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Create New Role Button -->
                        <a href="{{ route('admin.roles.create') }}" 
                           class="group inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-indigo-500 to-blue-600 text-white font-bold rounded-xl hover:from-indigo-600 hover:to-blue-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                            <i class="fas fa-plus-circle text-xl group-hover:rotate-180 transition-transform duration-500"></i>
                            Create New Role
                            <i class="fas fa-arrow-right ml-1 group-hover:translate-x-2 transition-transform"></i>
                        </a>
                    </div>
                    
                    <!-- Search and Filter -->
                    <div class="bg-gradient-to-r from-white to-blue-50 rounded-2xl shadow-xl border border-blue-100 p-6 slide-in-up" style="--slide-delay: 0.2s">
                        <form method="GET" action="{{ route('admin.roles.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Search -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-search mr-2 text-blue-500"></i>
                                    Search Roles
                                </label>
                                <div class="relative">
                                    <input type="text" name="search" value="{{ request('search') }}"
                                           class="w-full px-5 py-3 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300"
                                           placeholder="Search by role name...">
                                    <div class="absolute right-4 top-3">
                                        <i class="fas fa-search text-gray-400"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Filter by Guard -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-shield-alt mr-2 text-purple-500"></i>
                                    Filter by Guard
                                </label>
                                <div class="relative">
                                    <select name="guard" 
                                            class="w-full px-5 py-3 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all duration-300 appearance-none">
                                        <option value="">All Guards</option>
                                        <option value="web" {{ request('guard') == 'web' ? 'selected' : '' }}>Web Guard</option>
                                        <option value="api" {{ request('guard') == 'api' ? 'selected' : '' }}>API Guard</option>
                                    </select>
                                    <div class="absolute right-4 top-3 pointer-events-none">
                                        <i class="fas fa-chevron-down text-gray-400"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Sort Options -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-sort mr-2 text-green-500"></i>
                                    Sort By
                                </label>
                                <div class="relative">
                                    <select name="sort" 
                                            class="w-full px-5 py-3 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-300 appearance-none">
                                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name (A-Z)</option>
                                        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Name (Z-A)</option>
                                        <option value="created_desc" {{ request('sort') == 'created_desc' || !request('sort') ? 'selected' : '' }}>Newest First</option>
                                        <option value="created_asc" {{ request('sort') == 'created_asc' ? 'selected' : '' }}>Oldest First</option>
                                    </select>
                                    <div class="absolute right-4 top-3 pointer-events-none">
                                        <i class="fas fa-chevron-down text-gray-400"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Hidden submit button for form submission on change -->
                            <button type="submit" class="hidden">Filter</button>
                        </form>
                        
                        <!-- Quick Filter Buttons -->
                        <div class="mt-4 flex flex-wrap gap-2">
                            @if(request()->hasAny(['search', 'guard', 'sort']))
                            <a href="{{ route('admin.roles.index') }}" 
                               class="px-4 py-2 bg-gradient-to-r from-gray-100 to-gray-200 text-gray-800 rounded-lg hover:from-gray-200 hover:to-gray-300 transition-all duration-300 flex items-center gap-2 text-sm">
                                <i class="fas fa-times"></i>
                                Clear Filters
                            </a>
                            @endif
                            <button type="button" onclick="document.querySelector('form').submit()" 
                                    class="px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all duration-300 flex items-center gap-2 text-sm">
                                <i class="fas fa-filter"></i>
                                Apply Filters
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Roles Table Section -->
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
                                    <h2 class="text-xl font-bold text-gray-900">System Roles</h2>
                                    <p class="text-gray-600">List of all roles with their permissions</p>
                                </div>
                            </div>
                            
                            <!-- Table Actions -->
                            <div class="flex items-center gap-3">
                                <button onclick="printRolesTable()" 
                                        class="px-4 py-2 bg-gradient-to-r from-green-100 to-green-200 text-green-800 font-bold rounded-lg hover:from-green-200 hover:to-green-300 transition-all duration-300 flex items-center gap-2">
                                    <i class="fas fa-print"></i>
                                    Print
                                </button>
                                <a href="{{ route('admin.roles.index') }}" 
                                   class="px-4 py-2 bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800 font-bold rounded-lg hover:from-blue-200 hover:to-blue-300 transition-all duration-300 flex items-center gap-2">
                                    <i class="fas fa-sync-alt"></i>
                                    Refresh
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full roles-table">
                            <thead class="bg-gradient-to-r from-gray-100 to-gray-200">
                                <tr>
                                    <th class="px-8 py-4 text-left">
                                        <div class="flex items-center gap-3">
                                            <div class="w-3 h-3 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full"></div>
                                            <span class="font-bold text-gray-700">ROLE</span>
                                        </div>
                                    </th>
                                    <th class="px-8 py-4 text-left">
                                        <div class="flex items-center gap-3">
                                            <div class="w-3 h-3 bg-gradient-to-r from-purple-500 to-purple-600 rounded-full"></div>
                                            <span class="font-bold text-gray-700">PERMISSIONS</span>
                                        </div>
                                    </th>
                                    <th class="px-8 py-4 text-left">
                                        <div class="flex items-center gap-3">
                                            <div class="w-3 h-3 bg-gradient-to-r from-green-500 to-green-600 rounded-full"></div>
                                            <span class="font-bold text-gray-700">USERS</span>
                                        </div>
                                    </th>
                                    <th class="px-8 py-4 text-left">
                                        <div class="flex items-center gap-3">
                                            <div class="w-3 h-3 bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-full"></div>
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
                                @forelse($roles as $role)
                                <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-blue-100 transition-all duration-300 group">
                                    <!-- Role Column -->
                                    <td class="px-8 py-6">
                                        <div class="flex items-center gap-4">
                                            <div class="w-14 h-14 rounded-full 
                                                @if($role->name == 'admin') bg-gradient-to-r from-purple-500 to-pink-600
                                                @elseif($role->name == 'customer') bg-gradient-to-r from-green-500 to-teal-600
                                                @else bg-gradient-to-r from-blue-500 to-cyan-600 @endif
                                                flex items-center justify-center shadow-lg">
                                                <i class="fas fa-user-tag text-white text-lg"></i>
                                            </div>
                                            <div>
                                                <div class="flex items-center gap-2 mb-1">
                                                    <h3 class="text-lg font-bold text-gray-900">{{ $role->name }}</h3>
                                                    @if($role->name == 'admin')
                                                    <span class="px-2 py-1 text-xs font-bold bg-gradient-to-r from-purple-100 to-pink-100 text-purple-800 rounded-full">
                                                        <i class="fas fa-crown mr-1"></i> Admin
                                                    </span>
                                                    @endif
                                                </div>
                                                <div class="flex items-center text-sm text-gray-600">
                                                    <i class="fas fa-shield-alt mr-2 text-blue-500"></i>
                                                    <span class="font-medium">Guard: {{ $role->guard_name }}</span>
                                                    <span class="mx-2">•</span>
                                                    <i class="fas fa-hashtag mr-1 text-gray-400"></i>
                                                    <span>ID: {{ $role->id }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- Permissions Column -->
                                    <td class="px-8 py-6">
                                        <div class="space-y-3">
                                            <!-- Permissions Count -->
                                            @php
                                                $permissionCount = $role->permissions->count();
                                            @endphp
                                            <div class="flex items-center gap-3 mb-3">
                                                <div class="px-3 py-1 bg-gradient-to-r from-purple-50 to-purple-100 rounded-full">
                                                    <span class="text-sm font-bold text-purple-800">
                                                        {{ $permissionCount }} permission{{ $permissionCount !== 1 ? 's' : '' }}
                                                    </span>
                                                </div>
                                                <div class="text-xs text-gray-500">
                                                    {{ $permissionCount }} / {{ $totalPermissions }}
                                                </div>
                                            </div>
                                            
                                            <!-- Permission Tags -->
                                            <div class="flex flex-wrap gap-2">
                                                @foreach($role->permissions->take(2) as $permission)
                                                <span class="px-3 py-1.5 text-xs font-semibold rounded-full bg-gradient-to-r from-purple-100 to-purple-200 text-purple-800 border border-purple-200">
                                                    {{ Str::limit(str_replace('.', ' ∙ ', $permission->name), 20) }}
                                                </span>
                                                @endforeach
                                                @if($role->permissions->count() > 2)
                                                <button onclick="showRolePermissions({{ $role->id }}, '{{ $role->name }}')" 
                                                        class="px-3 py-1.5 text-xs font-semibold rounded-full bg-gradient-to-r from-gray-100 to-gray-200 text-gray-800 border border-gray-300 hover:from-gray-200 hover:to-gray-300 transition-all duration-300">
                                                    +{{ $role->permissions->count() - 2 }} more
                                                </button>
                                                @endif
                                                @if($role->permissions->count() == 0)
                                                <span class="px-3 py-1.5 text-xs font-semibold rounded-full bg-gradient-to-r from-gray-100 to-gray-200 text-gray-800 border border-gray-300">
                                                    <i class="fas fa-lock mr-1"></i> No permissions
                                                </span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- Users Column -->
                                    <td class="px-8 py-6">
                                        <div class="flex items-center gap-4">
                                            <div class="relative">
                                                <div class="w-16 h-16 rounded-full bg-gradient-to-r from-green-100 to-green-200 flex items-center justify-center">
                                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center">
                                                        <i class="fas fa-users text-white"></i>
                                                    </div>
                                                </div>
                                                <div class="absolute -bottom-2 -right-2 px-2 py-1 bg-gradient-to-r from-green-500 to-green-600 text-white text-xs font-bold rounded-full">
                                                    {{ $role->users_count ?? 0 }}
                                                </div>
                                            </div>
                                            <div>
                                                <div class="text-2xl font-bold text-gray-900">{{ $role->users_count ?? 0 }}</div>
                                                <div class="text-sm text-gray-600">assigned users</div>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- Created Column -->
                                    <td class="px-8 py-6">
                                        <div class="space-y-2">
                                            <div class="flex items-center gap-2 text-gray-900">
                                                <i class="fas fa-calendar text-blue-500"></i>
                                                <span class="font-bold">{{ $role->created_at->format('M d, Y') }}</span>
                                            </div>
                                            <div class="flex items-center gap-2 text-sm text-gray-600">
                                                <i class="fas fa-clock text-gray-400"></i>
                                                <span>{{ $role->created_at->format('h:i A') }}</span>
                                            </div>
                                            <div class="text-xs text-gray-500 bg-gradient-to-r from-gray-50 to-gray-100 px-3 py-1 rounded-full">
                                                {{ $role->created_at->diffForHumans() }}
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- Actions Column -->
                                    <td class="px-8 py-6">
                                        <div class="flex items-center gap-2">
                                            <!-- View Button -->
                                            <a href="{{ route('admin.roles.show', $role) }}" 
                                               class="p-3 bg-gradient-to-r from-blue-50 to-blue-100 text-blue-700 rounded-xl hover:from-blue-100 hover:to-blue-200 hover:text-blue-800 hover:shadow-md transition-all duration-300 group/action"
                                               data-tooltip="View Details">
                                                <i class="fas fa-eye group-hover/action:scale-110 transition-transform"></i>
                                            </a>
                                            
                                            <!-- Edit Button -->
                                            <a href="{{ route('admin.roles.edit', $role) }}" 
                                               class="p-3 bg-gradient-to-r from-green-50 to-green-100 text-green-700 rounded-xl hover:from-green-100 hover:to-green-200 hover:text-green-800 hover:shadow-md transition-all duration-300 group/action"
                                               data-tooltip="Edit Role">
                                                <i class="fas fa-edit group-hover/action:scale-110 transition-transform"></i>
                                            </a>
                                            
                                            <!-- Delete Button -->
                                            @if(!in_array($role->name, ['admin', 'customer']))
                                            <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" 
                                                  onsubmit="return confirmDelete(this, '{{ $role->name }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="p-3 bg-gradient-to-r from-red-50 to-red-100 text-red-700 rounded-xl hover:from-red-100 hover:to-red-200 hover:text-red-800 hover:shadow-md transition-all duration-300 group/action"
                                                        data-tooltip="Delete Role">
                                                    <i class="fas fa-trash group-hover/action:scale-110 transition-transform"></i>
                                                </button>
                                            </form>
                                            @else
                                            <div class="p-3 bg-gradient-to-r from-gray-50 to-gray-100 text-gray-500 rounded-xl cursor-not-allowed"
                                                 data-tooltip="Cannot delete system role">
                                                <i class="fas fa-trash"></i>
                                            </div>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-8 py-12">
                                        <div class="text-center">
                                            <div class="w-32 h-32 mx-auto bg-gradient-to-r from-gray-200 to-gray-300 rounded-full flex items-center justify-center mb-6">
                                                <i class="fas fa-user-shield text-gray-400 text-5xl"></i>
                                            </div>
                                            <h3 class="text-2xl font-bold text-gray-600 mb-3">No Roles Found</h3>
                                            <p class="text-gray-500 mb-8 max-w-md mx-auto">Create your first role to manage user permissions and access controls.</p>
                                            <a href="{{ route('admin.roles.create') }}" 
                                               class="inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-indigo-500 to-blue-600 text-white font-bold rounded-xl hover:from-indigo-600 hover:to-blue-700 transition-all duration-300">
                                                <i class="fas fa-plus-circle"></i>
                                                Create Your First Role
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Table Footer -->
                    <div class="px-8 py-6 bg-gradient-to-r from-gray-50 to-gray-100 border-t border-gray-200">
                        <div class="flex flex-col md:flex-row items-center justify-between">
                            <div class="text-gray-700 mb-4 md:mb-0">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-info-circle text-blue-500"></i>
                                    <span class="font-bold">Showing {{ $roles->firstItem() }}-{{ $roles->lastItem() }} of {{ $roles->total() }} roles</span>
                                </div>
                                <div class="text-sm text-gray-600 mt-1">
                                    Page {{ $roles->currentPage() }} of {{ $roles->lastPage() }}
                                </div>
                            </div>
                            
                            <!-- Pagination -->
                            @if($roles->hasPages())
                            <div class="flex items-center gap-2">
                                @if($roles->onFirstPage())
                                <span class="px-4 py-2 bg-gradient-to-r from-gray-200 to-gray-300 text-gray-500 rounded-xl cursor-not-allowed">
                                    <i class="fas fa-chevron-left"></i>
                                </span>
                                @else
                                <a href="{{ $roles->previousPageUrl() }}" 
                                   class="px-4 py-2 bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800 rounded-xl hover:from-blue-200 hover:to-blue-300 transition-all duration-300">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                                @endif
                                
                                @foreach($roles->getUrlRange(max(1, $roles->currentPage()-2), min($roles->lastPage(), $roles->currentPage()+2)) as $page => $url)
                                <a href="{{ $url }}" 
                                   class="px-4 py-2 rounded-xl font-bold transition-all duration-300 {{ $page == $roles->currentPage() ? 'bg-gradient-to-r from-indigo-500 to-blue-600 text-white shadow-lg' : 'bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 hover:from-gray-200 hover:to-gray-300' }}">
                                    {{ $page }}
                                </a>
                                @endforeach
                                
                                @if($roles->hasMorePages())
                                <a href="{{ $roles->nextPageUrl() }}" 
                                   class="px-4 py-2 bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800 rounded-xl hover:from-blue-200 hover:to-blue-300 transition-all duration-300">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                                @else
                                <span class="px-4 py-2 bg-gradient-to-r from-gray-200 to-gray-300 text-gray-500 rounded-xl cursor-not-allowed">
                                    <i class="fas fa-chevron-right"></i>
                                </span>
                                @endif
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Permissions Overview Section -->
        @if(!empty($permissions))
        <section class="py-8">
            <div class="container mx-auto px-4">
                <div class="bg-gradient-to-b from-white to-purple-50 rounded-2xl shadow-xl overflow-hidden border border-purple-100 slide-in-right" style="--slide-delay: 0.4s">
                    <div class="px-8 py-6 bg-gradient-to-r from-purple-50 to-white border-b border-purple-200">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-purple-500 to-pink-600 flex items-center justify-center">
                                <i class="fas fa-key text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-900">Permissions Overview</h2>
                                <p class="text-gray-600">All available permission groups in the system</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($permissions as $group => $groupPermissions)
                            <div class="bg-gradient-to-b from-white to-purple-50 rounded-xl border-2 border-purple-100 p-6 hover:border-purple-300 hover:shadow-lg transition-all duration-300">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-purple-100 to-purple-200 flex items-center justify-center">
                                            <i class="fas fa-folder text-purple-600"></i>
                                        </div>
                                        <h3 class="font-bold text-gray-900 capitalize">{{ str_replace('_', ' ', $group) }}</h3>
                                    </div>
                                    <span class="px-3 py-1 text-xs font-bold bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-full">
                                        {{ count($groupPermissions) }}
                                    </span>
                                </div>
                                
                                <div class="space-y-2">
                                    @foreach($groupPermissions->take(3) as $permission)
                                    <div class="flex items-center p-3 bg-gradient-to-r from-gray-50 to-white rounded-lg border border-gray-200 hover:border-purple-300 transition-all duration-200 group">
                                        <div class="w-8 h-8 rounded-full bg-gradient-to-r from-purple-100 to-purple-200 flex items-center justify-center mr-3 group-hover:from-purple-200 group-hover:to-purple-300 transition-all duration-300">
                                            <i class="fas fa-key text-purple-600 text-sm"></i>
                                        </div>
                                        <span class="text-sm text-gray-700">{{ $permission->name }}</span>
                                    </div>
                                    @endforeach
                                    
                                    @if(count($groupPermissions) > 3)
                                    <div class="text-center pt-2">
                                        <span class="text-xs text-purple-600">
                                            +{{ count($groupPermissions) - 3 }} more permissions
                                        </span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        <!-- Statistics -->
                        @php
                            $groupCount = count($permissions);
                            $avgPermissionsPerRole = $roles->isNotEmpty() ? $roles->sum(function($role) { return $role->permissions->count(); }) / $roles->count() : 0;
                        @endphp
                        <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-6 rounded-xl">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-sm font-bold text-blue-800 mb-1">Total Groups</div>
                                        <div class="text-2xl font-bold text-blue-900">{{ $groupCount }}</div>
                                    </div>
                                    <div class="w-14 h-14 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                        <i class="fas fa-layer-group text-white text-xl"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-gradient-to-r from-green-50 to-green-100 p-6 rounded-xl">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-sm font-bold text-green-800 mb-1">Avg per Role</div>
                                        <div class="text-2xl font-bold text-green-900">{{ number_format($avgPermissionsPerRole, 1) }}</div>
                                    </div>
                                    <div class="w-14 h-14 rounded-full bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center">
                                        <i class="fas fa-calculator text-white text-xl"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-gradient-to-r from-purple-50 to-purple-100 p-6 rounded-xl">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-sm font-bold text-purple-800 mb-1">Total Permissions</div>
                                        <div class="text-2xl font-bold text-purple-900">{{ $totalPermissions }}</div>
                                    </div>
                                    <div class="w-14 h-14 rounded-full bg-gradient-to-r from-purple-500 to-purple-600 flex items-center justify-center">
                                        <i class="fas fa-key text-white text-xl"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif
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
        background: linear-gradient(to right, #4f46e5, #7c3aed);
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
        border-top-color: #4f46e5;
        margin-bottom: 2px;
    }
    
    /* Custom scrollbar */
    .roles-table {
        min-width: 1000px;
    }
    
    .overflow-x-auto {
        scrollbar-width: thin;
        scrollbar-color: #4f46e5 #e5e7eb;
    }
    
    .overflow-x-auto::-webkit-scrollbar {
        height: 8px;
    }
    
    .overflow-x-auto::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }
    
    .overflow-x-auto::-webkit-scrollbar-thumb {
        background: linear-gradient(to right, #4f46e5, #7c3aed);
        border-radius: 4px;
    }
    
    .overflow-x-auto::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(to right, #4338ca, #6d28d9);
    }
</style>

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-submit form when filters change
        document.querySelectorAll('select[name="guard"], select[name="sort"]').forEach(select => {
            select.addEventListener('change', function() {
                this.form.submit();
            });
        });
        
        // Print functionality
        window.printRolesTable = function() {
            const printWindow = window.open('', '', 'height=600,width=800');
            printWindow.document.write('<html><head><title>Roles Report</title>');
            printWindow.document.write('<style>');
            printWindow.document.write(`
                body { font-family: Arial, sans-serif; padding: 20px; }
                h1 { color: #333; text-align: center; }
                table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                th { background-color: #f8f9fa; padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; }
                td { padding: 10px; border-bottom: 1px solid #dee2e6; }
                .badge { background-color: #e9ecef; padding: 3px 8px; border-radius: 12px; font-size: 12px; }
            `);
            printWindow.document.write('</style></head><body>');
            
            printWindow.document.write('<h1>Roles Report</h1>');
            printWindow.document.write('<p>Generated on: ' + new Date().toLocaleDateString() + '</p>');
            printWindow.document.write('<table>');
            printWindow.document.write('<tr><th>Role Name</th><th>Permissions</th><th>Users</th><th>Created</th></tr>');
            
            document.querySelectorAll('tbody tr').forEach(row => {
                if (row.style.display !== 'none') {
                    const roleName = row.querySelector('h3').textContent;
                    const permissionCount = row.querySelector('.text-sm.font-bold.text-purple-800').textContent;
                    const userCount = row.querySelector('.text-2xl.font-bold.text-gray-900').textContent;
                    const createdDate = row.querySelector('.font-bold').textContent;
                    
                    printWindow.document.write(`<tr>
                        <td>${roleName}</td>
                        <td>${permissionCount}</td>
                        <td>${userCount}</td>
                        <td>${createdDate}</td>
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
        
        // Show role permissions modal
        window.showRolePermissions = function(roleId, roleName) {
            const row = document.querySelector(`tr[data-role-id="${roleId}"]`);
            if (!row) return;
            
            const permissions = Array.from(row.querySelectorAll('.permission-tag')).map(tag => tag.textContent.trim());
            
            let permissionsHTML = '<div class="text-left max-h-80 overflow-y-auto pr-4">';
            permissionsHTML += `<div class="mb-4 p-3 bg-gradient-to-r from-purple-50 to-purple-100 rounded-lg">
                <h4 class="font-bold text-purple-800">${roleName} - All Permissions</h4>
                <p class="text-sm text-purple-600">Total: ${permissions.length} permissions</p>
            </div>`;
            
            permissionsHTML += '<div class="space-y-2">';
            permissions.forEach(permission => {
                permissionsHTML += `
                <div class="flex items-center p-3 bg-gradient-to-r from-gray-50 to-white rounded-lg border border-gray-200">
                    <i class="fas fa-key text-purple-500 mr-3"></i>
                    <span class="text-gray-700">${permission}</span>
                </div>`;
            });
            permissionsHTML += '</div>';
            permissionsHTML += '</div>';
            
            Swal.fire({
                title: 'Role Permissions',
                html: permissionsHTML,
                width: 600,
                showConfirmButton: false,
                showCloseButton: true
            });
        };
        
        // Confirm delete
        window.confirmDelete = function(form, roleName) {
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
                    form.submit();
                }
            });
            
            return false;
        };
        
        // Add role IDs to table rows for easier selection
        document.querySelectorAll('tbody tr').forEach((row, index) => {
            const roleName = row.querySelector('h3')?.textContent;
            if (roleName) {
                row.setAttribute('data-role-name', roleName.toLowerCase());
            }
            
            // Add permission tags with class for selection
            row.querySelectorAll('span.bg-gradient-to-r.from-purple-100').forEach(span => {
                span.classList.add('permission-tag');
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
        
        // Add CSS for fade animations
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }
            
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
            
            .fade-in {
                animation: fadeIn 0.3s ease-out;
            }
            
            tr {
                animation: fadeInUp 0.5s ease-out forwards;
                opacity: 0;
            }
            
            tr:nth-child(1) { animation-delay: 0.1s; }
            tr:nth-child(2) { animation-delay: 0.2s; }
            tr:nth-child(3) { animation-delay: 0.3s; }
            tr:nth-child(4) { animation-delay: 0.4s; }
            tr:nth-child(5) { animation-delay: 0.5s; }
            tr:nth-child(6) { animation-delay: 0.6s; }
            tr:nth-child(7) { animation-delay: 0.7s; }
            tr:nth-child(8) { animation-delay: 0.8s; }
            tr:nth-child(9) { animation-delay: 0.9s; }
            tr:nth-child(10) { animation-delay: 1s; }
            
            tr:hover td {
                background: linear-gradient(to right, #eff6ff, #dbeafe) !important;
            }
        `;
        document.head.appendChild(style);
    });
</script>

<!-- SweetAlert2 for modals -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection