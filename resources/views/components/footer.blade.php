<footer class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-white">
    <!-- Top Wave Decoration -->
    <div class="relative h-4 overflow-hidden">
        <div class="absolute -top-10 left-0 right-0 h-12 bg-gradient-to-r from-blue-500/20 to-green-500/20 rounded-full blur-xl"></div>
        <svg class="absolute bottom-0 w-full h-4" viewBox="0 0 1200 40" preserveAspectRatio="none">
            <path d="M0,40 C300,0 600,40 900,0 C1200,40 1500,0 1800,40" fill="currentColor" class="text-gray-900"></path>
        </svg>
    </div>

    <div class="container mx-auto px-4 py-12 md:py-16">
        <!-- Main Footer Content -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">
            <!-- Company Info -->
            <div class="lg:col-span-2">
                <div class="flex items-center space-x-3 mb-6">
                    <div class="relative">
                        <div class="w-12 h-12 rounded-full overflow-hidden border-4 border-blue-400/30 shadow-lg">
                            <img src="{{ asset('logo.png') }}" alt="Pharmacy Logo" class="w-full h-full object-cover">
                        </div>
                        <div class="absolute -inset-2 rounded-full border-2 border-blue-500/20"></div>
                    </div>
                    <div>
                        <a href="{{ route('home') }}" class="text-2xl font-bold inline-block bg-gradient-to-r from-blue-400 to-green-400 bg-clip-text text-transparent">
                            <i class="fas fa-heartbeat mr-2"></i> MediCare Plus
                        </a>
                        <p class="text-sm text-gray-400 mt-1">Prescription & Wellness</p>
                    </div>
                </div>
                <p class="text-gray-300 mb-6 leading-relaxed">
                    Your trusted healthcare partner delivering quality medicines, medical supplies, and wellness products 
                    with care and professionalism since 2010.
                </p>
                
                <!-- Newsletter Subscription -->
                <div class="mb-8">
                    <h4 class="text-lg font-semibold mb-3 flex items-center">
                        <i class="fas fa-newspaper mr-2 text-blue-400"></i>
                        <span>Stay Updated</span>
                    </h4>
                    <form class="flex gap-2">
                        <input type="email" 
                               placeholder="Your email address" 
                               class="flex-1 px-4 py-3 bg-gray-800/50 border border-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-white placeholder-gray-500">
                        <button type="submit" 
                                class="px-5 py-3 bg-gradient-to-r from-blue-500 to-green-500 hover:from-blue-600 hover:to-green-600 rounded-lg font-medium transition-all duration-300 transform hover:-translate-y-0.5">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
                
                <!-- Social Media -->
                <div>
                    <h4 class="text-lg font-semibold mb-3 flex items-center">
                        <i class="fas fa-share-alt mr-2 text-blue-400"></i>
                        <span>Connect With Us</span>
                    </h4>
                    <div class="flex space-x-3">
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 hover:bg-blue-600 flex items-center justify-center text-white transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 hover:bg-sky-500 flex items-center justify-center text-white transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 hover:bg-pink-600 flex items-center justify-center text-white transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 hover:bg-blue-700 flex items-center justify-center text-white transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 hover:bg-red-500 flex items-center justify-center text-white transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div>
                <div class="flex items-center mb-6">
                    <div class="w-8 h-1 bg-gradient-to-r from-blue-400 to-green-400 rounded-full mr-3"></div>
                    <h3 class="text-xl font-bold">Quick Links</h3>
                </div>
                <ul class="space-y-4">
                    @php
                        $quickLinks = [
                            ['route' => 'home', 'icon' => 'fas fa-home', 'text' => 'Home'],
                            ['route' => 'customer.medicines.index', 'icon' => 'fas fa-pills', 'text' => 'Medicines'],
                            ['route' => 'about', 'icon' => 'fas fa-info-circle', 'text' => 'About Us'],
                            ['route' => 'contact', 'icon' => 'fas fa-headset', 'text' => 'Contact'],
                            ['route' => 'customer.cart.index', 'icon' => 'fas fa-shopping-cart', 'text' => 'My Cart'],
                        ];
                    @endphp
                    
                    @foreach($quickLinks as $link)
                    <li>
                        <a href="{{ route($link['route']) }}" 
                           class="group flex items-center space-x-3 text-gray-300 hover:text-white transition-all duration-300 hover:translate-x-1">
                            <div class="w-8 h-8 rounded-lg bg-gray-800/50 flex items-center justify-center group-hover:bg-blue-500/20 transition-colors duration-300">
                                <i class="{{ $link['icon'] }} text-blue-400"></i>
                            </div>
                            <span>{{ $link['text'] }}</span>
                            <i class="fas fa-chevron-right text-xs opacity-0 group-hover:opacity-100 transition-opacity duration-300 ml-auto"></i>
                        </a>
                    </li>
                    @endforeach
                    
                    @auth
                    <li>
                        <a href="{{ route('customer.orders.index') }}" 
                           class="group flex items-center space-x-3 text-gray-300 hover:text-white transition-all duration-300 hover:translate-x-1">
                            <div class="w-8 h-8 rounded-lg bg-gray-800/50 flex items-center justify-center group-hover:bg-green-500/20 transition-colors duration-300">
                                <i class="fas fa-clipboard-list text-green-400"></i>
                            </div>
                            <span>My Orders</span>
                            <i class="fas fa-chevron-right text-xs opacity-0 group-hover:opacity-100 transition-opacity duration-300 ml-auto"></i>
                        </a>
                    </li>
                    @endauth
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div>
                <div class="flex items-center mb-6">
                    <div class="w-8 h-1 bg-gradient-to-r from-blue-400 to-green-400 rounded-full mr-3"></div>
                    <h3 class="text-xl font-bold">Contact Info</h3>
                </div>
                <ul class="space-y-5">
                    @php
                        $contactInfo = [
                            ['icon' => 'fas fa-map-marker-alt', 'color' => 'text-red-400', 'title' => 'Address', 'value' => '123 Medical Street, Dar es Salaam, Tanzania'],
                            ['icon' => 'fas fa-phone-alt', 'color' => 'text-green-400', 'title' => 'Phone', 'value' => '+255 123 456 789'],
                            ['icon' => 'fas fa-envelope', 'color' => 'text-blue-400', 'title' => 'Email', 'value' => 'info@medicareplus.co.tz'],
                            ['icon' => 'fas fa-clock', 'color' => 'text-yellow-400', 'title' => 'Working Hours', 'value' => 'Mon-Sun: 8:00 AM - 10:00 PM'],
                            ['icon' => 'fas fa-ambulance', 'color' => 'text-red-400', 'title' => 'Emergency', 'value' => '+255 789 456 123'],
                        ];
                    @endphp
                    
                    @foreach($contactInfo as $info)
                    <li>
                        <div class="flex items-start space-x-3">
                            <div class="w-10 h-10 rounded-full bg-gray-800/50 flex items-center justify-center mt-1">
                                <i class="{{ $info['icon'] }} {{ $info['color'] }}"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-200">{{ $info['title'] }}</p>
                                <p class="text-gray-400 text-sm mt-1">{{ $info['value'] }}</p>
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>
                
                <!-- Payment Methods -->
                <div class="mt-8 pt-6 border-t border-gray-700/50">
                    <h4 class="text-sm font-semibold text-gray-300 mb-3">We Accept</h4>
                    <div class="flex flex-wrap gap-3">
                        <div class="w-12 h-8 bg-gray-800 rounded-md flex items-center justify-center">
                            <i class="fab fa-cc-visa text-blue-500"></i>
                        </div>
                        <div class="w-12 h-8 bg-gray-800 rounded-md flex items-center justify-center">
                            <i class="fab fa-cc-mastercard text-red-500"></i>
                        </div>
                        <div class="w-12 h-8 bg-gray-800 rounded-md flex items-center justify-center">
                            <i class="fab fa-cc-paypal text-blue-400"></i>
                        </div>
                        <div class="w-12 h-8 bg-gray-800 rounded-md flex items-center justify-center">
                            <i class="fas fa-mobile-alt text-green-500"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Divider -->
        <div class="my-12">
            <div class="h-px bg-gradient-to-r from-transparent via-gray-700 to-transparent"></div>
        </div>
        
        <!-- Bottom Footer -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-center">
            <!-- Copyright -->
            <div class="text-center md:text-left">
                <p class="text-gray-400 text-sm">
                    <i class="far fa-copyright mr-1"></i>
                    {{ date('Y') }} MediCare Plus. All rights reserved.
                </p>
            </div>
            
            <!-- Footer Navigation -->
            <div class="flex flex-wrap justify-center gap-6 text-sm">
                <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300 group flex items-center">
                    <span>Privacy Policy</span>
                    <div class="w-0 group-hover:w-4 h-0.5 bg-blue-500 ml-2 transition-all duration-300"></div>
                </a>
                <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300 group flex items-center">
                    <span>Terms of Service</span>
                    <div class="w-0 group-hover:w-4 h-0.5 bg-blue-500 ml-2 transition-all duration-300"></div>
                </a>
                <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300 group flex items-center">
                    <span>Cookie Policy</span>
                    <div class="w-0 group-hover:w-4 h-0.5 bg-blue-500 ml-2 transition-all duration-300"></div>
                </a>
                <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300 group flex items-center">
                    <span>Returns Policy</span>
                    <div class="w-0 group-hover:w-4 h-0.5 bg-blue-500 ml-2 transition-all duration-300"></div>
                </a>
            </div>
            
            <!-- Trust Badges -->
            <div class="flex justify-center md:justify-end space-x-4">
                <div class="flex items-center space-x-2 text-xs text-gray-400">
                    <i class="fas fa-shield-alt text-green-500"></i>
                    <span>SSL Secured</span>
                </div>
                <div class="flex items-center space-x-2 text-xs text-gray-400">
                    <i class="fas fa-certificate text-yellow-500"></i>
                    <span>Licensed Pharmacy</span>
                </div>
            </div>
        </div>
        
        <!-- Back to Top Button -->
        <div class="text-center mt-8">
            <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" 
                    class="inline-flex items-center space-x-2 px-4 py-2 bg-gray-800 hover:bg-gray-700 rounded-full text-sm text-gray-300 hover:text-white transition-all duration-300">
                <i class="fas fa-arrow-up"></i>
                <span>Back to Top</span>
            </button>
        </div>
    </div>
</footer>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">