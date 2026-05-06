@extends('layouts.frontend')

@section('title', 'Our Story - AraCoffee')

@section('content')
<!-- Page Header -->
<section class="relative pt-32 pb-20 bg-brown-dark overflow-hidden">
    <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="font-serif text-5xl md:text-6xl font-bold text-white mb-4" data-aos="fade-up">The Ara Story</h1>
        <p class="text-cream text-lg max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">Menemukan kehangatan dalam setiap proses, dari biji hingga menjadi secangkir inspirasi.</p>
    </div>
</section>

<!-- Story Section -->
<section class="py-24 bg-white relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
            <div class="order-2 md:order-1" data-aos="fade-right">
                <span class="text-brown-light font-medium uppercase tracking-widest text-sm block mb-3">Awal Mula</span>
                <h2 class="font-serif text-4xl font-bold text-brown-dark mb-6">Berawal dari secangkir kopi di sudut kota.</h2>
                <div class="space-y-4 text-text-dark/80 text-lg leading-relaxed">
                    <p>AraCoffee didirikan pada tahun 2024 dengan sebuah visi sederhana: menciptakan ruang di mana orang-orang bisa sejenak melarikan diri dari hiruk-pikuk kehidupan kota, ditemani oleh kopi berkualitas tinggi.</p>
                    <p>Nama "Ara" diambil dari filosofi kehangatan dan kenyamanan. Kami percaya bahwa kedai kopi bukan sekadar tempat untuk transaksi jual-beli, melainkan sebuah ruang sosial, tempat ide-ide lahir, dan cerita-cerita dibagikan.</p>
                    <p>Setiap biji kopi yang kami seduh telah melalui proses kurasi yang ketat. Kami bekerja sama langsung dengan para petani kopi lokal untuk memastikan kualitas terbaik sekaligus mendukung kesejahteraan mereka.</p>
                </div>
            </div>
            <div class="order-1 md:order-2 relative" data-aos="fade-left">
                <img src="https://picsum.photos/seed/brand1/800/1000" alt="Barista brewing coffee" class="rounded-2xl shadow-xl w-full object-cover">
                <div class="absolute -bottom-6 -left-6 bg-cream p-6 rounded-2xl shadow-lg max-w-xs hidden sm:block">
                    <p class="font-serif text-2xl font-bold text-brown-dark italic mb-2">"Kopi yang baik adalah hasil dari proses yang jujur."</p>
                    <p class="text-sm font-medium text-brown uppercase tracking-wider">- Founder AraCoffee</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Vision & Mission -->
<section class="py-24 bg-cream/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="font-serif text-4xl font-bold text-brown-dark mb-4">Visi & Misi</h2>
            <div class="w-24 h-1 bg-brown-light mx-auto"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- Vision -->
            <div class="bg-white p-10 rounded-2xl shadow-sm hover:shadow-md transition-shadow border border-brown/10 text-center" data-aos="fade-up" data-aos-delay="100">
                <div class="w-20 h-20 bg-cream rounded-full flex items-center justify-center mx-auto mb-6 text-brown">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                </div>
                <h3 class="font-serif text-2xl font-bold text-brown-dark mb-4">Visi Kami</h3>
                <p class="text-text-dark/70 text-lg leading-relaxed">Menjadi destinasi kopi terkemuka yang menyajikan pengalaman otentik, memadukan kualitas produk premium dengan pelayanan yang hangat seperti di rumah sendiri.</p>
            </div>
            
            <!-- Mission -->
            <div class="bg-white p-10 rounded-2xl shadow-sm hover:shadow-md transition-shadow border border-brown/10 text-center" data-aos="fade-up" data-aos-delay="200">
                <div class="w-20 h-20 bg-cream rounded-full flex items-center justify-center mx-auto mb-6 text-brown">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <h3 class="font-serif text-2xl font-bold text-brown-dark mb-4">Misi Kami</h3>
                <ul class="text-text-dark/70 text-lg leading-relaxed space-y-3 text-left">
                    <li class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-brown-light shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>Menyajikan kopi berkualitas tinggi dengan standar konsisten.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-brown-light shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>Menciptakan ruang yang nyaman untuk berbagai aktivitas pelanggan.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-brown-light shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>Mendukung ekosistem pertanian kopi lokal yang berkelanjutan.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>
@endsection
