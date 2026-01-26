<x-app-layout>
    {{-- Metadatos de SEO para la página --}}
    @section('seo')
        <title>{{ $page->seo_title ?? $page->title }}</title>
        <meta name="description" content="{{ $page->seo_description ?? '' }}">
    @endsection

    <div class="bg-gray-900 text-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">

            {{-- Encabezado de la Página --}}
            <header class="mb-8 md:mb-12">
                <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight text-center">{{ $page->title }}</h1>
            </header>

            {{-- Contenido Dinámico por Bloques --}}
            <div class="space-y-12 md:space-y-6">
                @foreach ($page->contentBlocks as $block)
                    @switch($block->type)
                        @case('heading')
                            <h{{ $block->content['level'] ?? '2' }} class="text-3xl font-bold text-center">
                                {{ $block->content['text'] ?? '' }}
                            </h{{ $block->content['level'] ?? '2' }}>
                            @break

                        @case('text')
                            <div class="prose prose-invert max-w-none text-lg text-gray-300">
                                {!! $block->content['text'] ?? '' !!}
                            </div>
                            @break
                        
                        @case('image')
                            @php
                                // Determinar la fuente de la imagen: path local o URL externa.
                                $imageUrl = '';
                                if (!empty($block->content['path'])) {
                                    $imageUrl = asset('storage/' . $block->content['path']);
                                } elseif (!empty($block->content['url'])) {
                                    $imageUrl = $block->content['url'];
                                }
                            @endphp

                            @if ($imageUrl)
                                <figure class="my-8 text-center">
                                    <img src="{{ $imageUrl }}" alt="{{ $block->content['caption'] ?? '' }}" class="max-w-full h-auto mx-auto rounded-lg shadow-lg">
                                    @if(!empty($block->content['caption']))
                                        <figcaption class="mt-2 text-sm text-gray-400">{{ $block->content['caption'] }}</figcaption>
                                    @endif
                                </figure>
                            @endif
                            @break

                        @case('video')
                            @include('components.web.content-block-video', ['block' => $block])
                            @break

                        @case('map')
                            <div class="my-8">
                                <div id="map-{{ $loop->index }}" style="height: 400px;" class="w-full rounded-lg shadow-lg z-10"></div>
                            </div>
                            @push('scripts')
                            <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    var map = L.map('map-{{ $loop->index }}').setView([{{ $block->content['lat'] }}, {{ $block->content['lng'] }}], 15);
                                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                                    }).addTo(map);
                                    L.marker([{{ $block->content['lat'] }}, {{ $block->content['lng'] }}]).addTo(map);
                                });
                            </script>
                            @endpush
                            @break

                        {{-- NUEVOS BLOQUES AÑADIDOS --}}
                        @case('testimonial')
                            <figure class="my-8 max-w-3xl mx-auto text-center">
                                <blockquote class="text-xl italic text-gray-300">
                                    <p>"{{ $block->content['text'] ?? '' }}"</p>
                                </blockquote>
                                <figcaption class="mt-4">
                                    <div class="font-bold text-white">{{ $block->content['author'] ?? '' }}</div>
                                    @if(!empty($block->content['role']))
                                        <div class="text-sm text-gray-400">{{ $block->content['role'] }}</div>
                                    @endif
                                </figcaption>
                            </figure>
                            @break

                        @case('cta')
                            <div class="my-8 text-center">
                                <a href="{{ $block->content['url'] ?? '#' }}" 
                                   class="inline-block bg-teal-500 hover:bg-teal-600 text-white font-bold py-3 px-8 rounded-lg transition-transform transform hover:scale-105"
                                   @if(!empty($block->content['target'])) target="_blank" rel="noopener noreferrer" @endif>
                                    {{ $block->content['text'] ?? 'Saber Más' }}
                                A</a>
                            </div>
                            @break

                        @case('gallery')
                            {{-- Para este bloque, necesitamos cargar la galería y sus imágenes --}}
                            @php
                                $gallery = \App\Models\Gallery::with('images')->find($block->content['gallery_id'] ?? null);
                            @endphp
                            @if($gallery && $gallery->images->isNotEmpty())
                                <div class="my-8 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                                    @foreach($gallery->images as $image)
                                        <div class="w-full h-48 bg-gray-800 rounded-lg overflow-hidden">
                                            <img src="{{ asset('storage/' . $image->path) }}" alt="{{ $image->alt_text ?? $gallery->name }}" class="w-full h-full object-cover">
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            @break

                        {{-- 
                            =============================================
                            NUEVOS BLOQUES
                            ============================================= 
                        --}}

                        @case('carousel')
                            @php
                                $carouselGallery = \App\Models\Gallery::with('images')->find($block->content['gallery_id'] ?? null);
                                $autoplay = !empty($block->content['autoplay']) ? 'true' : 'false';
                            @endphp
                            @if($carouselGallery && $carouselGallery->images->isNotEmpty())
                                <div class="my-10" x-data="{ 
                                        activeSlide: 0, 
                                        slides: {{ $carouselGallery->images->count() }}, 
                                        autoplay: {{ $autoplay }},
                                        next() { this.activeSlide = (this.activeSlide === this.slides - 1) ? 0 : this.activeSlide + 1 },
                                        prev() { this.activeSlide = (this.activeSlide === 0) ? this.slides - 1 : this.activeSlide - 1 }
                                    }" 
                                    x-init="if(autoplay) setInterval(() => next(), 5000)"
                                >
                                    <div class="relative w-full overflow-hidden rounded-xl shadow-2xl aspect-video md:aspect-[21/9]">
                                        {{-- Slides --}}
                                        @foreach($carouselGallery->images as $index => $image)
                                            <div x-show="activeSlide === {{ $index }}"
                                                 x-transition:enter="transition ease-out duration-700"
                                                 x-transition:enter-start="opacity-0 transform scale-105"
                                                 x-transition:enter-end="opacity-100 transform scale-100"
                                                 x-transition:leave="transition ease-in duration-300"
                                                 x-transition:leave-start="opacity-100 transform scale-100"
                                                 x-transition:leave-end="opacity-0 transform scale-105"
                                                 class="absolute inset-0 w-full h-full"
                                                 style="display: none;">
                                                <img src="{{ asset('storage/' . $image->path) }}" class="w-full h-full object-cover">
                                                @if($image->alt_text)
                                                    <div class="absolute bottom-0 left-0 w-full bg-gradient-to-t from-black/80 to-transparent p-6 pt-12">
                                                        <p class="text-white text-lg font-medium">{{ $image->alt_text }}</p>
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach

                                        {{-- Controls --}}
                                        <button @click="prev()" class="absolute left-4 top-1/2 -translate-y-1/2 bg-black/50 hover:bg-black/70 text-white p-2 rounded-full backdrop-blur-sm transition-colors">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                                        </button>
                                        <button @click="next()" class="absolute right-4 top-1/2 -translate-y-1/2 bg-black/50 hover:bg-black/70 text-white p-2 rounded-full backdrop-blur-sm transition-colors">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                        </button>
                                        
                                        {{-- Dots --}}
                                        <div class="absolute bottom-4 left-0 right-0 flex justify-center space-x-2">
                                            @foreach($carouselGallery->images as $index => $image)
                                                <button @click="activeSlide = {{ $index }}" 
                                                        :class="activeSlide === {{ $index }} ? 'bg-white w-6' : 'bg-white/50 w-2 hover:bg-white'"
                                                        class="h-2 rounded-full transition-all duration-300"></button>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @break

                        @case('image_text')
                            @php
                                // UNIFICAMOS LA LÓGICA: 'image_url' debería tener la URL final (sea local o externa)
                                // Pero por compatibilidad con intentos anteriores, revisamos varias claves.
                                $imgSrc = $block->content['image_url'] ?? $block->content['url'] ?? $block->content['image_path'] ?? null;
                                
                                // Si es una ruta relativa local vieja (sin storage/), arrégla (opcional, pero seguro)
                                if ($imgSrc && !filter_var($imgSrc, FILTER_VALIDATE_URL) && !str_starts_with($imgSrc, '/storage')) {
                                     // Asumimos que si no es URL completa y no empieza con /storage, podría necesitar asset()
                                     // Pero como el controlador usa Storage::url(), ya viene con /storage.
                                     // Dejémoslo simple: confiamos en lo que venga del controlador.
                                }

                                $imgWidthDef = $block->content['image_width'] ?? '1/2';
                                $imgWidthClass = match($imgWidthDef) {
                                    '1/3' => 'md:w-1/3',
                                    '2/3' => 'md:w-2/3',
                                    default => 'md:w-1/2',
                                };
                                
                                // Determinar alineación vertical
                                $vAlignDef = $block->content['vertical_align'] ?? 'center'; // Asegúrate de que este campo exista en el backend si lo usas
                                $vAlignClass = match($vAlignDef) {
                                    'top' => 'items-start',
                                    'bottom' => 'items-end',
                                    default => 'items-center',
                                };

                                $isImgRight = ($block->content['position'] ?? 'left') === 'right';
                            @endphp
                            
                            <div class="my-12 flex flex-col md:flex-row gap-8 {{ $vAlignClass }} @if($isImgRight) md:flex-row-reverse @endif">
                                {{-- Imagen --}}
                                <div class="w-full {{ $imgWidthClass }}">
                                    @if($imgSrc)
                                        <img src="{{ $imgSrc }}" class="w-full rounded-lg shadow-lg object-cover">
                                    @endif
                                    
                                    @if(!empty($block->content['image_caption']))
                                        <p class="mt-2 text-sm text-center text-gray-400 italic">{{ $block->content['image_caption'] }}</p>
                                    @endif
                                </div>
                                {{-- Texto --}}
                                <div class="w-full flex-1 prose prose-lg prose-invert max-w-none">
                                    {!! $block->content['text'] ?? '' !!}
                                </div>
                            </div>
                            @break

                        @case('separator')
                            @php
                                $style = $block->content['style'] ?? 'solid';
                                $isTransparent = $style === 'transparent';
                                $styleCss = $isTransparent ? 'none' : $style;
                                $height = $block->content['height'] ?? '50';
                                $color = $block->content['color'] ?? '#374151';
                            @endphp
                            <div style="height: {{ $height }}px; display: flex; align-items: center; justify-content: center;">
                                @if(!$isTransparent)
                                    <hr style="width: 100%; border: 0; border-top: 1px {{ $styleCss }} {{ $color }};">
                                @endif
                            </div>
                            @break

                        @case('contact_form')
                            <div class="my-16 max-w-2xl mx-auto bg-gray-800 p-8 rounded-2xl shadow-xl">
                                <h3 class="text-2xl font-bold mb-6 text-center text-white">{{ $block->content['title'] ?? 'Contáctanos' }}</h3>
                                <form action="#" class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-400 mb-1">Nombre</label>
                                        <input type="text" class="w-full bg-gray-700 border-gray-600 rounded-lg text-white focus:ring-teal-500 focus:border-teal-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-400 mb-1">Correo Electrónico</label>
                                        <input type="email" class="w-full bg-gray-700 border-gray-600 rounded-lg text-white focus:ring-teal-500 focus:border-teal-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-400 mb-1">Mensaje</label>
                                        <textarea rows="4" class="w-full bg-gray-700 border-gray-600 rounded-lg text-white focus:ring-teal-500 focus:border-teal-500"></textarea>
                                    </div>
                                    <button type="button" class="w-full bg-teal-500 hover:bg-teal-600 text-white font-bold py-3 px-4 rounded-lg transition-colors">
                                        Enviar Mensaje
                                    </button>
                                </form>
                            </div>
                            @break

                        @case('newsletter')
                            <div class="my-16 bg-gradient-to-r from-teal-900 to-gray-900 p-8 md:p-12 rounded-2xl shadow-xl text-center border border-teal-800">
                                <h3 class="text-2xl md:text-3xl font-bold text-white mb-2">{{ $block->content['title'] ?? 'Suscríbete' }}</h3>
                                <p class="text-gray-300 mb-8 max-w-xl mx-auto">{{ $block->content['description'] ?? 'Recibe las últimas noticias y ofertas especiales directamente en tu correo.' }}</p>
                                
                                <form action="#" class="flex flex-col sm:flex-row gap-4 max-w-lg mx-auto">
                                    <input type="email" placeholder="tu@correo.com" class="flex-1 bg-gray-800 border-gray-600 rounded-lg text-white focus:ring-teal-500 focus:border-teal-500 px-4 py-3">
                                    <button type="button" class="bg-teal-500 hover:bg-teal-600 text-white font-bold py-3 px-6 rounded-lg transition-transform transform hover:scale-105">
                                        {{ $block->content['button_text'] ?? 'Suscribirme' }}
                                    </button>
                                </form>
                            </div>
                            @break

                    @endswitch
                @endforeach
            </div>

        </div>
    </div>
</x-app-layout>