@props(['gallery'])

<div class="group relative overflow-hidden rounded-2xl aspect-square cursor-pointer shadow-sm hover:shadow-xl transition-all duration-500"
     @click="$dispatch('open-lightbox', { image: '{{ $gallery->image }}', title: '{{ addslashes($gallery->title) }}', caption: '{{ addslashes($gallery->caption) }}' })">
    
    <img src="{{ $gallery->image }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
    
    <!-- Overlay -->
    <div class="absolute inset-0 bg-gradient-to-t from-brown-dark/90 via-brown-dark/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
        <span class="inline-block px-3 py-1 bg-brown/80 text-white text-xs font-medium uppercase tracking-wider rounded-full mb-3 w-max backdrop-blur-sm shadow-sm">{{ $gallery->category }}</span>
        <h3 class="font-serif text-xl font-medium text-white mb-1 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">{{ $gallery->title }}</h3>
        @if($gallery->caption)
            <p class="text-cream/90 text-sm transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300 delay-75 line-clamp-2">{{ $gallery->caption }}</p>
        @endif
    </div>
    
    <!-- View Icon -->
    <div class="absolute top-4 right-4 bg-white/20 backdrop-blur-md rounded-full p-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 shadow-sm text-white">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
    </div>
</div>
