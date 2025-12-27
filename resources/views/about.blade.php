@extends('layouts.app')

@section('title', 'About Us - Online Pharmacy')

@section('content')
<!-- Animated Background -->
<div class="relative min-h-screen overflow-hidden">
    <!-- Gradient Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-cyan-50 to-white"></div>
    
    <!-- Floating Elements -->
    <div class="hidden sm:block absolute top-20 left-10 w-64 h-64 bg-gradient-to-r from-blue-200 to-cyan-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
    <div class="hidden sm:block absolute bottom-20 right-10 w-64 h-64 bg-gradient-to-r from-green-200 to-emerald-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
    <div class="hidden sm:block absolute top-1/2 left-1/3 w-48 h-48 bg-gradient-to-r from-purple-200 to-pink-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    
    <!-- Main Content -->
    <div class="relative z-10">
        <!-- Hero Section -->
        <section class="py-12 md:py-16 lg:py-24">
            <div class="container mx-auto px-4 sm:px-6">
                <div class="text-center max-w-4xl mx-auto animate-slide-in-up">
                    <!-- Badge -->
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 sm:px-4 sm:py-2 bg-gradient-to-r from-blue-100 to-cyan-100 rounded-full mb-4 sm:mb-6 shadow-sm">
                        <i class="fas fa-star text-blue-600 text-xs sm:text-sm"></i>
                        <span class="text-xs sm:text-sm font-semibold text-blue-800">Our Story • Since 2010</span>
                    </div>
                    
                    <!-- Main Heading -->
                    <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-4 sm:mb-6">
                        About <span class="bg-gradient-to-r from-blue-600 via-cyan-500 to-green-500 bg-clip-text text-transparent">BF SUMA</span>
                    </h1>
                    
                    <!-- Subtitle -->
                    <p class="text-lg sm:text-xl md:text-2xl text-gray-600 mb-8 sm:mb-10 leading-relaxed px-2">
                        Your trusted partner in healthcare, delivering quality medicines with 
                        <span class="font-semibold text-blue-600">convenience</span>, 
                        <span class="font-semibold text-cyan-600">care</span>, and 
                        <span class="font-semibold text-green-600">expertise</span>.
                    </p>
                    
                    <!-- Stats Bar -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 max-w-3xl mx-auto mt-8 sm:mt-12">
                        @php
                            $heroStats = [
                                ['value' => '2010', 'label' => 'Founded', 'color' => 'from-blue-400 to-blue-600'],
                                ['value' => '10K+', 'label' => 'Happy Customers', 'color' => 'from-green-400 to-green-600'],
                                ['value' => '5K+', 'label' => 'Products', 'color' => 'from-orange-400 to-orange-600'],
                                ['value' => '24/7', 'label' => 'Support', 'color' => 'from-purple-400 to-purple-600'],
                            ];
                        @endphp
                        
                        @foreach($heroStats as $index => $stat)
                        <div class="bg-white/80 backdrop-blur-sm border border-gray-100 rounded-xl sm:rounded-2xl p-3 sm:p-4 text-center shadow-sm hover:shadow-md transition-all duration-300 animate-slide-in-up"
                             style="animation-delay: {{ $index * 100 + 200 }}ms">
                            <div class="text-xl sm:text-2xl font-bold bg-gradient-to-r {{ $stat['color'] }} bg-clip-text text-transparent">{{ $stat['value'] }}</div>
                            <div class="text-xs sm:text-sm text-gray-600 mt-1">{{ $stat['label'] }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- Mission & Vision Section -->
        <section class="py-12 md:py-16 lg:py-20 bg-gradient-to-b from-white to-blue-50/30">
            <div class="container mx-auto px-4 sm:px-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8 lg:gap-12">
                    <!-- Mission Card -->
                    <div class="bg-white/90 backdrop-blur-sm border border-gray-100 rounded-xl sm:rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 p-6 sm:p-8 md:p-10 animate-slide-in-left">
                        <div class="flex items-start gap-4 sm:gap-6 mb-6">
                            <div class="w-12 h-12 sm:w-16 sm:h-16 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg sm:rounded-xl flex items-center justify-center text-white text-lg sm:text-2xl shadow-lg">
                                <i class="fas fa-bullseye"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2">Our Mission</h2>
                                <div class="w-16 h-1 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full"></div>
                            </div>
                        </div>
                        
                        <div class="space-y-4 sm:space-y-6">
                            <p class="text-gray-600 leading-relaxed text-sm sm:text-base">
                                To revolutionize healthcare accessibility by providing genuine medicines, expert guidance, 
                                and seamless delivery services that put your health first.
                            </p>
                            <div class="bg-gradient-to-r from-blue-50 to-cyan-50 rounded-xl p-4 border border-blue-100">
                                <div class="flex items-start gap-3">
                                    <div class="w-6 h-6 rounded-full bg-blue-100 flex items-center justify-center mt-1 flex-shrink-0">
                                        <i class="fas fa-check text-blue-600 text-xs"></i>
                                    </div>
                                    <div>
                                        <p class="text-blue-700 font-medium text-sm sm:text-base">Quality Assurance</p>
                                        <p class="text-blue-600 text-xs sm:text-sm">All medicines are sourced from licensed manufacturers with proper certifications</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Vision Card -->
                    <div class="bg-white/90 backdrop-blur-sm border border-gray-100 rounded-xl sm:rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 p-6 sm:p-8 md:p-10 animate-slide-in-right">
                        <div class="flex items-start gap-4 sm:gap-6 mb-6">
                            <div class="w-12 h-12 sm:w-16 sm:h-16 bg-gradient-to-r from-cyan-500 to-cyan-600 rounded-lg sm:rounded-xl flex items-center justify-center text-white text-lg sm:text-2xl shadow-lg">
                                <i class="fas fa-eye"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2">Our Vision</h2>
                                <div class="w-16 h-1 bg-gradient-to-r from-cyan-500 to-cyan-600 rounded-full"></div>
                            </div>
                        </div>
                        
                        <div class="space-y-4 sm:space-y-6">
                            <p class="text-gray-600 leading-relaxed text-sm sm:text-base">
                                To be Tanzania's most trusted digital healthcare platform, setting global standards 
                                in pharmaceutical care and customer experience.
                            </p>
                            <div class="bg-gradient-to-r from-cyan-50 to-blue-50 rounded-xl p-4 border border-cyan-100">
                                <div class="flex items-start gap-3">
                                    <div class="w-6 h-6 rounded-full bg-cyan-100 flex items-center justify-center mt-1 flex-shrink-0">
                                        <i class="fas fa-check text-cyan-600 text-xs"></i>
                                    </div>
                                    <div>
                                        <p class="text-cyan-700 font-medium text-sm sm:text-base">Innovation Focus</p>
                                        <p class="text-cyan-600 text-xs sm:text-sm">Continuously improving healthcare delivery through technology</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Core Values -->
        <section class="py-12 md:py-16 lg:py-24">
            <div class="container mx-auto px-4 sm:px-6">
                <!-- Section Header -->
                <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-12 lg:mb-16 animate-slide-in-up">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 sm:px-4 sm:py-2 bg-gradient-to-r from-purple-100 to-pink-100 rounded-full mb-3 sm:mb-4 shadow-sm">
                        <i class="fas fa-gem text-purple-600 text-xs sm:text-sm"></i>
                        <span class="text-xs sm:text-sm font-semibold text-purple-800">Our Principles</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-3 sm:mb-4">Core Values</h2>
                    <p class="text-gray-600 text-sm sm:text-base md:text-lg px-2">The foundation of everything we do at BF SUMA</p>
                </div>

                <!-- Values Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 lg:gap-8">
                    @php
                        $values = [
                            [
                                'icon' => 'fas fa-handshake',
                                'color' => 'from-blue-500 to-blue-600',
                                'title' => 'Trust & Integrity',
                                'description' => 'Building lasting relationships through transparency and ethical practices.',
                                'points' => ['Genuine Medicines', 'Transparent Pricing', 'Secure Transactions'],
                            ],
                            [
                                'icon' => 'fas fa-heart',
                                'color' => 'from-pink-500 to-rose-600',
                                'title' => 'Compassionate Care',
                                'description' => 'Putting patients first with personalized support and empathy.',
                                'points' => ['Patient-Centered', 'Expert Guidance', '24/7 Support'],
                            ],
                            [
                                'icon' => 'fas fa-lightbulb',
                                'color' => 'from-yellow-500 to-orange-600',
                                'title' => 'Innovation',
                                'description' => 'Continuously improving healthcare delivery through technology.',
                                'points' => ['Digital Solutions', 'Process Excellence', 'Future Ready'],
                            ],
                            [
                                'icon' => 'fas fa-shield-alt',
                                'color' => 'from-green-500 to-emerald-600',
                                'title' => 'Quality',
                                'description' => 'Uncompromising standards in products and services.',
                                'points' => ['Quality Control', 'Certified Products', 'Best Practices'],
                            ],
                            [
                                'icon' => 'fas fa-users',
                                'color' => 'from-purple-500 to-purple-600',
                                'title' => 'Community',
                                'description' => 'Supporting and empowering the communities we serve.',
                                'points' => ['Health Awareness', 'Local Support', 'Social Responsibility'],
                            ],
                            [
                                'icon' => 'fas fa-rocket',
                                'color' => 'from-cyan-500 to-blue-600',
                                'title' => 'Excellence',
                                'description' => 'Striving for excellence in every aspect of our service.',
                                'points' => ['Continuous Improvement', 'Expert Team', 'Premium Service'],
                            ]
                        ];
                    @endphp

                    @foreach($values as $index => $value)
                    <div class="group bg-white/90 backdrop-blur-sm border border-gray-100 rounded-xl sm:rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 p-5 sm:p-6 transform hover:-translate-y-1 animate-slide-in-up"
                         style="animation-delay: {{ $index * 100 }}ms">
                        <div class="flex items-start gap-4 mb-4">
                            <div class="relative">
                                <div class="absolute inset-0 bg-gradient-to-r {{ $value['color'] }} rounded-lg blur opacity-30 group-hover:opacity-50 transition-opacity duration-300"></div>
                                <div class="relative w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-r {{ $value['color'] }} rounded-lg flex items-center justify-center text-white text-lg sm:text-xl">
                                    <i class="{{ $value['icon'] }}"></i>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-1 group-hover:text-blue-600 transition-colors duration-300">{{ $value['title'] }}</h3>
                                <p class="text-gray-600 text-xs sm:text-sm">{{ $value['description'] }}</p>
                            </div>
                        </div>
                        
                        <ul class="space-y-2">
                            @foreach($value['points'] as $point)
                            <li class="flex items-center gap-2 text-xs sm:text-sm text-gray-600 animate-slide-in-right" style="animation-delay: {{ $loop->index * 50 }}ms">
                                <div class="w-1.5 h-1.5 rounded-full bg-gradient-to-r {{ $value['color'] }} flex-shrink-0"></div>
                                <span>{{ $point }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Leadership Team -->
        <section class="py-12 md:py-16 lg:py-24 bg-gradient-to-b from-white to-blue-50/30">
            <div class="container mx-auto px-4 sm:px-6">
                <!-- Section Header -->
                <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-12 lg:mb-16 animate-slide-in-up">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 sm:px-4 sm:py-2 bg-gradient-to-r from-cyan-100 to-blue-100 rounded-full mb-3 sm:mb-4 shadow-sm">
                        <i class="fas fa-users-cog text-cyan-600 text-xs sm:text-sm"></i>
                        <span class="text-xs sm:text-sm font-semibold text-cyan-800">Meet The Team</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-3 sm:mb-4">Our Leadership Team</h2>
                    <p class="text-gray-600 text-sm sm:text-base md:text-lg px-2">Dedicated professionals committed to your health and wellbeing</p>
                </div>

                <!-- Team Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6 lg:gap-8">
                    @php
                        $teamMembers = [
                            [
                                'name' => 'Dr. Sarah Johnson',
                                'role' => 'Chief Medical Officer',
                                'experience' => '15+ years medical experience',
                                'icon' => 'fas fa-user-md',
                                'color' => 'from-blue-500 to-blue-600',
                                'social' => ['linkedin', 'twitter', 'envelope']
                            ],
                            [
                                'name' => 'Michael Chen',
                                'role' => 'Operations Director',
                                'experience' => 'Pharmacy operations specialist',
                                'icon' => 'fas fa-user-tie',
                                'color' => 'from-green-500 to-green-600',
                                'social' => ['linkedin', 'twitter', 'envelope']
                            ],
                            [
                                'name' => 'Emily Rodriguez',
                                'role' => 'Pharmacy Manager',
                                'experience' => 'Certified pharmacist',
                                'icon' => 'fas fa-user-nurse',
                                'color' => 'from-pink-500 to-pink-600',
                                'social' => ['linkedin', 'twitter', 'envelope']
                            ],
                            [
                                'name' => 'David Kimani',
                                'role' => 'Customer Support Lead',
                                'experience' => '24/7 service expert',
                                'icon' => 'fas fa-headset',
                                'color' => 'from-purple-500 to-purple-600',
                                'social' => ['linkedin', 'twitter', 'envelope']
                            ]
                        ];
                    @endphp

                    @foreach($teamMembers as $index => $member)
                    <div class="group bg-white/90 backdrop-blur-sm border border-gray-100 rounded-xl sm:rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 p-5 sm:p-6 text-center transform hover:-translate-y-1 animate-slide-in-up"
                         style="animation-delay: {{ $index * 100 + 200 }}ms">
                        <!-- Avatar -->
                        <div class="mb-4 sm:mb-6">
                            <div class="relative w-20 h-20 sm:w-24 sm:h-24 mx-auto">
                                <div class="absolute inset-0 bg-gradient-to-r {{ $member['color'] }} rounded-full blur opacity-30 group-hover:opacity-50 transition-opacity duration-300"></div>
                                <div class="relative w-full h-full bg-gradient-to-r {{ $member['color'] }} rounded-full flex items-center justify-center text-white text-2xl sm:text-3xl shadow-lg">
                                    <i class="{{ $member['icon'] }}"></i>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Member Info -->
                        <h3 class="font-bold text-lg sm:text-xl text-gray-900 mb-1 group-hover:text-blue-600 transition-colors duration-300">{{ $member['name'] }}</h3>
                        <p class="text-sm font-medium text-gray-600 mb-2">{{ $member['role'] }}</p>
                        <p class="text-gray-500 text-xs sm:text-sm mb-4 px-2">{{ $member['experience'] }}</p>
                        
                        <!-- Social Links -->
                        <div class="flex justify-center space-x-2">
                            @foreach($member['social'] as $social)
                            <a href="#" 
                               class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-gradient-to-r {{ $member['color'] }} hover:text-white transition-all duration-300 transform hover:scale-110">
                                @if($social == 'linkedin')
                                <i class="fab fa-linkedin-in text-xs"></i>
                                @elseif($social == 'twitter')
                                <i class="fab fa-twitter text-xs"></i>
                                @else
                                <i class="fas fa-envelope text-xs"></i>
                                @endif
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Achievement Stats -->
        <section class="py-12 md:py-16 lg:py-20">
            <div class="container mx-auto px-4 sm:px-6">
                <div class="bg-gradient-to-r from-blue-600 via-cyan-500 to-green-500 rounded-2xl sm:rounded-3xl shadow-xl overflow-hidden animate-slide-in-up">
                    <div class="grid grid-cols-2 lg:grid-cols-4 p-6 sm:p-8 md:p-10 lg:p-12">
                        @php
                            $achievements = [
                                [
                                    'value' => '10,000+', 
                                    'label' => 'Happy Customers', 
                                    'icon' => 'fas fa-smile',
                                    'delay' => 0
                                ],
                                [
                                    'value' => '5,000+', 
                                    'label' => 'Medicines Available', 
                                    'icon' => 'fas fa-pills',
                                    'delay' => 100
                                ],
                                [
                                    'value' => '50+', 
                                    'label' => 'Trusted Brands', 
                                    'icon' => 'fas fa-award',
                                    'delay' => 200
                                ],
                                [
                                    'value' => '24/7', 
                                    'label' => 'Customer Support', 
                                    'icon' => 'fas fa-headset',
                                    'delay' => 300
                                ]
                            ];
                        @endphp

                        @foreach($achievements as $achievement)
                        <div class="text-center p-3 sm:p-4 animate-slide-in-up" style="animation-delay: {{ $achievement['delay'] }}ms">
                            <div class="inline-flex items-center justify-center w-12 h-12 sm:w-14 sm:h-14 md:w-16 md:h-16 rounded-full bg-white/10 mb-3 sm:mb-4">
                                <i class="{{ $achievement['icon'] }} text-white text-lg sm:text-xl md:text-2xl"></i>
                            </div>
                            <div class="text-2xl sm:text-3xl md:text-4xl font-bold text-white mb-1 sm:mb-2">{{ $achievement['value'] }}</div>
                            <div class="text-blue-100 font-medium text-xs sm:text-sm">{{ $achievement['label'] }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-12 md:py-16 lg:py-24">
            <div class="container mx-auto px-4 sm:px-6">
                <div class="bg-gradient-to-r from-blue-500 via-cyan-500 to-green-500 rounded-2xl sm:rounded-3xl shadow-xl p-6 sm:p-8 md:p-10 lg:p-12 text-white text-center relative overflow-hidden animate-slide-in-up">
                    <!-- Background pattern -->
                    <div class="absolute inset-0 opacity-10">
                        <div class="absolute inset-0" style="background-image: url('https://www.transparenttextures.com/patterns/diagonal-stripes.png'); background-size: cover;"></div>
                    </div>
                    
                    <div class="relative z-10 max-w-3xl mx-auto">
                        <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold mb-4 sm:mb-6">Ready to Experience Premium Healthcare?</h2>
                        <p class="text-lg sm:text-xl mb-6 sm:mb-8 text-blue-100 leading-relaxed">
                            Join thousands of satisfied customers who trust us with their health
                        </p>
                        <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center">
                            <a href="{{ route('customer.medicines.index') }}" 
                               class="group bg-white text-blue-600 px-6 py-3 sm:px-8 sm:py-4 rounded-xl font-semibold hover:shadow-xl transition-all duration-300 hover:-translate-y-1 transform flex items-center justify-center gap-2 text-sm sm:text-base">
                                <i class="fas fa-shopping-cart"></i>
                                <span>Shop Medicines</span>
                                <i class="fas fa-arrow-right ml-1 group-hover:translate-x-1 transition-transform duration-300"></i>
                            </a>
                            <a href="{{ route('contact') }}" 
                               class="group bg-transparent border-2 border-white text-white px-6 py-3 sm:px-8 sm:py-4 rounded-xl font-semibold hover:bg-white hover:text-blue-600 transition-all duration-300 hover:-translate-y-1 transform flex items-center justify-center gap-2 text-sm sm:text-base">
                                <i class="fas fa-headset"></i>
                                <span>Contact Us</span>
                                <i class="fas fa-arrow-right ml-1 group-hover:translate-x-1 transition-transform duration-300"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- Custom CSS for sliding animations -->
<style>
    /* Animation keyframes */
    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes slideInDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* Animation classes */
    .animate-slide-in-left {
        animation: slideInLeft 0.8s ease-out forwards;
        opacity: 0;
    }
    
    .animate-slide-in-right {
        animation: slideInRight 0.8s ease-out forwards;
        opacity: 0;
    }
    
    .animate-slide-in-up {
        animation: slideInUp 0.8s ease-out forwards;
        opacity: 0;
    }
    
    .animate-slide-in-down {
        animation: slideInDown 0.8s ease-out forwards;
        opacity: 0;
    }
    
    /* Responsive adjustments */
    @media (max-width: 640px) {
        .animate-slide-in-left,
        .animate-slide-in-right,
        .animate-slide-in-up,
        .animate-slide-in-down {
            animation-duration: 0.6s;
        }
    }
    
    /* Smooth scrolling */
    html {
        scroll-behavior: smooth;
    }
    
    /* Touch-friendly adjustments */
    @media (max-width: 768px) {
        button, a {
            min-height: 44px;
            min-width: 44px;
        }
    }
    
    /* Prevent animation on mobile for performance */
    @media (prefers-reduced-motion: reduce) {
        * {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
        }
    }
</style>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- JavaScript for scroll-triggered animations -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Optimize animations for mobile
        const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        
        if (isMobile) {
            // Reduce animation duration on mobile
            document.querySelectorAll('.animate-slide-in-left, .animate-slide-in-right, .animate-slide-in-up, .animate-slide-in-down').forEach(el => {
                el.style.animationDuration = '0.6s';
            });
        }
        
        // Create intersection observer for scroll animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const element = entry.target;
                    // Get animation delay from inline style or default to 0
                    const animationDelay = element.style.animationDelay || '0ms';
                    const delayMs = parseInt(animationDelay);
                    
                    // Apply animation
                    element.style.animationPlayState = 'running';
                    
                    // Remove animation class after animation completes
                    setTimeout(() => {
                        element.style.opacity = '1';
                        element.style.transform = 'none';
                    }, delayMs + 800);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        // Observe all animated elements
        document.querySelectorAll('.animate-slide-in-left, .animate-slide-in-right, .animate-slide-in-up, .animate-slide-in-down').forEach(el => {
            observer.observe(el);
        });
        
        // Add loading="lazy" to images for better performance
        document.querySelectorAll('img').forEach(img => {
            if (!img.hasAttribute('loading')) {
                img.setAttribute('loading', 'lazy');
            }
        });
    });
</script>
@endsection