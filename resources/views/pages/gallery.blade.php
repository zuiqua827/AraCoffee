@extends('layouts.frontend')

@section('title', 'Gallery - AraCoffee')

@section('content')
<!-- Page Header -->
<section class="relative pt-32 pb-20 bg-brown-dark overflow-hidden">
    <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="font-serif text-5xl md:text-6xl font-bold text-white mb-4" data-aos="fade-up">Gallery</h1>
        <p class="text-cream text-lg max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">Mengabadikan momen, suasana, dan setiap seduhan kopi di AraCoffee.</p>
    </div>
</section>

<!-- Gallery Section with Lightbox -->
<section class="py-16 bg-white min-h-screen" x-data="lightbox()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @foreach($galleries as $index => $gallery)
                <div data-aos="fade-up" data-aos-delay="{{ ($index % 3) * 100 }}">
                    <x-gallery-item :gallery="$gallery" />
                </div>
            @endforeach
        </div>

    </div>

    <!-- Alpine.js Lightbox Modal -->
    <div x-show="isOpen" 
         x-transition.opacity.duration.300ms
         @keydown.escape.window="close()"
         class="fixed inset-0 z-[100] flex items-center justify-center bg-brown-dark/95 backdrop-blur-sm p-4"
         x-cloak>
        
        <!-- Close Button -->
        <button @click="close()" class="absolute top-6 right-6 text-white/70 hover:text-white transition-colors focus:outline-none bg-white/10 rounded-full p-2">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>

        <div class="relative max-w-5xl w-full flex flex-col items-center" @click.away="close()">
            <img :src="imageSrc" :alt="imageTitle" class="max-h-[80vh] object-contain rounded-lg shadow-2xl" @click.stop>
            
            <div class="mt-6 text-center" @click.stop>
                <h3 class="font-serif text-2xl font-bold text-white mb-2" x-text="imageTitle"></h3>
                <p class="text-cream/80 text-lg max-w-2xl mx-auto" x-show="imageCaption" x-text="imageCaption"></p>
            </div>
        </div>
    </div>
</section>

<script>
    function lightbox() {
        return {
            isOpen: false,
            imageSrc: '',
            imageTitle: '',
            imageCaption: '',
            init() {
                this.$el.addEventListener('open-lightbox', (e) => {
                    this.imageSrc = e.detail.image;
                    this.imageTitle = e.detail.title;
                    this.imageCaption = e.detail.caption;
                    this.isOpen = true;
                    document.body.style.overflow = 'hidden';
                });
            },
            close() {
                this.isOpen = false;
                setTimeout(() => {
                    this.imageSrc = '';
                    this.imageTitle = '';
                    this.imageCaption = '';
                    document.body.style.overflow = '';
                }, 300);
            }
        }
    }
</script>
@endsection
