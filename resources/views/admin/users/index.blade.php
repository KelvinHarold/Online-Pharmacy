@extends('layouts.admin')

@section('title', 'Users Management')
@section('page-title', 'Users Management')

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
                                <div class="w-14 h-14 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                                    <i class="fas fa-users text-white text-xl"></i>
                                </div>
                                <div>
                                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900">Users Management</h1>
                                    <p class="text-gray-600 mt-2">Manage all system users and their permissions</p>
                                </div>
                            </div>
                            
                            <!-- Quick Stats -->
                            <div class="flex flex-wrap gap-4">
                                <div class="px-4 py-2 bg-gradient-to-r from-blue-100 to-blue-200 rounded-full">
                                    <span class="text-blue-800 font-medium">{{ $users->total() }} Total Users</span>
                                </div>
                                @php
                                    $adminCount = $users->filter(fn($user) => $user->roles->contains('name', 'admin'))->count();
                                    $customerCount = $users->filter(fn($user) => $user->roles->contains('name', 'customer'))->count();
                                @endphp
                                <div class="px-4 py-2 bg-gradient-to-r from-purple-100 to-purple-200 rounded-full">
                                    <span class="text-purple-800 font-medium">{{ $adminCount }} Admins</span>
                                </div>
                                <div class="px-4 py-2 bg-gradient-to-r from-green-100 to-green-200 rounded-full">
                                    <span class="text-green-800 font-medium">{{ $customerCount }} Customers</span>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('admin.users.create') }}" 
                           class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-bold rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 group">
                            <i class="fas fa-plus text-xl group-hover:rotate-90 transition-transform duration-300"></i>
                            Add New User
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Users Table Section -->
        <section class="py-6">
            <div class="container mx-auto px-4">
                <div class="bg-gradient-to-b from-white to-gray-50 rounded-2xl shadow-xl overflow-hidden border border-gray-200 slide-in-up" style="--slide-delay: 0.2s">
                    <!-- Table Header -->
                    <div class="px-8 py-6 bg-gradient-to-r from-blue-50 to-white border-b border-gray-200">
                        <div class="flex flex-col md:flex-row md:items-center justify-between">
                            <div class="flex items-center gap-4 mb-4 md:mb-0">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                    <i class="fas fa-table text-white"></i>
                                </div>
                                <div>
                                    <h2 class="text-xl font-bold text-gray-900">Users List</h2>
                                    <p class="text-gray-600">All registered users in the system</p>
                                </div>
                            </div>
                            
                            <!-- Search and Filters -->
                            <div class="flex flex-col sm:flex-row gap-3">
                                <div class="relative">
                                    <input type="text" 
                                           placeholder="Search users..." 
                                           class="pl-10 pr-4 py-2 border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300"
                                           id="userSearch">
                                    <div class="absolute left-3 top-3">
                                        <i class="fas fa-search text-gray-400"></i>
                                    </div>
                                </div>
                                
                                <select class="border-2 border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all duration-300"
                                        id="roleFilter">
                                    <option value="">All Roles</option>
                                    <option value="admin">Admin</option>
                                    <option value="staff">Staff</option>
                                    <option value="customer">Customer</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Users Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full" id="usersTable">
                            <thead>
                                <tr class="bg-gradient-to-r from-gray-50 to-gray-100">
                                    <th class="px-8 py-4 text-left text-sm font-bold text-gray-700">
                                        <div class="flex items-center cursor-pointer sortable" data-sort="id">
                                            ID
                                            <i class="fas fa-sort ml-2 text-gray-400"></i>
                                        </div>
                                    </th>
                                    <th class="px-8 py-4 text-left text-sm font-bold text-gray-700">
                                        <div class="flex items-center cursor-pointer sortable" data-sort="name">
                                            User
                                            <i class="fas fa-sort ml-2 text-gray-400"></i>
                                        </div>
                                    </th>
                                    <th class="px-8 py-4 text-left text-sm font-bold text-gray-700">
                                        <div class="flex items-center cursor-pointer sortable" data-sort="email">
                                            Email
                                            <i class="fas fa-sort ml-2 text-gray-400"></i>
                                        </div>
                                    </th>
                                    <th class="px-8 py-4 text-left text-sm font-bold text-gray-700">Phone</th>
                                    <th class="px-8 py-4 text-left text-sm font-bold text-gray-700">Roles</th>
                                    <th class="px-8 py-4 text-left text-sm font-bold text-gray-700">
                                        <div class="flex items-center cursor-pointer sortable" data-sort="status">
                                            Status
                                            <i class="fas fa-sort ml-2 text-gray-400"></i>
                                        </div>
                                    </th>
                                    <th class="px-8 py-4 text-left text-sm font-bold text-gray-700">
                                        <div class="flex items-center cursor-pointer sortable" data-sort="created_at">
                                            Joined
                                            <i class="fas fa-sort ml-2 text-gray-400"></i>
                                        </div>
                                    </th>
                                    <th class="px-8 py-4 text-left text-sm font-bold text-gray-700">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($users as $user)
                                <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-white transition-all duration-150 user-row"
                                    data-name="{{ strtolower($user->name) }}"
                                    data-email="{{ strtolower($user->email) }}"
                                    data-roles="{{ $user->roles->pluck('name')->implode(',') }}"
                                    data-status="active">
                                    <td class="px-8 py-4">
                                        <div class="text-sm font-bold text-blue-600">#{{ $user->id }}</div>
                                    </td>
                                    <td class="px-8 py-4">
                                        <div class="flex items-center">
                                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center mr-4">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-bold text-gray-900">{{ $user->name }}</div>
                                                <div class="text-sm text-gray-500">
                                                    <i class="fas fa-{{ $user->gender == 'male' ? 'mars' : ($user->gender == 'female' ? 'venus' : 'genderless') }} text-blue-400 mr-1"></i>
                                                    {{ $user->gender ?? 'N/A' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-4">
                                        <div class="text-sm text-gray-900 font-medium">{{ $user->email }}</div>
                                        <div class="text-xs text-gray-500 flex items-center mt-1">
                                            @if($user->email_verified_at)
                                                <i class="fas fa-check-circle text-green-500 mr-1"></i>
                                                <span class="text-green-600">Verified</span>
                                            @else
                                                <i class="fas fa-times-circle text-red-500 mr-1"></i>
                                                <span class="text-red-600">Not Verified</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-8 py-4">
                                        @if($user->phone)
                                            <div class="text-sm text-gray-900 font-medium">{{ $user->phone }}</div>
                                            <div class="text-xs text-gray-500">
                                                <i class="fas fa-phone text-blue-400 mr-1"></i>
                                                Available
                                            </div>
                                        @else
                                            <span class="text-gray-400 text-sm">N/A</span>
                                        @endif
                                    </td>
                                    <td class="px-8 py-4">
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($user->roles as $role)
                                            <span class="px-3 py-1.5 text-xs font-bold rounded-full 
                                                {{ $role->name == 'admin' ? 'bg-gradient-to-r from-purple-500 to-purple-600 text-white' : 
                                                   ($role->name == 'staff' ? 'bg-gradient-to-r from-blue-500 to-blue-600 text-white' : 
                                                   'bg-gradient-to-r from-green-500 to-green-600 text-white') }}">
                                                <i class="fas fa-shield-alt mr-1"></i>
                                                {{ $role->name }}
                                            </span>
                                            @endforeach
                                            @if($user->roles->isEmpty())
                                            <span class="px-3 py-1.5 text-xs font-bold rounded-full bg-gradient-to-r from-gray-400 to-gray-500 text-white">
                                                <i class="fas fa-exclamation-circle mr-1"></i>
                                                No Role
                                            </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-8 py-4">
                                        @if($user->is_active)
                                        <span class="px-3 py-1.5 text-xs font-bold rounded-full bg-gradient-to-r from-green-500 to-emerald-600 text-white flex items-center gap-1 w-24">
                                            <div class="w-2 h-2 bg-white rounded-full animate-pulse"></div>
                                            <span>Active</span>
                                        </span>
                                        @else
                                        <span class="px-3 py-1.5 text-xs font-bold rounded-full bg-gradient-to-r from-red-500 to-pink-600 text-white flex items-center gap-1 w-24">
                                            <i class="fas fa-ban"></i>
                                            <span>Inactive</span>
                                        </span>
                                        @endif
                                    </td>
                                    <td class="px-8 py-4">
                                        <div class="text-sm text-gray-900 font-medium">{{ $user->created_at->format('M d, Y') }}</div>
                                        <div class="text-xs text-gray-500">{{ $user->created_at->diffForHumans() }}</div>
                                    </td>
                                    <td class="px-8 py-4">
                                        <div class="flex space-x-3">
                                            <a href="{{ route('admin.users.show', $user) }}" 
                                               class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-100 to-blue-200 text-blue-600 hover:text-blue-800 flex items-center justify-center hover:from-blue-200 hover:to-blue-300 transition-all duration-300 group/tooltip relative"
                                               title="View Details">
                                                <i class="fas fa-eye"></i>
                                                <span class="tooltip-text">View Details</span>
                                            </a>
                                            
                                            <a href="{{ route('admin.users.edit', $user) }}" 
                                               class="w-10 h-10 rounded-full bg-gradient-to-r from-green-100 to-green-200 text-green-600 hover:text-green-800 flex items-center justify-center hover:from-green-200 hover:to-green-300 transition-all duration-300 group/tooltip relative"
                                               title="Edit User">
                                                <i class="fas fa-edit"></i>
                                                <span class="tooltip-text">Edit User</span>
                                            </a>
                                            
                                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" 
                                                  onsubmit="return confirmDelete(event, '{{ $user->name }}')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="w-10 h-10 rounded-full bg-gradient-to-r from-red-100 to-red-200 text-red-600 hover:text-red-800 flex items-center justify-center hover:from-red-200 hover:to-red-300 transition-all duration-300 group/tooltip relative"
                                                        title="Delete User">
                                                    <i class="fas fa-trash"></i>
                                                    <span class="tooltip-text">Delete User</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        
                        <!-- Empty State -->
                        @if($users->isEmpty())
                        <div class="p-12 text-center">
                            <div class="w-32 h-32 rounded-full bg-gradient-to-r from-gray-100 to-gray-200 flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-users text-gray-300 text-5xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-700 mb-3">No Users Found</h3>
                            <p class="text-gray-500 mb-6">There are no users in the system yet. Add your first user to get started.</p>
                            <a href="{{ route('admin.users.create') }}" 
                               class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-bold rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-300">
                                <i class="fas fa-plus"></i>
                                Add First User
                            </a>
                        </div>
                        @endif
                    </div>
                    
                    <!-- Table Footer -->
                    <div class="px-8 py-6 bg-gradient-to-r from-gray-50 to-white border-t border-gray-200">
                        <div class="flex flex-col md:flex-row md:items-center justify-between">
                            <div class="text-sm text-gray-600 mb-4 md:mb-0">
                                <i class="fas fa-info-circle mr-2 text-blue-500"></i>
                                Showing {{ $users->firstItem() }}-{{ $users->lastItem() }} of {{ $users->total() }} users
                            </div>
                            <div class="flex items-center space-x-2">
                                {{ $users->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Quick Stats Cards -->
        <section class="py-8">
            <div class="container mx-auto px-4">
                <h3 class="text-2xl font-bold text-gray-900 mb-6 text-center slide-in-up" style="--slide-delay: 0.3s">User Statistics</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-gradient-to-br from-white to-blue-50 rounded-2xl shadow-xl p-6 border border-blue-100 slide-in-left" style="--slide-delay: 0.4s">
                        <div class="flex items-center">
                            <div class="p-4 rounded-xl bg-gradient-to-r from-blue-500 to-blue-600 mr-5">
                                <i class="fas fa-users text-white text-2xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-600">Total Users</p>
                                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $users->total() }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gradient-to-br from-white to-purple-50 rounded-2xl shadow-xl p-6 border border-purple-100 slide-in-left" style="--slide-delay: 0.5s">
                        <div class="flex items-center">
                            <div class="p-4 rounded-xl bg-gradient-to-r from-purple-500 to-purple-600 mr-5">
                                <i class="fas fa-user-shield text-white text-2xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-600">Admins</p>
                                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $adminCount }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gradient-to-br from-white to-green-50 rounded-2xl shadow-xl p-6 border border-green-100 slide-in-right" style="--slide-delay: 0.4s">
                        <div class="flex items-center">
                            <div class="p-4 rounded-xl bg-gradient-to-r from-green-500 to-emerald-600 mr-5">
                                <i class="fas fa-user-check text-white text-2xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-600">Active Users</p>
                                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $users->where('is_active', true)->count() }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gradient-to-br from-white to-orange-50 rounded-2xl shadow-xl p-6 border border-orange-100 slide-in-right" style="--slide-delay: 0.5s">
                        <div class="flex items-center">
                            <div class="p-4 rounded-xl bg-gradient-to-r from-orange-500 to-orange-600 mr-5">
                                <i class="fas fa-user-clock text-white text-2xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-600">This Month</p>
                                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $users->filter(fn($user) => $user->created_at->isCurrentMonth())->count() }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Export Options -->
        <section class="py-8">
            <div class="container mx-auto px-4">
                <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-2xl shadow-xl p-8 slide-in-up" style="--slide-delay: 0.6s">
                    <div class="flex flex-col md:flex-row md:items-center justify-between">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">Export Users Data</h3>
                            <p class="text-gray-600">Export user information for reporting and analysis</p>
                        </div>
                        <div class="flex space-x-3 mt-4 md:mt-0">
                            <button type="button" 
                                    class="px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white font-bold rounded-xl hover:from-green-600 hover:to-emerald-700 transition-all duration-300 flex items-center gap-2">
                                <i class="fas fa-file-excel"></i>
                                Export Excel
                            </button>
                            <button type="button" 
                                    class="px-6 py-3 bg-gradient-to-r from-red-500 to-pink-600 text-white font-bold rounded-xl hover:from-red-600 hover:to-pink-700 transition-all duration-300 flex items-center gap-2">
                                <i class="fas fa-file-pdf"></i>
                                Export PDF
                            </button>
                            <button type="button" 
                                    class="px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-bold rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-300 flex items-center gap-2">
                                <i class="fas fa-print"></i>
                                Print
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm flex items-center justify-center p-4 z-50 hidden transition-all duration-300">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md transform transition-all duration-300 scale-95 opacity-0" id="modalContent">
        <div class="p-8">
            <div class="flex items-center mb-6">
                <div class="w-14 h-14 rounded-full bg-gradient-to-r from-red-100 to-pink-100 flex items-center justify-center mr-5">
                    <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-gray-900" id="modalTitle">Confirm Delete</h3>
                    <p class="text-gray-600" id="modalMessage">Are you sure you want to delete this user?</p>
                </div>
            </div>
            
            <div class="mb-8 p-5 bg-gradient-to-r from-red-50 to-red-100 rounded-xl border border-red-200">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle text-red-500 text-xl mr-3"></i>
                    <div>
                        <p class="text-red-700 font-bold">This action cannot be undone</p>
                        <p class="text-red-600 text-sm mt-1">All user data and related records will be permanently deleted.</p>
                    </div>
                </div>
            </div>
            
            <div class="flex space-x-4">
                <button type="button" 
                        onclick="closeDeleteModal()"
                        class="flex-1 px-6 py-4 border-2 border-gray-300 text-gray-700 font-bold rounded-xl hover:bg-gray-50 transition-all duration-200 hover:border-gray-400">
                    <i class="fas fa-times mr-2"></i>
                    Cancel
                </button>
                <form id="deleteForm" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full px-6 py-4 bg-gradient-to-r from-red-600 to-red-700 text-white font-bold rounded-xl hover:from-red-700 hover:to-red-800 transition-all duration-200 shadow-lg hover:shadow-xl">
                        <i class="fas fa-trash mr-2"></i>
                        Delete
                    </button>
                </form>
            </div>
        </div>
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
    
    /* Tooltip styles */
    .tooltip-text {
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(0, 0, 0, 0.85);
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        white-space: nowrap;
        margin-bottom: 8px;
        z-index: 1000;
        display: none;
    }
    
    .tooltip-text::after {
        content: '';
        position: absolute;
        top: 100%;
        left: 50%;
        margin-left: -5px;
        border-width: 5px;
        border-style: solid;
        border-color: rgba(0, 0, 0, 0.85) transparent transparent transparent;
    }
    
    .group\/tooltip:hover .tooltip-text {
        display: block;
    }
    
    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 10px;
        height: 10px;
    }
    
    ::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 5px;
    }
    
    ::-webkit-scrollbar-thumb {
        background: linear-gradient(to bottom, #3b82f6, #8b5cf6);
        border-radius: 5px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(to bottom, #2563eb, #7c3aed);
    }
    
    /* Table row animations */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .user-row {
        animation: fadeIn 0.3s ease-out forwards;
        animation-delay: calc(var(--row-index) * 0.05s);
    }
    
    /* Pagination styles */
    .pagination {
        display: flex;
        list-style: none;
        gap: 8px;
    }
    
    .pagination li {
        margin: 0;
    }
    
    .pagination li a,
    .pagination li span {
        display: block;
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .pagination li.active span {
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        color: white;
    }
    
    .pagination li:not(.disabled):not(.active) a:hover {
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        color: white;
        transform: translateY(-2px);
    }
</style>

<!-- JavaScript -->
<script>
    let currentSort = {
        column: 'id',
        direction: 'asc'
    };
    
    document.addEventListener('DOMContentLoaded', function() {
        // Add row index for staggered animations
        const rows = document.querySelectorAll('.user-row');
        rows.forEach((row, index) => {
            row.style.setProperty('--row-index', index);
        });
        
        // Search functionality
        const searchInput = document.getElementById('userSearch');
        const roleFilter = document.getElementById('roleFilter');
        
        searchInput.addEventListener('input', filterTable);
        roleFilter.addEventListener('change', filterTable);
        
        function filterTable() {
            const searchTerm = searchInput.value.toLowerCase();
            const selectedRole = roleFilter.value.toLowerCase();
            
            rows.forEach(row => {
                const name = row.dataset.name;
                const email = row.dataset.email;
                const roles = row.dataset.roles.toLowerCase();
                
                const matchesSearch = name.includes(searchTerm) || email.includes(searchTerm);
                const matchesRole = !selectedRole || roles.includes(selectedRole);
                
                if (matchesSearch && matchesRole) {
                    row.style.display = '';
                    row.style.animation = 'fadeIn 0.3s ease-out forwards';
                } else {
                    row.style.display = 'none';
                }
            });
        }
        
        // Sort functionality
        const sortableHeaders = document.querySelectorAll('.sortable');
        sortableHeaders.forEach(header => {
            header.addEventListener('click', function() {
                const column = this.dataset.sort;
                const icon = this.querySelector('i');
                
                // Update sort direction
                if (currentSort.column === column) {
                    currentSort.direction = currentSort.direction === 'asc' ? 'desc' : 'asc';
                } else {
                    currentSort.column = column;
                    currentSort.direction = 'asc';
                }
                
                // Update sort icons
                sortableHeaders.forEach(h => {
                    const hIcon = h.querySelector('i');
                    hIcon.classList.remove('fa-sort-up', 'fa-sort-down');
                    hIcon.classList.add('fa-sort');
                });
                
                icon.classList.remove('fa-sort');
                icon.classList.add(currentSort.direction === 'asc' ? 'fa-sort-up' : 'fa-sort-down');
                
                // Sort table rows
                sortTable();
            });
        });
        
        function sortTable() {
            const tbody = document.querySelector('tbody');
            const rowsArray = Array.from(rows).filter(row => row.style.display !== 'none');
            
            rowsArray.sort((a, b) => {
                let aValue, bValue;
                
                switch(currentSort.column) {
                    case 'id':
                        aValue = parseInt(a.querySelector('td:first-child').textContent.replace('#', ''));
                        bValue = parseInt(b.querySelector('td:first-child').textContent.replace('#', ''));
                        break;
                    case 'name':
                        aValue = a.dataset.name;
                        bValue = b.dataset.name;
                        break;
                    case 'email':
                        aValue = a.dataset.email;
                        bValue = b.dataset.email;
                        break;
                    case 'status':
                        aValue = a.dataset.status;
                        bValue = b.dataset.status;
                        break;
                    case 'created_at':
                        aValue = new Date(a.querySelector('td:nth-child(7)').textContent);
                        bValue = new Date(b.querySelector('td:nth-child(7)').textContent);
                        break;
                    default:
                        return 0;
                }
                
                if (currentSort.direction === 'asc') {
                    return aValue > bValue ? 1 : -1;
                } else {
                    return aValue < bValue ? 1 : -1;
                }
            });
            
            // Reorder rows
            rowsArray.forEach(row => tbody.appendChild(row));
            
            // Reapply animations
            rowsArray.forEach((row, index) => {
                row.style.animationDelay = `${index * 0.05}s`;
            });
        }
        
        // Delete confirmation
        window.confirmDelete = function(event, userName) {
            event.preventDefault();
            
            const form = event.target.closest('form');
            const modal = document.getElementById('deleteModal');
            const modalContent = document.getElementById('modalContent');
            const modalTitle = document.getElementById('modalTitle');
            const modalMessage = document.getElementById('modalMessage');
            const deleteForm = document.getElementById('deleteForm');
            
            modalTitle.textContent = `Delete ${userName}`;
            modalMessage.textContent = `Are you sure you want to delete "${userName}"? This action cannot be undone.`;
            deleteForm.action = form.action;
            
            modal.classList.remove('hidden');
            
            setTimeout(() => {
                modalContent.classList.remove('scale-95', 'opacity-0');
                modalContent.classList.add('scale-100', 'opacity-100');
            }, 10);
            
            return false;
        };
        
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
    
    function closeDeleteModal() {
        const modal = document.getElementById('deleteModal');
        const modalContent = document.getElementById('modalContent');
        
        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');
        
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }
    
    // Close modal when clicking outside or pressing Escape
    window.onclick = function(event) {
        const modal = document.getElementById('deleteModal');
        if (event.target === modal) {
            closeDeleteModal();
        }
    };
    
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeDeleteModal();
        }
    });
</script>
@endsection