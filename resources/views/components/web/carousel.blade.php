@props(['title', 'posts'])

@push('styles')
<style>
    @keyframes marquee {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    .animate-marquee {
        display: flex;
        width: max-content;
        /* Duración ajustada a 60s para una lectura cómoda. Ajustable según preferencia. */
        animation: marquee 60s linear infinite; 
    }
    /* Pausar animación al hacer hover sobre cualquier parte del contenedor */
    .marquee-container:hover .animate-marquee {
        animation-play-state: paused;
    }
</style>
@endpush

<section
    x-data="{
        showModal: false,
        modalPost: null,
        openModal(post) {
            this.modalPost = post;
            this.showModal = true;
            document.body.classList.add('overflow-hidden');
        },
        closeModal() {
            this.showModal = false;
            this.modalPost = null;
            document.body.classList.remove('overflow-hidden');
        }
    }"
    class="relative group marquee-container py-8 overflow-hidden"
>
    <h2 class="text-2xl font-bold px-4 sm:px-6 lg:px-8 mb-8 text-white">{{ $title }}</h2>

    {{-- Contenedor del Marquee --}}
    <div class="relative w-full overflow-hidden">
        {{-- Pista de animación: Contiene 2 sets de posts para el efecto infinito --}}
        <div class="animate-marquee space-x-6 px-4">
            
            {{-- Repetimos el loop 2 veces para generar el contenido suficiente para el loop visual --}}
            @foreach(range(1, 2) as $loop_index)
                @foreach($posts as $post)
                    <div
                        class="relative flex-shrink-0 w-72 sm:w-80 md:w-96 bg-gray-800 rounded-xl shadow-lg overflow-hidden group/card cursor-pointer transition-transform duration-200 hover:scale-[1.02]"
                        @click="openModal({
                            title: @js($post->title),
                            image: @js($post->image_path ? asset('storage/' . $post->image_path) : asset('images/default-post.jpg')),
                            content: @js($post->body),
                        })"
                    >
                        {{-- Imagen --}}
                        <div class="relative overflow-hidden h-48 w-full">
                            <img
                                src="{{ $post->image_path ? asset('storage/' . $post->image_path) : asset('images/default-post.jpg') }}"
                                alt="{{ $post->title }}"
                                class="w-full h-full object-cover object-center transition-transform duration-500 group-hover/card:scale-110"
                            >
                            {{-- Overlay con Resumen al Hover --}}
                            <div class="absolute inset-0 bg-black/80 flex items-center justify-center p-4 opacity-0 group-hover/card:opacity-100 transition-opacity duration-300">
                                <span class="text-white text-sm text-center font-medium">{{ $post->excerpt }}</span>
                            </div>
                        </div>

                        {{-- Contenido Tarjeta --}}
                        <div class="p-4">
                            <h3 class="text-lg font-semibold mb-2 text-white group-hover/card:text-teal-400 transition-colors">{{ $post->title }}</h3>
                            <div class="text-sm text-gray-400 line-clamp-2">{{ $post->excerpt }}</div>
                        </div>
                    </div>
                @endforeach
            @endforeach

        </div>
    </div>

    {{-- Modal (Se mantiene igual, solo ajustando los estilos de los bordes) --}}
    <div
        x-show="showModal"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 backdrop-blur-sm"
        style="display: none;"
        @click.self="closeModal"
    >
        <div class="bg-gray-900 text-gray-100 rounded-2xl shadow-2xl max-w-lg w-full p-0 relative border border-gray-700 mx-4 max-h-[90vh] overflow-y-auto">
            <button @click="closeModal" class="absolute top-3 right-3 text-gray-400 hover:text-white bg-black/40 hover:bg-black/60 rounded-full p-1.5 transition z-10 backdrop-blur-md">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <template x-if="modalPost">
                <div>
                    <img :src="modalPost.image" alt="" class="w-full h-56 object-cover rounded-t-2xl">
                    <div class="p-6">
                        <h3 class="text-2xl font-extrabold mb-3 text-white" x-text="modalPost.title"></h3>
                        <div class="prose prose-invert max-w-none text-gray-300 leading-relaxed" x-html="modalPost.content"></div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</section>