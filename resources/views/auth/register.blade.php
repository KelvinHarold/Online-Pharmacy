@extends('layouts.auth')

@section('title', 'Register - Online Pharmacy')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 via-white to-cyan-50 py-8 px-4 sm:px-6 lg:px-8">
    <!-- Floating Elements -->
    <div class="hidden sm:block absolute top-20 left-10 w-64 h-64 bg-gradient-to-r from-blue-200 to-cyan-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
    <div class="hidden sm:block absolute bottom-20 right-10 w-64 h-64 bg-gradient-to-r from-green-200 to-emerald-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
    
    <!-- Main Content -->
    <div class="relative z-10 w-full max-w-md">
        <!-- Register Card -->
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-2xl border border-gray-100 animate-slide-in-up overflow-hidden">
            <!-- Card Header -->
            <div class="p-8 text-center">
                <!-- Logo -->
                <div class="flex justify-center mb-6">
                    <div class="relative">
                        <div class="absolute -inset-1 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full blur opacity-20"></div>
                        <div class="relative w-16 h-16 rounded-full overflow-hidden border-4 border-white shadow-lg">
                            @if(file_exists(public_path('logo.png')))
                                <img src="{{ asset('logo.png') }}" alt="Pharmacy Logo" class="w-full h-full object-cover">
                            @elseif(file_exists(public_path('logo.jpg')))
                                <img src="{{ asset('logo.jpg') }}" alt="Pharmacy Logo" class="w-full h-full object-cover">
                            @elseif(file_exists(public_path('logo.svg')))
                                <img src="{{ asset('logo.svg') }}" alt="Pharmacy Logo" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                                    <i class="fas fa-heartbeat text-white text-xl"></i>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Welcome Text -->
                <div class="mb-8">
                    <h1 class="text-2xl font-bold text-gray-900">Create Your Account</h1>
                    <p class="text-gray-600 mt-2">Join our pharmacy community</p>
                </div>

                <!-- Error Messages -->
                @if($errors->any())
                <div class="mb-6 p-4 bg-gradient-to-r from-red-50 to-red-100 border-l-4 border-red-400 rounded-lg animate-slide-in-up">
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-circle text-red-500 mt-0.5"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-red-800 mb-1">Registration failed</p>
                            <ul class="text-xs text-red-600 space-y-1">
                                @foreach($errors->all() as $error)
                                <li class="flex items-center gap-2">
                                    <i class="fas fa-circle text-xs"></i>
                                    <span>{{ $error }}</span>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Register Form -->
                <form class="space-y-4" action="{{ route('register') }}" method="POST">
                    @csrf
                    
                    <!-- Full Name -->
                    <div class="space-y-2">
                        <label for="name" class="block text-sm font-medium text-gray-700">
                            Full Name
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user text-gray-400 group-focus-within:text-blue-500 transition-colors duration-200"></i>
                            </div>
                            <input type="text" name="name" id="name" required value="{{ old('name') }}"
                                class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white text-gray-900 placeholder-gray-400"
                                placeholder="John Doe">
                        </div>
                    </div>

                    <!-- Email Address -->
                    <div class="space-y-2">
                        <label for="email" class="block text-sm font-medium text-gray-700">
                            Email Address
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-400 group-focus-within:text-blue-500 transition-colors duration-200"></i>
                            </div>
                            <input type="email" name="email" id="email" required value="{{ old('email') }}"
                                class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white text-gray-900 placeholder-gray-400"
                                placeholder="you@example.com">
                        </div>
                    </div>

                    <!-- Phone Number -->
                    <div class="space-y-2">
                        <label for="phone" class="block text-sm font-medium text-gray-700">
                            Phone Number
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-phone text-gray-400 group-focus-within:text-blue-500 transition-colors duration-200"></i>
                            </div>
                            <input type="tel" name="phone" id="phone" required value="{{ old('phone') }}"
                                class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white text-gray-900 placeholder-gray-400"
                                placeholder="+255 123 456 789">
                        </div>
                    </div>

                    <!-- Gender and Date of Birth -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Gender -->
                        <div class="space-y-2">
                            <label for="gender" class="block text-sm font-medium text-gray-700">
                                Gender
                            </label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-venus-mars text-gray-400 group-focus-within:text-blue-500 transition-colors duration-200"></i>
                                </div>
                                <select name="gender" id="gender" required
                                    class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white text-gray-900 appearance-none">
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                        </div>

                        <!-- Date of Birth -->
                        <div class="space-y-2">
                            <label for="date_of_birth" class="block text-sm font-medium text-gray-700">
                                Date of Birth
                            </label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-calendar-alt text-gray-400 group-focus-within:text-blue-500 transition-colors duration-200"></i>
                                </div>
                                <input type="date" name="date_of_birth" id="date_of_birth" required value="{{ old('date_of_birth') }}"
                                    class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white text-gray-900">
                            </div>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="space-y-2">
                        <label for="address" class="block text-sm font-medium text-gray-700">
                            Address
                        </label>
                        <div class="relative group">
                            <div class="absolute top-3 left-3">
                                <i class="fas fa-map-marker-alt text-gray-400 group-focus-within:text-blue-500 transition-colors duration-200"></i>
                            </div>
                            <textarea name="address" id="address" rows="2" required
                                class="block w-full pl-10 pr-4 py-3 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white text-gray-900 resize-none placeholder-gray-400"
                                placeholder="Your complete address">{{ old('address') }}</textarea>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="space-y-2">
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            Password
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400 group-focus-within:text-blue-500 transition-colors duration-200"></i>
                            </div>
                            <input type="password" name="password" id="password" required
                                class="block w-full pl-10 pr-10 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white text-gray-900 placeholder-gray-400"
                                placeholder="Minimum 8 characters">
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="space-y-2">
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                            Confirm Password
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400 group-focus-within:text-blue-500 transition-colors duration-200"></i>
                            </div>
                            <input type="password" name="password_confirmation" id="password_confirmation" required
                                class="block w-full pl-10 pr-10 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white text-gray-900 placeholder-gray-400"
                                placeholder="Confirm your password">
                        </div>
                    </div>

                    <!-- Terms Agreement -->
                    <div class="flex items-start pt-2">
                        <div class="flex items-center h-5">
                            <input id="terms" name="terms" type="checkbox" required
                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                {{ old('terms') ? 'checked' : '' }}>
                        </div>
                        <div class="ml-3">
                            <label for="terms" class="text-sm text-gray-700">
                                I agree to the
                                <a href="#" class="font-medium text-blue-600 hover:text-blue-800">Terms</a>
                                and
                                <a href="#" class="font-medium text-blue-600 hover:text-blue-800">Privacy Policy</a>
                            </label>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button type="submit"
                            class="group w-full bg-gradient-to-r from-blue-500 to-blue-600 text-white py-3 rounded-xl font-semibold hover:from-blue-600 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 transform hover:-translate-y-0.5 hover:shadow-lg flex items-center justify-center gap-2">
                            <i class="fas fa-user-plus"></i>
                            <span>Create Account</span>
                            <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-200"></i>
                        </button>
                    </div>
                </form>

                <!-- Login Link -->
                <div class="mt-8 text-center">
                    <p class="text-sm text-gray-600">
                        Already have an account?
                        <a href="{{ route('login') }}" 
                           class="font-medium text-blue-600 hover:text-blue-800 transition duration-200 ml-1 hover:underline">
                            Sign in here
                        </a>
                    </p>
                </div>
            </div>
            
            <!-- Card Footer -->
            <div class="bg-gray-50 px-8 py-4 border-t border-gray-100">
                <p class="text-xs text-gray-500 text-center">
                    By creating an account, you agree to our
                    <a href="#" class="text-blue-600 hover:text-blue-800">Terms</a> and
                    <a href="#" class="text-blue-600 hover:text-blue-800">Privacy Policy</a>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Custom CSS for animations -->
