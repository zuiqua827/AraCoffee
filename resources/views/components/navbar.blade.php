<nav x-data="{ mobileMenuOpen: false, scrolled: false }" 
     @scroll.window="scrolled = (window.pageYOffset > 20) ? true : false"
     :class="{ 'glass shadow-sm py-3': scrolled, 'bg-transparent py-5': !scrolled }"
     class="fixed w-full top-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                <svg class="w-8 h-8 text-brown group-hover:text-brown-light transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                <span class="font-serif font-bold text-2xl text-brown-dark tracking-wide">AraCoffee</span>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-sm font-medium hover:text-brown-light transition-colors {{ request()->routeIs('home') ? 'text-brown font-semibold' : 'text-text-dark' }}">Home</a>
                <a href="{{ route('brand') }}" class="text-sm font-medium hover:text-brown-light transition-colors {{ request()->routeIs('brand') ? 'text-brown font-semibold' : 'text-text-dark' }}">Brand</a>
                <a href="{{ route('product') }}" class="text-sm font-medium hover:text-brown-light transition-colors {{ request()->routeIs('product') ? 'text-brown font-semibold' : 'text-text-dark' }}">Menu</a>
                <a href="{{ route('gallery') }}" class="text-sm font-medium hover:text-brown-light transition-colors {{ request()->routeIs('gallery') ? 'text-brown font-semibold' : 'text-text-dark' }}">Gallery</a>
                <a href="{{ route('location') }}" class="px-5 py-2 rounded-full bg-brown text-white text-sm font-medium hover:bg-brown-dark transition-colors shadow-md hover:shadow-lg {{ request()->routeIs('location') ? 'ring-2 ring-offset-2 ring-brown' : '' }}">Location</a>
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden flex items-center">
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-brown-dark hover:text-brown focus:outline-none">
                    <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="mobileMenuOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         x-cloak
         class="md:hidden absolute top-full left-0 w-full bg-white shadow-lg border-t border-cream">
        <div class="px-4 pt-2 pb-6 space-y-1 flex flex-col">
            <a href="{{ route('home') }}" class="block px-3 py-3 rounded-md text-base font-medium {{ request()->routeIs('home') ? 'bg-cream text-brown-dark' : 'text-text-dark hover:bg-gray-50' }}">Home</a>
            <a href="{{ route('brand') }}" class="block px-3 py-3 rounded-md text-base font-medium {{ request()->routeIs('brand') ? 'bg-cream text-brown-dark' : 'text-text-dark hover:bg-gray-50' }}">Brand</a>
            <a href="{{ route('product') }}" class="block px-3 py-3 rounded-md text-base font-medium {{ request()->routeIs('product') ? 'bg-cream text-brown-dark' : 'text-text-dark hover:bg-gray-50' }}">Menu</a>
            <a href="{{ route('gallery') }}" class="block px-3 py-3 rounded-md text-base font-medium {{ request()->routeIs('gallery') ? 'bg-cream text-brown-dark' : 'text-text-dark hover:bg-gray-50' }}">Gallery</a>
            <a href="{{ route('location') }}" class="block px-3 py-3 mt-4 text-center rounded-md text-base font-medium bg-brown text-white hover:bg-brown-dark">Location</a>
        </div>
    </div>
</nav>
