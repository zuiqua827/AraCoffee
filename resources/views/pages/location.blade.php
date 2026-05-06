@extends('layouts.frontend')

@section('title', 'Location - AraCoffee')

@section('content')
<!-- Page Header -->
<section class="relative pt-32 pb-20 bg-brown-dark overflow-hidden">
    <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="font-serif text-5xl md:text-6xl font-bold text-white mb-4" data-aos="fade-up">Kunjungi Kami</h1>
        <p class="text-cream text-lg max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">Kami menantikan kedatangan Anda untuk menikmati secangkir kopi bersama.</p>
    </div>
</section>

<!-- Location Information -->
<section class="py-24 bg-cream/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            <!-- Info Cards -->
            <div class="lg:col-span-4 space-y-8">
                <!-- Address -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-brown/10 flex items-start gap-5 group hover:shadow-md transition-shadow" data-aos="fade-up">
                    <div class="w-14 h-14 bg-cream rounded-full flex items-center justify-center shrink-0 text-brown group-hover:bg-brown group-hover:text-white transition-colors duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-serif text-xl font-bold text-brown-dark mb-2">Alamat</h3>
                        <p class="text-text-dark/70 leading-relaxed">Jl. Kopi Harapan No. 99<br>Kebayoran Baru<br>Jakarta Selatan, 12345</p>
                    </div>
                </div>

                <!-- Hours -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-brown/10 flex items-start gap-5 group hover:shadow-md transition-shadow" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-14 h-14 bg-cream rounded-full flex items-center justify-center shrink-0 text-brown group-hover:bg-brown group-hover:text-white transition-colors duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="w-full">
                        <h3 class="font-serif text-xl font-bold text-brown-dark mb-4">Jam Operasional</h3>
                        <ul class="space-y-2">
                            <li class="flex justify-between text-text-dark/70">
                                <span>Senin - Jumat</span>
                                <span class="font-medium text-brown-dark">08:00 - 22:00</span>
                            </li>
                            <li class="flex justify-between text-text-dark/70">
                                <span>Sabtu - Minggu</span>
                                <span class="font-medium text-brown-dark">09:00 - 23:00</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Contact -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-brown/10 flex items-start gap-5 group hover:shadow-md transition-shadow" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-14 h-14 bg-cream rounded-full flex items-center justify-center shrink-0 text-brown group-hover:bg-brown group-hover:text-white transition-colors duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-serif text-xl font-bold text-brown-dark mb-2">Kontak</h3>
                        <p class="text-text-dark/70 mb-1"><a href="https://wa.me/628123456789" class="hover:text-brown transition-colors">+62 812-3456-7890</a></p>
                        <p class="text-text-dark/70"><a href="mailto:hello@aracoffee.com" class="hover:text-brown transition-colors">hello@aracoffee.com</a></p>
                    </div>
                </div>
            </div>

            <!-- Map -->
            <div class="lg:col-span-8 rounded-2xl overflow-hidden shadow-lg border border-brown/10 bg-white h-[600px] lg:h-auto" data-aos="fade-left">
                <!-- Using a placeholder iframe for map -->
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126920.24050212002!2d106.74100778644026!3d-6.2297419!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x100c5e82dd4b820!2sJakarta%20Selatan%2C%20Kota%20Jakarta%20Selatan%2C%20Daerah%20Khusus%20Ibukota%20Jakarta!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" 
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade"
                    class="w-full h-full min-h-[400px]">
                </iframe>
            </div>

        </div>
    </div>
</section>
@endsection
