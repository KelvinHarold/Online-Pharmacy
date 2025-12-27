<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin - Online Pharmacy')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    
    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    
    @stack('styles')
    
    <style>
        .active-link {
            background-color: #3b82f6;
            color: white;
        }
        
        .active-link:hover {
            background-color: #2563eb;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        
        /* Smooth transitions */
        * {
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="flex min-h-screen">
        <!-- Include Sidebar Component -->
        @include('components.admin-sidebar')
        
        <!-- Main Content -->
        <div class="flex-1 md:ml-64">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-20">
                <div class="flex justify-between items-center px-6 py-4">
                    <!-- Mobile Menu Button -->
                    <button id="sidebarToggle" 
                            class="md:hidden text-gray-700 hover:text-blue-600 hover:bg-blue-50 p-2 rounded-lg transition-colors duration-200">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    
                    <!-- Breadcrumb & Page Title -->
                    <div class="flex items-center space-x-4">
                        <div>
                            <h1 class="text-xl font-bold text-gray-800">
                                @yield('page-title', 'Dashboard')
                            </h1>
                            @hasSection('breadcrumb')
                            <nav class="text-sm text-gray-600" aria-label="Breadcrumb">
                                @yield('breadcrumb')
                            </nav>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Right Side -->
                    <div class="flex items-center space-x-4">
                        <!-- View Site -->
                        <a href="{{ route('home') }}" 
                           target="_blank" 
                           class="hidden md:flex items-center px-4 py-2 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors duration-200 group">
                            <i class="fas fa-external-link-alt mr-2"></i>
                            <span class="text-sm">View Site</span>
                            <span class="ml-2 text-xs text-blue-400 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                <i class="fas fa-external-link"></i>
                            </span>
                        </a>
                        
                        <!-- Notifications -->
                        <div class="relative" x-data="{ open: false }" @click.away="open = false">
                            <button @click="open = !open" 
                                    class="relative text-gray-700 hover:text-blue-600 hover:bg-blue-50 p-2 rounded-lg transition-colors duration-200">
                                <i class="fas fa-bell text-lg"></i>
                                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center animate-pulse">3</span>
                            </button>
                            
                            <!-- Notifications Dropdown -->
                            <div x-show="open" 
                                 x-transition:enter="transition ease-out duration-100" 
                                 x-transition:enter-start="transform opacity-0 scale-95" 
                                 x-transition:enter-end="transform opacity-100 scale-100" 
                                 x-transition:leave="transition ease-in duration-75" 
                                 x-transition:leave-start="transform opacity-100 scale-100" 
                                 x-transition:leave-end="transform opacity-0 scale-95" 
                                 class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl border border-gray-200 z-50">
                                <div class="p-4 border-b border-gray-100">
                                    <h3 class="font-semibold text-gray-800">Notifications</h3>
                                    <p class="text-xs text-gray-500">3 unread notifications</p>
                                </div>
                                <div class="max-h-96 overflow-y-auto">
                                    <!-- Notification items -->
                                    <a href="#" class="flex items-start p-4 hover:bg-gray-50 border-b border-gray-100">
                                        <div class="flex-shrink-0">
                                            <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                                                <i class="fas fa-shopping-cart"></i>
                                            </div>
                                        </div>
                                        <div class="ml-3 flex-1">
                                            <p class="text-sm font-medium text-gray-900">New Order Received</p>
                                            <p class="text-xs text-gray-500">Order #ORD-1234 placed 5 minutes ago</p>
                                        </div>
                                    </a>
                                    <a href="#" class="flex items-start p-4 hover:bg-gray-50 border-b border-gray-100">
                                        <div class="flex-shrink-0">
                                            <div class="w-10 h-10 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center">
                                                <i class="fas fa-exclamation-triangle"></i>
                                            </div>
                                        </div>
                                        <div class="ml-3 flex-1">
                                            <p class="text-sm font-medium text-gray-900">Low Stock Alert</p>
                                            <p class="text-xs text-gray-500">Paracetamol is running low (8 left)</p>
                                        </div>
                                    </a>
                                    <a href="#" class="flex items-start p-4 hover:bg-gray-50">
                                        <div class="flex-shrink-0">
                                            <div class="w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center">
                                                <i class="fas fa-user-plus"></i>
                                            </div>
                                        </div>
                                        <div class="ml-3 flex-1">
                                            <p class="text-sm font-medium text-gray-900">New User Registered</p>
                                            <p class="text-xs text-gray-500">John Doe registered 1 hour ago</p>
                                        </div>
                                    </a>
                                </div>
                              
                            </div>
                        </div>
                        
                        <!-- User Menu -->
                        <div class="relative" x-data="{ open: false }" @click.away="open = false">
                            <button @click="open = !open" 
                                    class="flex items-center space-x-2 text-gray-700 hover:text-blue-600 hover:bg-blue-50 p-2 rounded-lg transition-colors duration-200">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-100 to-blue-200 text-blue-600 flex items-center justify-center border-2 border-white shadow-sm">
                                    <i class="fas fa-user"></i>
                                </div>
                                <span class="hidden md:inline text-sm font-medium">{{ auth()->user()->name }}</span>
                                <i class="fas fa-chevron-down text-xs text-gray-500"></i>
                            </button>
                            
                           <!-- User Dropdown -->
<div x-show="open" 
     x-transition:enter="transition ease-out duration-100" 
     x-transition:enter-start="transform opacity-0 scale-95" 
     x-transition:enter-end="transform opacity-100 scale-100" 
     x-transition:leave="transition ease-in duration-75" 
     x-transition:leave-start="transform opacity-100 scale-100" 
     x-transition:leave-end="transform opacity-0 scale-95" 
     class="absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-xl border border-gray-100 z-50">
    
    <!-- User Info -->
    <div class="px-4 py-3 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-white rounded-t-xl">
        <p class="text-sm font-semibold text-gray-900">{{ auth()->user()->name }}</p>
        <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
    </div>
    
    <!-- Dropdown Items -->
    <a href="{{ route('customer.profile.index') }}" 
       class="flex items-center space-x-3 px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 transition-colors duration-150 border-b border-gray-50">
        <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
            <i class="fas fa-user text-blue-600 text-sm"></i>
        </div>
        <div class="flex-1">
            <p class="font-medium">My Profile</p>
            <p class="text-xs text-gray-500">View & edit profile</p>
        </div>
        <i class="fas fa-chevron-right text-xs text-gray-400"></i>
    </a>
    <!-- Divider -->
    <div class="border-t border-gray-100 my-2"></div>
    
    <!-- Logout -->
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" 
                class="flex items-center space-x-3 w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-red-50 transition-colors duration-150 rounded-b-xl">
            <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                <i class="fas fa-sign-out-alt text-red-600 text-sm"></i>
            </div>
            <div class="flex-1">
                <p class="font-medium">Sign Out</p>
                <p class="text-xs text-red-500">Logout from account</p>
            </div>
            <i class="fas fa-chevron-right text-xs text-red-400"></i>
        </button>
    </form>
</div>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Main Content Area -->
            <main class="p-6">
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="mb-6 bg-gradient-to-r from-green-50 to-green-100 border border-green-200 text-green-800 px-4 py-3 rounded-lg shadow-sm">
                        <div class="flex justify-between items-center">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle mr-3 text-green-600"></i>
                                <span class="font-medium">{{ session('success') }}</span>
                            </div>
                            <button type="button" onclick="this.parentElement.parentElement.remove()" 
                                    class="text-green-600 hover:text-green-800 ml-4">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="mb-6 bg-gradient-to-r from-red-50 to-red-100 border border-red-200 text-red-800 px-4 py-3 rounded-lg shadow-sm">
                        <div class="flex justify-between items-center">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-circle mr-3 text-red-600"></i>
                                <span class="font-medium">{{ session('error') }}</span>
                            </div>
                            <button type="button" onclick="this.parentElement.parentElement.remove()" 
                                    class="text-red-600 hover:text-red-800 ml-4">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                @endif
                
                @if(session('warning'))
                    <div class="mb-6 bg-gradient-to-r from-amber-50 to-amber-100 border border-amber-200 text-amber-800 px-4 py-3 rounded-lg shadow-sm">
                        <div class="flex justify-between items-center">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-triangle mr-3 text-amber-600"></i>
                                <span class="font-medium">{{ session('warning') }}</span>
                            </div>
                            <button type="button" onclick="this.parentElement.parentElement.remove()" 
                                    class="text-amber-600 hover:text-amber-800 ml-4">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                @endif
                
                @if(session('info'))
                    <div class="mb-6 bg-gradient-to-r from-blue-50 to-blue-100 border border-blue-200 text-blue-800 px-4 py-3 rounded-lg shadow-sm">
                        <div class="flex justify-between items-center">
                            <div class="flex items-center">
                                <i class="fas fa-info-circle mr-3 text-blue-600"></i>
                                <span class="font-medium">{{ session('info') }}</span>
                            </div>
                            <button type="button" onclick="this.parentElement.parentElement.remove()" 
                                    class="text-blue-600 hover:text-blue-800 ml-4">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                @endif
                
                <!-- Page Content -->
                @yield('content')
            </main>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    
    <script>
        // Toggle sidebar on mobile
        $('#sidebarToggle').click(function() {
            $('#sidebar').toggleClass('-translate-x-full');
        });
        
        // Close sidebar when clicking outside on mobile
        $(document).click(function(event) {
            if ($(window).width() < 768) {
                if (!$(event.target).closest('#sidebar, #sidebarToggle').length) {
                    $('#sidebar').addClass('-translate-x-full');
                }
            }
        });
        
        // Initialize DataTables
        $(document).ready(function() {
            $('.data-table').DataTable({
                pageLength: 25,
                responsive: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search...",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    paginate: {
                        first: "First",
                        last: "Last",
                        next: "Next",
                        previous: "Previous"
                    }
                }
            });
            
            // Initialize Select2
            $('.select2').select2({
                theme: 'bootstrap4',
                width: '100%'
            });
            
            // Toastr configuration
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "preventDuplicates": true,
                "showDuration": "300",
                "hideDuration": "1000",
                "timeOut": "5000",
                "extendedTimeOut": "1000"
            };
            
            // Display any toast messages from server
            @if(session('toast-success'))
                toastr.success('{{ session('toast-success') }}');
            @endif
            
            @if(session('toast-error'))
                toastr.error('{{ session('toast-error') }}');
            @endif
            
            @if(session('toast-warning'))
                toastr.warning('{{ session('toast-warning') }}');
            @endif
            
            @if(session('toast-info'))
                toastr.info('{{ session('toast-info') }}');
            @endif
        });
        
        // Confirm dialog for delete actions
        function confirmDelete(event, message = 'Are you sure you want to delete this item?') {
            if (!confirm(message)) {
                event.preventDefault();
                return false;
            }
        }
        
        // Auto-dismiss flash messages after 5 seconds
        setTimeout(function() {
            $('.flash-message').fadeOut('slow');
        }, 5000);
    </script>
    
    @stack('scripts')
</body>
</html>