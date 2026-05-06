@extends('layouts.frontend')

@section('title', 'Our Menu - AraCoffee')

@section('content')
<!-- Page Header -->
<section class="relative pt-32 pb-20 bg-brown-dark overflow-hidden">
    <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="font-serif text-5xl md:text-6xl font-bold text-white mb-4" data-aos="fade-up">Our Menu</h1>
        <p class="text-cream text-lg max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">Eksplorasi pilihan rasa terbaik yang disiapkan khusus untuk Anda.</p>
    </div>
</section>

<!-- Menu Catalog Section -->
<section class="py-16 bg-cream/20 min-h-screen" x-data="{ currentCategory: '{{ $category }}' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Category Filter -->
        <div class="flex flex-wrap justify-center gap-3 mb-12" data-aos="fade-up">
            <a href="{{ route('product', ['category' => 'all']) }}" 
               class="px-6 py-2.5 rounded-full text-sm font-semibold transition-all duration-300 {{ $category === 'all' || !$category ? 'bg-brown text-white shadow-md' : 'bg-white text-brown border border-brown/20 hover:border-brown hover:bg-cream' }}">
                All Menu
            </a>
            <a href="{{ route('product', ['category' => 'coffee']) }}" 
               class="px-6 py-2.5 rounded-full text-sm font-semibold transition-all duration-300 {{ $category === 'coffee' ? 'bg-brown text-white shadow-md' : 'bg-white text-brown border border-brown/20 hover:border-brown hover:bg-cream' }}">
                Coffee
            </a>
            <a href="{{ route('product', ['category' => 'non-coffee']) }}" 
               class="px-6 py-2.5 rounded-full text-sm font-semibold transition-all duration-300 {{ $category === 'non-coffee' ? 'bg-brown text-white shadow-md' : 'bg-white text-brown border border-brown/20 hover:border-brown hover:bg-cream' }}">
                Non-Coffee
            </a>
            <a href="{{ route('product', ['category' => 'snack']) }}" 
               class="px-6 py-2.5 rounded-full text-sm font-semibold transition-all duration-300 {{ $category === 'snack' ? 'bg-brown text-white shadow-md' : 'bg-white text-brown border border-brown/20 hover:border-brown hover:bg-cream' }}">
                Snacks
            </a>
        </div>

        <!-- Product Grid -->
        @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @foreach($products as $index => $product)
                    <div data-aos="fade-up" data-aos-delay="{{ ($index % 4) * 100 }}">
                        <x-product-card :product="$product" />
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-24 bg-white rounded-2xl shadow-sm border border-cream" data-aos="fade-in">
                <div class="w-24 h-24 bg-cream rounded-full flex items-center justify-center mx-auto mb-6 text-brown-light">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="font-serif text-2xl font-bold text-brown-dark mb-2">Menu Tidak Ditemukan</h3>
                <p class="text-text-dark/60 max-w-md mx-auto">Maaf, kami tidak dapat menemukan produk untuk kategori ini. Silakan coba kategori lain.</p>
                <a href="{{ route('product') }}" class="inline-block mt-6 px-6 py-2 bg-brown text-white rounded-full text-sm font-medium hover:bg-brown-dark transition-colors">
                    Lihat Semua Menu
                </a>
            </div>
        @endif

    </div>
</section>
@endsection
