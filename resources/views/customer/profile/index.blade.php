@extends('layouts.app')

@section('title', 'My Profile - Online Pharmacy')

@section('content')
<div class="py-8">
    <div class="container mx-auto px-4">
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">My Profile</h1>
            <p class="text-gray-600">Manage your personal information and account settings</p>
        </div>
        
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif
        
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="text-center mb-6">
                        <div class="w-32 h-32 rounded-full bg-blue-100 mx-auto mb-4 flex items-center justify-center">
                            <i class="fas fa-user-circle text-blue-600 text-6xl"></i>
                        </div>
                        <h2 class="text-xl font-bold">{{ auth()->user()->name }}</h2>
                        <p class="text-gray-600">{{ auth()->user()->email }}</p>
                        <span class="inline-block mt-2 px-3 py-1 bg-blue-100 text-blue-800 text-sm font-semibold rounded-full">
                            Customer
                        </span>
                    </div>
                    
                    <nav class="space-y-2">
                        <a href="{{ route('customer.profile.index') }}" 
                           class="block px-4 py-2 text-blue-600 bg-blue-50 rounded-lg font-medium">
                            <i class="fas fa-user mr-2"></i> Profile Overview
                        </a>
                        <a href="{{ route('customer.profile.edit') }}" 
                           class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
                            <i class="fas fa-edit mr-2"></i> Edit Profile
                        </a>
                        <a href="{{ route('customer.orders.index') }}" 
                           class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">
                            <i class="fas fa-shopping-bag mr-2"></i> My Orders
                        </a>
                    </nav>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="lg:col-span-3">
                <!-- Personal Information Card -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">Personal Information</h2>
                        <a href="{{ route('customer.profile.edit') }}" class="text-blue-600 hover:text-blue-800">
                            <i class="fas fa-edit mr-1"></i> Edit
                        </a>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-1">Full Name</h3>
                            <p class="text-lg font-semibold">{{ auth()->user()->name }}</p>
                        </div>
                        
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-1">Email Address</h3>
                            <p class="text-lg font-semibold">{{ auth()->user()->email }}</p>
                        </div>
                        
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-1">Phone Number</h3>
                            <p class="text-lg font-semibold">{{ auth()->user()->phone ?? 'Not provided' }}</p>
                        </div>
                        
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-1">Gender</h3>
                            <p class="text-lg font-semibold">
                                @if(auth()->user()->gender)
                                    {{ ucfirst(auth()->user()->gender) }}
                                @else
                                    Not provided
                                @endif
                            </p>
                        </div>
                        
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-1">Date of Birth</h3>
                            <p class="text-lg font-semibold">
                                @if(auth()->user()->date_of_birth)
                                    {{ auth()->user()->date_of_birth->format('F d, Y') }}
                                @else
                                    Not provided
                                @endif
                            </p>
                        </div>
                        
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-1">Member Since</h3>
                            <p class="text-lg font-semibold">{{ auth()->user()->created_at->format('F d, Y') }}</p>
                        </div>
                    </div>
                    
                    <!-- Address -->
                    <div class="mt-6 pt-6 border-t">
                        <h3 class="text-sm font-medium text-gray-500 mb-1">Address</h3>
                        <p class="text-lg font-semibold">{{ auth()->user()->address ?? 'Not provided' }}</p>
                    </div>
                </div>
                
                <!-- Account Security -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Account Security</h2>
                    
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div>
                                <h3 class="font-semibold">Password</h3>
                                <p class="text-gray-600 text-sm">Last changed {{ auth()->user()->updated_at->diffForHumans() }}</p>
                            </div>
                            <a href="{{ route('customer.profile.edit') }}" class="text-blue-600 hover:text-blue-800">
                                Change Password <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                        
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div>
                                <h3 class="font-semibold">Account Status</h3>
                                <p class="text-gray-600 text-sm">Your account is active and in good standing</p>
                            </div>
                            <span class="px-3 py-1 bg-green-100 text-green-800 text-sm font-semibold rounded-full">
                                Active
                            </span>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Orders Summary -->
                <div class="bg-white rounded-lg shadow-md p-6 mt-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">Recent Orders</h2>
                        <a href="{{ route('customer.orders.index') }}" class="text-blue-600 hover:text-blue-800">
                            View All <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                    
                    @php
                        $recentOrders = auth()->user()->orders()->latest()->take(3)->get();
                    @endphp
                    
                    @if($recentOrders->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Order #</th>
                                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Date</th>
                                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Amount</th>
                                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Status</th>
                                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($recentOrders as $order)
                                    <tr>
                                        <td class="px-4 py-3">
                                            <a href="{{ route('customer.orders.show', $order) }}" class="text-blue-600 hover:underline">
                                                {{ $order->order_number }}
                                            </a>
                                        </td>
                                        <td class="px-4 py-3">{{ $order->created_at->format('M d, Y') }}</td>
                                        <td class="px-4 py-3 font-semibold">{{ $order->formatted_total }}</td>
                                        <td class="px-4 py-3">
                                            <span class="px-2 py-1 text-xs rounded-full {{ $order->status_badge }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <a href="{{ route('customer.orders.show', $order) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                                                View Details
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-shopping-bag text-gray-400 text-4xl mb-4"></i>
                            <p class="text-gray-600">You haven't placed any orders yet</p>
                            <a href="{{ route('customer.medicines.index') }}" class="mt-4 inline-block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                                Shop Medicines
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection