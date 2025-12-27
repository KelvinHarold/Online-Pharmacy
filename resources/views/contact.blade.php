@extends('layouts.app')

@section('title', 'Contact Us - Online Pharmacy')

@section('content')
<!-- Animated Background -->
<div class="relative min-h-screen overflow-hidden">
    <!-- Gradient Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-cyan-50 to-white"></div>
    
    <!-- Floating Elements -->
    <div class="hidden sm:block absolute top-20 left-10 w-64 h-64 bg-gradient-to-r from-blue-200 to-cyan-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
    <div class="hidden sm:block absolute bottom-20 right-10 w-64 h-64 bg-gradient-to-r from-green-200 to-emerald-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
    <div class="hidden sm:block absolute top-1/3 right-1/4 w-48 h-48 bg-gradient-to-r from-purple-200 to-pink-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    
    <!-- Main Content -->
    <div class="relative z-10">
        <!-- Hero Section -->
        <section class="py-12 md:py-16 lg:py-24">
            <div class="container mx-auto px-4 sm:px-6">
                <div class="text-center max-w-4xl mx-auto animate-slide-in-up">
                    <!-- Badge -->
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 sm:px-4 sm:py-2 bg-gradient-to-r from-blue-100 to-cyan-100 rounded-full mb-4 sm:mb-6 shadow-sm">
                        <i class="fas fa-headset text-blue-600 text-xs sm:text-sm"></i>
                        <span class="text-xs sm:text-sm font-semibold text-blue-800">Get in Touch • 24/7 Support</span>
                    </div>
                    
                    <!-- Main Heading -->
                    <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-4 sm:mb-6">
                        Contact <span class="bg-gradient-to-r from-blue-600 via-cyan-500 to-green-500 bg-clip-text text-transparent">BF SUMA</span>
                    </h1>
                    
                    <!-- Subtitle -->
                    <p class="text-lg sm:text-xl md:text-2xl text-gray-600 mb-8 sm:mb-10 leading-relaxed px-2">
                        We're here to help you 24/7. Reach out for questions, support, or medical advice.
                    </p>
                    
                    <!-- Quick Stats -->
                    <div class="grid grid-cols-3 gap-3 sm:gap-4 max-w-2xl mx-auto mt-8 sm:mt-12">
                        <div class="text-center animate-slide-in-left" style="animation-delay: 100ms">
                            <div class="text-xl sm:text-2xl font-bold bg-gradient-to-r from-blue-500 to-blue-600 bg-clip-text text-transparent flex items-center justify-center gap-1 sm:gap-2">
                                <i class="fas fa-clock text-blue-500"></i>
                                <span>24/7</span>
                            </div>
                            <div class="text-xs sm:text-sm text-gray-600 mt-1">Support</div>
                        </div>
                        <div class="text-center animate-slide-in-up" style="animation-delay: 200ms">
                            <div class="text-xl sm:text-2xl font-bold bg-gradient-to-r from-green-500 to-green-600 bg-clip-text text-transparent flex items-center justify-center gap-1 sm:gap-2">
                                <i class="fas fa-bolt text-green-500"></i>
                                <span>15min</span>
                            </div>
                            <div class="text-xs sm:text-sm text-gray-600 mt-1">Response Time</div>
                        </div>
                        <div class="text-center animate-slide-in-right" style="animation-delay: 300ms">
                            <div class="text-xl sm:text-2xl font-bold bg-gradient-to-r from-orange-500 to-orange-600 bg-clip-text text-transparent flex items-center justify-center gap-1 sm:gap-2">
                                <i class="fas fa-check-circle text-orange-500"></i>
                                <span>100%</span>
                            </div>
                            <div class="text-xs sm:text-sm text-gray-600 mt-1">Satisfaction</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Contact Section -->
        <section class="pb-12 md:pb-16 lg:pb-20">
            <div class="container mx-auto px-4 sm:px-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8 lg:gap-12">
                    <!-- Contact Information -->
                    <div class="animate-slide-in-left" style="animation-delay: 200ms">
                        <div class="bg-white/90 backdrop-blur-sm border border-gray-100 rounded-xl sm:rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 p-6 sm:p-8">
                            <div class="flex items-center gap-3 mb-6 sm:mb-8">
                                <div class="w-10 sm:w-12 h-1 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full"></div>
                                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">Get In Touch</h2>
                            </div>
                            
                            <div class="space-y-6 sm:space-y-8">
                                @php
                                    $contactInfo = [
                                        [
                                            'icon' => 'fas fa-map-marker-alt',
                                            'color' => 'from-blue-500 to-blue-600',
                                            'title' => 'Our Location',
                                            'details' => '123 Medical Street<br>Dar es Salaam, Tanzania',
                                        ],
                                        [
                                            'icon' => 'fas fa-phone',
                                            'color' => 'from-green-500 to-green-600',
                                            'title' => 'Phone Numbers',
                                            'details' => 'Customer Support: +255 123 456 789<br>Emergency Line: +255 987 654 321',
                                        ],
                                        [
                                            'icon' => 'fas fa-envelope',
                                            'color' => 'from-cyan-500 to-cyan-600',
                                            'title' => 'Email Address',
                                            'details' => 'General Inquiries: info@bfsuma.co.tz<br>Support: support@bfsuma.co.tz',
                                        ],
                                        [
                                            'icon' => 'fas fa-clock',
                                            'color' => 'from-purple-500 to-purple-600',
                                            'title' => 'Working Hours',
                                            'details' => 'Monday - Friday: 8:00 AM - 10:00 PM<br>Saturday - Sunday: 9:00 AM - 8:00 PM<br><span class="text-green-600 font-semibold">24/7 Emergency Support Available</span>',
                                        ]
                                    ];
                                @endphp
                                
                                @foreach($contactInfo as $item)
                                <div class="flex items-start gap-4 group">
                                    <div class="relative">
                                        <div class="absolute inset-0 bg-gradient-to-r {{ $item['color'] }} rounded-full blur opacity-30 group-hover:opacity-50 transition-opacity duration-300"></div>
                                        <div class="relative w-12 h-12 sm:w-14 sm:h-14 bg-gradient-to-r {{ $item['color'] }} rounded-full flex items-center justify-center text-white text-lg sm:text-xl shadow-lg">
                                            <i class="{{ $item['icon'] }}"></i>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="font-bold text-base sm:text-lg text-gray-900 mb-1 group-hover:text-blue-600 transition-colors duration-300">{{ $item['title'] }}</h3>
                                        <p class="text-gray-600 leading-relaxed text-sm sm:text-base">{!! $item['details'] !!}</p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            
                            <!-- Social Media -->
                            <div class="mt-10 sm:mt-12 pt-6 sm:pt-8 border-t border-gray-100">
                                <h3 class="text-xl font-bold text-gray-900 mb-5 sm:mb-6">Follow & Connect</h3>
                                <div class="flex flex-wrap gap-2 sm:gap-3">
                                    @php
                                        $socialMedia = [
                                            ['icon' => 'fab fa-facebook-f', 'color' => 'from-blue-500 to-blue-700', 'label' => 'Facebook'],
                                            ['icon' => 'fab fa-twitter', 'color' => 'from-sky-400 to-sky-600', 'label' => 'Twitter'],
                                            ['icon' => 'fab fa-instagram', 'color' => 'from-pink-500 to-rose-600', 'label' => 'Instagram'],
                                            ['icon' => 'fab fa-youtube', 'color' => 'from-red-500 to-red-600', 'label' => 'YouTube'],
                                            ['icon' => 'fab fa-linkedin-in', 'color' => 'from-blue-600 to-blue-800', 'label' => 'LinkedIn'],
                                            ['icon' => 'fab fa-whatsapp', 'color' => 'from-green-500 to-green-600', 'label' => 'WhatsApp'],
                                        ];
                                    @endphp
                                    
                                    @foreach($socialMedia as $social)
                                    <a href="#" 
                                       class="group relative overflow-hidden bg-gradient-to-r {{ $social['color'] }} text-white rounded-full hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 flex items-center gap-2 px-3 sm:px-4 py-2 sm:py-2.5">
                                        <div class="relative z-10 flex items-center gap-1.5">
                                            <i class="{{ $social['icon'] }} text-sm"></i>
                                            <span class="text-xs font-medium">{{ $social['label'] }}</span>
                                        </div>
                                    </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Contact Form -->
                    <div class="animate-slide-in-right" style="animation-delay: 200ms">
                        <div class="bg-white/90 backdrop-blur-sm border border-gray-100 rounded-xl sm:rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 p-6 sm:p-8">
                            <div class="flex items-center gap-3 mb-6 sm:mb-8">
                                <div class="w-10 sm:w-12 h-1 bg-gradient-to-r from-green-500 to-green-600 rounded-full"></div>
                                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">Send Message</h2>
                            </div>
                            
                            @if(session('success'))
                            <div class="mb-6 p-4 bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-xl animate-slide-in-down">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center text-white">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">Message Sent Successfully!</p>
                                        <p class="text-gray-600 text-sm">{{ session('success') }}</p>
                                    </div>
                                </div>
                            </div>
                            @endif
                            
                            <form action="" method="POST">
                                @csrf
                                <div class="space-y-5 sm:space-y-6">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                                        <div>
                                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Your Name *</label>
                                            <div class="relative group">
                                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                    <i class="fas fa-user text-gray-400 group-focus-within:text-blue-500 transition-colors duration-300"></i>
                                                </div>
                                                <input type="text" id="name" name="name" required
                                                    class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg sm:rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 text-gray-900 placeholder-gray-400"
                                                    placeholder="John Doe">
                                            </div>
                                        </div>
                                        
                                        <div>
                                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                                            <div class="relative group">
                                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                    <i class="fas fa-envelope text-gray-400 group-focus-within:text-blue-500 transition-colors duration-300"></i>
                                                </div>
                                                <input type="email" id="email" name="email" required
                                                    class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg sm:rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 text-gray-900 placeholder-gray-400"
                                                    placeholder="john@example.com">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <i class="fas fa-phone text-gray-400 group-focus-within:text-blue-500 transition-colors duration-300"></i>
                                            </div>
                                            <input type="tel" id="phone" name="phone"
                                                class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg sm:rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 text-gray-900 placeholder-gray-400"
                                                placeholder="+255 123 456 789">
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Subject *</label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <i class="fas fa-tag text-gray-400 group-focus-within:text-blue-500 transition-colors duration-300"></i>
                                            </div>
                                            <select id="subject" name="subject" required
                                                class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg sm:rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 text-gray-900 appearance-none bg-white">
                                                <option value="">Select a subject</option>
                                                <option value="general">General Inquiry</option>
                                                <option value="order">Order Related</option>
                                                <option value="medicine">Medicine Information</option>
                                                <option value="delivery">Delivery Issues</option>
                                                <option value="feedback">Feedback</option>
                                                <option value="emergency">Emergency Support</option>
                                                <option value="other">Other</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message *</label>
                                        <div class="relative group">
                                            <div class="absolute top-3 left-3">
                                                <i class="fas fa-comment text-gray-400 group-focus-within:text-blue-500 transition-colors duration-300"></i>
                                            </div>
                                            <textarea id="message" name="message" rows="4" required
                                                class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg sm:rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 resize-none text-gray-900 placeholder-gray-400"
                                                placeholder="How can we help you today?"></textarea>
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <button type="submit"
                                            class="group w-full bg-gradient-to-r from-blue-500 to-blue-600 text-white py-3 sm:py-4 rounded-lg sm:rounded-xl font-semibold hover:from-blue-600 hover:to-blue-700 transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg flex items-center justify-center gap-2 sm:gap-3">
                                            <i class="fas fa-paper-plane"></i>
                                            <span>Send Message Now</span>
                                            <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="py-12 md:py-16 lg:py-20 bg-gradient-to-b from-white to-blue-50/30">
            <div class="container mx-auto px-4 sm:px-6">
                <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-12 lg:mb-16 animate-slide-in-up">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 sm:px-4 sm:py-2 bg-gradient-to-r from-orange-100 to-yellow-100 rounded-full mb-3 sm:mb-4 shadow-sm">
                        <i class="fas fa-question-circle text-orange-600 text-xs sm:text-sm"></i>
                        <span class="text-xs sm:text-sm font-semibold text-orange-800">Quick Help</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-3 sm:mb-4">Frequently Asked Questions</h2>
                    <p class="text-gray-600 text-sm sm:text-base md:text-lg px-2">Quick answers to common questions</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
                    @php
                        $faqs = [
                            [
                                'question' => 'How do I place an order?',
                                'answer' => 'Browse medicines, add to cart, and checkout. No payment required - just book and we\'ll confirm via phone.',
                                'icon' => 'fas fa-shopping-cart',
                                'color' => 'from-blue-500 to-blue-600',
                                'delay' => 0
                            ],
                            [
                                'question' => 'Are your medicines genuine?',
                                'answer' => 'Yes! We source all medicines directly from licensed manufacturers and distributors with proper quality control.',
                                'icon' => 'fas fa-shield-alt',
                                'color' => 'from-green-500 to-green-600',
                                'delay' => 100
                            ],
                            [
                                'question' => 'Do you deliver everywhere?',
                                'answer' => 'We deliver within major cities. Please check our delivery coverage during checkout.',
                                'icon' => 'fas fa-truck',
                                'color' => 'from-purple-500 to-purple-600',
                                'delay' => 200
                            ],
                            [
                                'question' => 'Can I get prescription medicines?',
                                'answer' => 'Yes, prescription medicines are available. You\'ll need to upload a valid prescription from a licensed doctor.',
                                'icon' => 'fas fa-prescription',
                                'color' => 'from-cyan-500 to-cyan-600',
                                'delay' => 300
                            ],
                            [
                                'question' => 'How long does delivery take?',
                                'answer' => 'Within city limits: 2-4 hours. Outside cities: 24-48 hours depending on location.',
                                'icon' => 'fas fa-clock',
                                'color' => 'from-orange-500 to-orange-600',
                                'delay' => 400
                            ],
                            [
                                'question' => 'Is emergency delivery available?',
                                'answer' => 'Yes! We offer emergency delivery within 1 hour for critical medicines. Call our emergency line.',
                                'icon' => 'fas fa-ambulance',
                                'color' => 'from-red-500 to-red-600',
                                'delay' => 500
                            ]
                        ];
                    @endphp
                    
                    @foreach($faqs as $faq)
                    <div class="group bg-white/90 backdrop-blur-sm border border-gray-100 rounded-xl sm:rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 p-5 sm:p-6 transform hover:-translate-y-1 animate-slide-in-up"
                         style="animation-delay: {{ $faq['delay'] }}ms">
                        <div class="flex items-start gap-4">
                            <div class="relative">
                                <div class="absolute inset-0 bg-gradient-to-r {{ $faq['color'] }} rounded-lg blur opacity-30 group-hover:opacity-50 transition-opacity duration-300"></div>
                                <div class="relative w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-r {{ $faq['color'] }} rounded-lg flex items-center justify-center text-white text-lg sm:text-xl">
                                    <i class="{{ $faq['icon'] }}"></i>
                                </div>
                            </div>
                            <div class="flex-1">
                                <h3 class="font-bold text-base sm:text-lg text-gray-900 mb-2 group-hover:text-blue-600 transition-colors duration-300">{{ $faq['question'] }}</h3>
                                <p class="text-gray-600 leading-relaxed text-sm sm:text-base">{{ $faq['answer'] }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Map Section -->
        <section class="py-12 md:py-16 lg:py-20">
            <div class="container mx-auto px-4 sm:px-6">
                <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-12 lg:mb-16 animate-slide-in-up">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 sm:px-4 sm:py-2 bg-gradient-to-r from-emerald-100 to-green-100 rounded-full mb-3 sm:mb-4 shadow-sm">
                        <i class="fas fa-map-marked-alt text-emerald-600 text-xs sm:text-sm"></i>
                        <span class="text-xs sm:text-sm font-semibold text-emerald-800">Visit Us</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-3 sm:mb-4">Our Location</h2>
                    <p class="text-gray-600 text-sm sm:text-base md:text-lg px-2">Find us easily with these directions</p>
                </div>

                <div class="bg-white/90 backdrop-blur-sm border border-gray-100 rounded-xl sm:rounded-2xl shadow-lg overflow-hidden animate-slide-in-up">
                    <div class="grid grid-cols-1 lg:grid-cols-3">
                        <!-- Map Placeholder -->
                        <div class="lg:col-span-2 h-64 sm:h-80 md:h-96 bg-gradient-to-br from-blue-50 to-cyan-50 flex items-center justify-center p-6">
                            <div class="text-center max-w-md">
                                <div class="relative w-16 h-16 sm:w-20 sm:h-20 mx-auto mb-4 sm:mb-6">
                                    <div class="absolute inset-0 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full blur opacity-30"></div>
                                    <div class="relative w-full h-full bg-gradient-to-r from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white text-2xl sm:text-3xl shadow-lg">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </div>
                                </div>
                                <h3 class="text-xl sm:text-2xl font-bold text-gray-900 mb-2">BF SUMA Headquarters</h3>
                                <p class="text-gray-600 mb-4 sm:mb-6 text-sm sm:text-base">123 Medical Street, Dar es Salaam, Tanzania</p>
                                <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                                    <a href="#" class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-full hover:from-blue-600 hover:to-blue-700 transition-all duration-300 transform hover:-translate-y-1">
                                        <i class="fas fa-directions"></i>
                                        <span class="text-sm sm:text-base">Get Directions</span>
                                    </a>
                                    <a href="tel:+255123456789" class="inline-flex items-center gap-2 px-4 py-2.5 border border-gray-200 text-gray-700 rounded-full hover:bg-gray-50 transition-all duration-300">
                                        <i class="fas fa-phone"></i>
                                        <span class="text-sm sm:text-base">Call for Help</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Location Details -->
                        <div class="p-5 sm:p-6 md:p-8 bg-gradient-to-b from-blue-50 to-white">
                            <h3 class="text-xl font-bold text-gray-900 mb-4 sm:mb-6">Location Details</h3>
                            <div class="space-y-4 sm:space-y-6">
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mt-1 flex-shrink-0">
                                        <i class="fas fa-car text-blue-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900 text-sm sm:text-base">Parking Available</p>
                                        <p class="text-gray-600 text-xs sm:text-sm">Free parking for customers</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center mt-1 flex-shrink-0">
                                        <i class="fas fa-wheelchair text-green-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900 text-sm sm:text-base">Wheelchair Access</p>
                                        <p class="text-gray-600 text-xs sm:text-sm">Full accessibility with ramps</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center mt-1 flex-shrink-0">
                                        <i class="fas fa-bus text-purple-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900 text-sm sm:text-base">Public Transport</p>
                                        <p class="text-gray-600 text-xs sm:text-sm">Multiple bus routes nearby</p>
                                    </div>
                                </div>
                                
                                <div class="pt-4 sm:pt-6 border-t border-gray-200">
                                    <p class="text-sm text-gray-500 mb-2">Need help finding us?</p>
                                    <a href="tel:+255123456789" 
                                       class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 font-medium text-sm sm:text-base">
                                        <i class="fas fa-phone"></i>
                                        <span>Call for Directions: +255 123 456 789</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Emergency Contact Banner -->
        <section class="pb-12 md:pb-16 lg:pb-20">
            <div class="container mx-auto px-4 sm:px-6">
                <div class="bg-gradient-to-r from-red-500 via-red-600 to-red-700 rounded-xl sm:rounded-2xl shadow-xl p-6 sm:p-8 text-white text-center relative overflow-hidden animate-slide-in-up">
                    <!-- Background pattern -->
                    <div class="absolute inset-0 opacity-10">
                        <div class="absolute inset-0" style="background-image: url('https://www.transparenttextures.com/patterns/diagonal-stripes.png'); background-size: cover;"></div>
                    </div>
                    
                    <div class="relative z-10 max-w-3xl mx-auto">
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 sm:gap-6 mb-6">
                            <div class="w-16 h-16 rounded-full bg-white/20 flex items-center justify-center">
                                <i class="fas fa-ambulance text-xl sm:text-2xl"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl sm:text-3xl font-bold">Emergency Support Available 24/7</h2>
                            </div>
                        </div>
                        
                        <p class="text-lg sm:text-xl mb-6 sm:mb-8 text-red-100 leading-relaxed">For urgent medical needs and emergency deliveries</p>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-6">
                            <a href="tel:+255987654321" 
                               class="group bg-white text-red-600 px-6 py-3 sm:px-8 sm:py-4 rounded-xl font-semibold hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex items-center justify-center gap-2 sm:gap-3 text-sm sm:text-base">
                                <i class="fas fa-phone"></i>
                                <span>Emergency Line: +255 987 654 321</span>
                                <i class="fas fa-arrow-right ml-1 group-hover:translate-x-1 transition-transform duration-300"></i>
                            </a>
                            <a href="#" 
                               class="group bg-transparent border-2 border-white text-white px-6 py-3 sm:px-8 sm:py-4 rounded-xl font-semibold hover:bg-white hover:text-red-600 transition-all duration-300 transform hover:-translate-y-1 flex items-center justify-center gap-2 sm:gap-3 text-sm sm:text-base">
                                <i class="fas fa-headset"></i>
                                <span>Emergency Chat Support</span>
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
    
    /* Form styling */
    input, select, textarea {
        font-size: 16px; /* Prevents zoom on iOS */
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

<!-- JavaScript for scroll-triggered animations and form handling -->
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
                    // Get animation delay from style attribute
                    const style = element.getAttribute('style');
                    let delay = 0;
                    if (style && style.includes('animation-delay')) {
                        const match = style.match(/animation-delay:\s*(\d+)ms/);
                        delay = match ? parseInt(match[1]) : 0;
                    }
                    
                    // Apply animation
                    setTimeout(() => {
                        element.style.animationPlayState = 'running';
                        
                        // Remove animation class after completion
                        setTimeout(() => {
                            element.style.opacity = '1';
                            element.style.transform = 'none';
                        }, 800);
                    }, delay);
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
        
        // Form submission handling
        const contactForm = document.querySelector('form');
        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                const submitButton = this.querySelector('button[type="submit"]');
                if (submitButton) {
                    // Add loading state
                    const originalHTML = submitButton.innerHTML;
                    submitButton.innerHTML = `
                        <i class="fas fa-spinner fa-spin animate-spin mr-2"></i>
                        <span>Sending Message...</span>
                    `;
                    submitButton.disabled = true;
                    
                    // Restore button after 5 seconds if still on page
                    setTimeout(() => {
                        submitButton.innerHTML = originalHTML;
                        submitButton.disabled = false;
                    }, 5000);
                }
            });
        }
        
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
        
        // Add loading="lazy" to images for better performance
        document.querySelectorAll('img').forEach(img => {
            if (!img.hasAttribute('loading')) {
                img.setAttribute('loading', 'lazy');
            }
        });
    });
</script>
@endsection