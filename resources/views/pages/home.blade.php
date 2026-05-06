@extends('layouts.frontend')

@section('title', 'Welcome to AraCoffee')

@section('content')
<!-- Hero Section -->
<section class="relative h-screen flex items-center justify-center overflow-hidden">
    <!-- Background Image -->
    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('hero.jpg') }}');"></div>
    
    <!-- Overlay -->
    <div class="absolute inset-0 bg-brown-dark/40 backdrop-blur-[2px]"></div>

    <!-- Content -->
    <div class="relative z-10 text-center px-4 max-w-4xl mx-auto" data-aos="fade-up">
        <span class="block text-cream/90 font-medium uppercase tracking-[0.2em] mb-4 text-sm md:text-base">Premium Coffee Experience</span>
        <h1 class="font-serif text-5xl md:text-7xl font-bold text-white mb-6 leading-tight text-shadow-lg">
            Brewed with <br/><span class="text-brown-light italic font-normal">Passion & Soul</span>
        </h1>
        <p class="text-lg md:text-xl text-cream/90 mb-10 max-w-2xl mx-auto leading-relaxed font-light">
            Temukan kenikmatan sejati dalam setiap tegukan. Kami menyajikan kopi terbaik dari biji pilihan untuk menemani hari Anda.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="{{ route('product') }}" class="px-8 py-4 bg-brown text-white font-medium rounded-full hover:bg-brown-dark transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                Lihat Menu Kami
            </a>
            <a href="{{ route('location') }}" class="px-8 py-4 bg-white/10 backdrop-blur-md text-white font-medium rounded-full border border-white/30 hover:bg-white hover:text-brown-dark transition-all duration-300">
                Kunjungi Lokasi
            </a>
        </div>
    </div>

    <!-- Scroll Down Indicator -->
    <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce">
        <a href="#about" class="text-white/70 hover:text-white transition-colors">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
        </a>
    </div>
</section>

<!-- Short About Section -->
<section id="about" class="py-24 bg-cream/30 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row items-center gap-16">
            <div class="md:w-1/2" data-aos="fade-right">
                <div class="relative">
                    <img src="https://picsum.photos/seed/about1/600/800" alt="AraCoffee Interior" class="rounded-2xl shadow-xl w-full object-cover aspect-[3/4]">
                    <div class="absolute -bottom-8 -right-8 w-48 h-48 bg-brown-light rounded-2xl -z-10 hidden md:block"></div>
                </div>
            </div>
            <div class="md:w-1/2 space-y-6" data-aos="fade-left">
                <div class="inline-block px-4 py-1.5 bg-brown/10 text-brown rounded-full text-sm font-semibold tracking-wide uppercase">
                    Tentang Kami
                </div>
                <h2 class="font-serif text-4xl md:text-5xl font-bold text-brown-dark leading-tight">
                    Lebih dari sekadar <br/>secangkir kopi.
                </h2>
                <p class="text-text-dark/80 text-lg leading-relaxed">
                    AraCoffee lahir dari kecintaan kami terhadap kopi dan ruang yang nyaman. Kami percaya bahwa setiap cangkir kopi memiliki ceritanya sendiri, dan kami ingin menjadi bagian dari cerita Anda.
                </p>
                <div class="grid grid-cols-2 gap-8 pt-6 border-t border-brown/20">
                    <div>
                        <h4 class="font-serif text-3xl font-bold text-brown-light mb-2">100%</h4>
                        <p class="text-sm font-medium text-text-dark/70 uppercase tracking-wider">Arabica & Robusta Pilihan</p>
                    </div>
                    <div>
                        <h4 class="font-serif text-3xl font-bold text-brown-light mb-2">Artisan</h4>
                        <p class="text-sm font-medium text-text-dark/70 uppercase tracking-wider">Metode Roasting Terbaik</p>
                    </div>
                </div>
                <div class="pt-6">
                    <a href="{{ route('brand') }}" class="inline-flex items-center gap-2 text-brown font-semibold hover:text-brown-dark group">
                        <span>Baca Cerita Kami</span>
                        <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16" data-aos="fade-up">
            <span class="text-brown-light font-medium uppercase tracking-widest text-sm block mb-3">Signature Menu</span>
            <h2 class="font-serif text-4xl md:text-5xl font-bold text-brown-dark mb-6">Pilihan Favorit</h2>
            <p class="text-text-dark/70 text-lg">Nikmati kreasi menu terbaik kami yang menjadi favorit para pelanggan AraCoffee.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($featuredProducts as $index => $product)
                <div data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    <x-product-card :product="$product" />
                </div>
            @endforeach
        </div>

        <div class="text-center mt-16" data-aos="fade-up">
            <a href="{{ route('product') }}" class="inline-flex items-center justify-center px-8 py-3 border-2 border-brown text-brown font-medium rounded-full hover:bg-brown hover:text-white transition-all duration-300">
                Lihat Semua Menu
            </a>
        </div>
    </div>
</section>
@endsection
