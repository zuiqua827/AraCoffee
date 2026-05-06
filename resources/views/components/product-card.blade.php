@props(['product'])

<div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-cream/50 flex flex-col h-full transform hover:-translate-y-1">
    <!-- Image Box -->
    <div class="relative h-64 overflow-hidden bg-cream/20">
        @if($product->image)
            <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out" loading="lazy">
        @else
            <div class="w-full h-full flex items-center justify-center text-brown-light">
                <svg class="w-12 h-12 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
        @endif
        
        <!-- Category Badge -->
        <div class="absolute top-4 left-4">
            <span class="px-3 py-1 text-xs font-medium uppercase tracking-wider rounded-full bg-white/90 text-brown-dark shadow-sm backdrop-blur-sm">
                {{ $product->category }}
            </span>
        </div>
        
        @if($product->is_featured)
        <!-- Featured Badge -->
        <div class="absolute top-4 right-4">
            <span class="px-3 py-1 text-xs font-medium uppercase tracking-wider rounded-full bg-brown text-white shadow-sm">
                Top Pick
            </span>
        </div>
        @endif
    </div>

    <!-- Content -->
    <div class="p-6 flex flex-col flex-grow">
        <h3 class="font-serif text-xl font-semibold text-text-dark mb-2 group-hover:text-brown transition-colors line-clamp-1">{{ $product->name }}</h3>
        <p class="text-zinc-500 text-sm mb-4 line-clamp-2 flex-grow">{{ $product->description }}</p>
        
        <div class="mt-auto pt-4 border-t border-cream">
            <span class="font-semibold text-lg text-brown-dark">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
        </div>
    </div>
</div>
