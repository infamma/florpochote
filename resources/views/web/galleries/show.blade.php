<x-app-layout>
    {{-- Inicializamos Alpine con los datos de las imágenes de esta galería --}}
    <div class="bg-gray-900 text-white min-h-screen"
         x-data="{
            modalOpen: false,
            images: [
                @foreach ($gallery->images as $image)
                    {
                        url: '{{ asset('storage/' . $image->path) }}',
                        alt: '{{ e($image->alt_text ?? $gallery->name) }}'
                    },
                @endforeach
            ],
            currentIndex: 0,
            activeImage: null,
            
            openModal(index) {
                this.currentIndex = index;
                this.activeImage = this.images[index];
                this.modalOpen = true;
                document.body.classList.add('overflow-hidden'); // Evitar scroll de fondo
            },
            closeModal() {
                this.modalOpen = false;
                document.body.classList.remove('overflow-hidden');
            },
            next() {
                this.currentIndex = (this.currentIndex + 1) % this.images.length;
                this.activeImage = this.images[this.currentIndex];
            },
            prev() {
                this.currentIndex = (this.currentIndex - 1 + this.images.length) % this.images.length;
                this.activeImage = this.images[this.currentIndex];
            }
         }"
         @keydown.escape.window="closeModal()"
         @keydown.arrow-right.window="if(modalOpen) next()"
         @keydown.arrow-left.window="if(modalOpen) prev()"
    >
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">

            {{-- Encabezado de la Galería --}}
            <header class="mb-12">
                <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight text-center">{{ $gallery->name }}</h1>
                @if($gallery->description)
                    <p class="mt-4 text-lg text-gray-400 max-w-3xl mx-auto text-center">
                        {{ $gallery->description }}
                    </p>
                @endif
                <div class="text-center mt-4">
                    <a href="{{ route('galleries.index') }}" class="text-sm text-teal-400 hover:text-teal-300 transition-colors duration-300">&larr; Volver a todas las galerías</a>
                </div>
            </header>

            {{-- Grid de Imágenes --}}
            @if ($gallery->images->count())
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach ($gallery->images as $index => $image)
                        {{-- Enlace que dispara el modal --}}
                        <a href="#" 
                           @click.prevent="openModal({{ $index }})"
                           class="group relative aspect-square bg-gray-800 rounded-lg overflow-hidden block cursor-pointer">
                            
                            <img src="{{ asset('storage/' . $image->path) }}"
                                 alt="{{ $image->alt_text ?? $gallery->name }}"
                                 class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                            
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                <svg class="w-10 h-10 text-white transform scale-90 group-hover:scale-100 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="text-center py-16">
                    <p class="text-xl text-gray-500">Esta galería aún no tiene imágenes.</p>
                </div>
            @endif

        </div>

        {{-- VISOR MODAL (LIGHTBOX) --}}
        <div x-show="modalOpen" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[100] flex items-center justify-center bg-black/95 backdrop-blur-sm p-4"
             style="display: none;">
            
            {{-- Botón Cerrar --}}
            <button @click="closeModal()" class="absolute top-4 right-4 text-gray-400 hover:text-white focus:outline-none z-50">
                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            {{-- Botón Anterior --}}
            <button @click.stop="prev()" class="absolute left-4 top-1/2 -translate-y-1/2 text-white hover:text-teal-400 focus:outline-none transition-colors hidden md:block z-50 p-2 bg-black/20 hover:bg-black/50 rounded-full">
                <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </button>

            {{-- Contenedor de Imagen --}}
            <div class="relative max-w-5xl max-h-screen w-full flex items-center justify-center" @click.outside="closeModal()">
                <template x-if="activeImage">
                    <div class="flex flex-col items-center">
                        <img :src="activeImage.url" 
                             :alt="activeImage.alt" 
                             class="max-w-full max-h-[85vh] object-contain shadow-2xl rounded-sm select-none">
                        
                        {{-- Texto Alt / Descripción --}} 
                        <p x-show="activeImage.alt" x-text="activeImage.alt" class="mt-4 text-center text-gray-300 text-sm md:text-base font-light"></p>
                    </div>
                </template>
            </div>

            {{-- Botón Siguiente --}}
            <button @click.stop="next()" class="absolute right-4 top-1/2 -translate-y-1/2 text-white hover:text-teal-400 focus:outline-none transition-colors hidden md:block z-50 p-2 bg-black/20 hover:bg-black/50 rounded-full">
                <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>

             {{-- Navegación Móvil (Inferior) --}}
             <div class="absolute bottom-6 left-0 right-0 flex justify-center gap-8 md:hidden z-50">
                <button @click.stop="prev()" class="p-3 bg-gray-800/80 rounded-full text-white active:bg-teal-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <div class="px-3 py-1 bg-gray-800/50 rounded-full text-xs text-gray-400 flex items-center">
                    <span x-text="currentIndex + 1"></span> / <span x-text="images.length"></span>
                </div>
                <button @click.stop="next()" class="p-3 bg-gray-800/80 rounded-full text-white active:bg-teal-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
             </div>
        </div>

    </div>
</x-app-layout>