<style>
    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-slide-in-up {
        animation: slideInUp 0.5s ease-out forwards;
    }
    
    /* Ensure full height */
    html, body {
        height: 100%;
        margin: 0;
    }
    
    /* Smooth transitions */
    * {
        transition: all 0.2s ease-in-out;
    }
    
    /* Custom scrollbar for select */
    select {
        scrollbar-width: thin;
        scrollbar-color: #3b82f6 #f3f4f6;
    }
    
    select::-webkit-scrollbar {
        width: 6px;
    }
    
    select::-webkit-scrollbar-track {
        background: #f3f4f6;
        border-radius: 3px;
    }
    
    select::-webkit-scrollbar-thumb {
        background-color: #3b82f6;
        border-radius: 3px;
    }
</style>

<!-- JavaScript for form interactions -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add loading state to form
        const form = document.querySelector('form');
        const submitButton = form.querySelector('button[type="submit"]');
        
        form.addEventListener('submit', function() {
            if (submitButton) {
                const originalHTML = submitButton.innerHTML;
                submitButton.innerHTML = `
                    <i class="fas fa-spinner fa-spin animate-spin"></i>
                    <span class="ml-2">Creating account...</span>
                `;
                submitButton.disabled = true;
                
                // Restore after 5 seconds if still on page
                setTimeout(() => {
                    submitButton.innerHTML = originalHTML;
                    submitButton.disabled = false;
                }, 5000);
            }
        });
        
        // Phone number formatting
        const phoneInput = document.getElementById('phone');
        if (phoneInput) {
            phoneInput.addEventListener('input', function(e) {
                let value = this.value.replace(/\D/g, '');
                if (value.startsWith('255')) {
                    value = '+' + value;
                } else if (value.length > 0 && !value.startsWith('+')) {
                    value = '+255' + value;
                }
                
                // Format: +255 XXX XXX XXX
                if (value.length > 4) {
                    value = value.replace(/(\+\d{3})(\d{3})(\d{3})(\d{3})/, '$1 $2 $3 $4');
                }
                
                this.value = value;
            });
        }
        
        // Date of birth validation
        const dobInput = document.getElementById('date_of_birth');
        if (dobInput) {
            // Set max date to today
            const today = new Date().toISOString().split('T')[0];
            dobInput.max = today;
            
            // Set min date (100 years ago)
            const hundredYearsAgo = new Date();
            hundredYearsAgo.setFullYear(hundredYearsAgo.getFullYear() - 100);
            dobInput.min = hundredYearsAgo.toISOString().split('T')[0];
            
            // Set default value if empty and user is likely adult
            if (!dobInput.value) {
                const defaultDate = new Date();
                defaultDate.setFullYear(defaultDate.getFullYear() - 25);
                dobInput.value = defaultDate.toISOString().split('T')[0];
            }
        }
        
        // Password strength indicator
        const passwordInput = document.getElementById('password');
        const confirmPasswordInput = document.getElementById('password_confirmation');
        
        if (passwordInput && confirmPasswordInput) {
            function validatePassword() {
                const password = passwordInput.value;
                const confirmPassword = confirmPasswordInput.value;
                
                if (confirmPassword && password !== confirmPassword) {
                    confirmPasswordInput.style.borderColor = '#f87171';
                    confirmPasswordInput.style.boxShadow = '0 0 0 2px rgba(248, 113, 113, 0.2)';
                } else {
                    confirmPasswordInput.style.borderColor = '';
                    confirmPasswordInput.style.boxShadow = '';
                }
            }
            
            passwordInput.addEventListener('input', validatePassword);
            confirmPasswordInput.addEventListener('input', validatePassword);
        }
        
        // Add focus effects to inputs
        const inputs = form.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('ring-2', 'ring-blue-500', 'ring-opacity-20');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('ring-2', 'ring-blue-500', 'ring-opacity-20');
            });
        });
        
        // Prevent form resubmission on refresh
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    });
</script>
@endsection