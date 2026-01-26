<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Editar Página: {{ $page->title }}
        </h2>
    </x-slot>

    @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    @endpush

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- AÑADIR ESTE BLOQUE PARA VER POR QUÉ NO GUARDA --}}
            @if ($errors->any())
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded shadow-sm">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm leading-5 font-medium text-red-800">
                                Se encontraron errores de validación:
                            </h3>
                            <div class="mt-2 text-sm leading-5 text-red-700">
                                <ul class="list-disc list-inside">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            {{-- FIN DEL BLOQUE DE ERRORES --}}

            {{-- Inicializamos Alpine con los bloques existentes --}}
            <div x-data="pageBuilder({{ json_encode($page->contentBlocks) }}, {{ json_encode($galleries) }})" class="space-y-6">
                <form action="{{ route('admin.pages.update', $page) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                         {{-- Campos principales iguales que en Create... --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="title" value="Título de la Página" />
                                <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title', $page->title)" required />
                            </div>
                            <div>
                                <x-input-label for="slug" value="Slug" />
                                <x-text-input id="slug" class="block mt-1 w-full" type="text" name="slug" :value="old('slug', $page->slug)" />
                            </div>
                        </div>
                        
                        {{-- SEO --}}
                         <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="seo_title" value="Título SEO" />
                                <x-text-input id="seo_title" class="block mt-1 w-full" type="text" name="seo_title" :value="old('seo_title', $page->seo_title)" />
                            </div>
                            <div>
                                <x-input-label for="seo_description" value="Descripción SEO" />
                                <textarea id="seo_description" name="seo_description" rows="2" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-md">{{ old('seo_description', $page->seo_description) }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Constructor de Bloques (Copia exacta de Create) --}}
                    <div class="mt-8">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Constructor de Contenido</h3>
                        
                        <div class="space-y-4 mb-8">
                            <template x-for="(block, index) in blocks" :key="index">
                                <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow border border-gray-200 dark:border-gray-700 relative group">
                                    <div class="flex justify-between items-center mb-4 border-b border-gray-100 dark:border-gray-700 pb-2">
                                        <h4 class="font-bold text-gray-700 dark:text-gray-300 uppercase text-xs tracking-wider" x-text="block.type.replace('_', ' ')"></h4>
                                        <div class="flex items-center space-x-2">
                                            <button type="button" @click="moveUp(index)" class="text-gray-400 hover:text-gray-600">↑</button>
                                            <button type="button" @click="moveDown(index)" class="text-gray-400 hover:text-gray-600">↓</button>
                                            <button type="button" @click="removeBlock(index)" class="text-red-500 hover:text-red-700 text-sm font-semibold">Eliminar</button>
                                        </div>
                                    </div>

                                    <input type="hidden" :name="`blocks[${index}][id]`" x-model="block.id">
                                    <input type="hidden" :name="`blocks[${index}][type]`" x-model="block.type">
                                    <input type="hidden" :name="`blocks[${index}][order]`" :value="index">

                                     {{-- RENDERIZADO CONDICIONAL DE BLOQUES --}}
                                     <div class="mt-4">
                                        {{-- COFIA EXACTA DE LOS TEMPLATES DE CREATE.BLADE.PHP --}}
                                        <template x-if="block.type === 'heading'"> @include('admin.pages.partials.block-heading') </template>
                                        <template x-if="block.type === 'text'"> @include('admin.pages.partials.block-text') </template>
                                        <template x-if="block.type === 'image'"> @include('admin.pages.partials.block-image') </template>
                                        <template x-if="block.type === 'gallery'"> @include('admin.pages.partials.block-gallery') </template>
                                        <template x-if="block.type === 'video'"> @include('admin.pages.partials.block-video') </template>
                                        <template x-if="block.type === 'testimonial'"> @include('admin.pages.partials.block-testimonial') </template>
                                        <template x-if="block.type === 'cta'"> @include('admin.pages.partials.block-cta') </template>
                                        <template x-if="block.type === 'map'"> @include('admin.pages.partials.block-map') </template>
                                        <template x-if="block.type === 'carousel'"> @include('admin.pages.partials.block-carousel') </template>
                                        <template x-if="block.type === 'image_text'"> @include('admin.pages.partials.block-image-text') </template>
                                        <template x-if="block.type === 'separator'"> @include('admin.pages.partials.block-separator') </template>
                                        <template x-if="block.type === 'contact_form'"> @include('admin.pages.partials.block-contact-form') </template>
                                        <template x-if="block.type === 'newsletter'"> @include('admin.pages.partials.block-newsletter') </template>
                                    </div>
                                </div>
                            </template>
                        </div>

                         {{-- Botonera (Misma que Create) --}}
                         <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-3 sticky bottom-4 z-40 bg-gray-100 dark:bg-gray-900 p-4 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700">
                             <button type="button" @click="addBlock('heading')" class="p-3 bg-white dark:bg-gray-800 border rounded-lg hover:bg-teal-50">Encabezado</button>
                             <button type="button" @click="addBlock('text')" class="p-3 bg-white dark:bg-gray-800 border rounded-lg hover:bg-teal-50">Texto</button>
                             <button type="button" @click="addBlock('image')" class="p-3 bg-white dark:bg-gray-800 border rounded-lg hover:bg-teal-50">Imagen</button>
                             <button type="button" @click="addBlock('gallery')" class="p-3 bg-white dark:bg-gray-800 border rounded-lg hover:bg-teal-50">Galería</button>
                             <button type="button" @click="addBlock('carousel')" class="p-3 bg-indigo-50 dark:bg-indigo-900/20 border border-indigo-200 rounded-lg hover:bg-indigo-100 font-bold">Carrusel +</button>
                             <button type="button" @click="addBlock('video')" class="p-3 bg-white dark:bg-gray-800 border rounded-lg hover:bg-teal-50">Video</button>
                             <button type="button" @click="addBlock('image_text')" class="p-3 bg-indigo-50 dark:bg-indigo-900/20 border border-indigo-200 rounded-lg hover:bg-indigo-100 font-bold">Img+Texto +</button>
                             <button type="button" @click="addBlock('separator')" class="p-3 bg-indigo-50 dark:bg-indigo-900/20 border border-indigo-200 rounded-lg hover:bg-indigo-100 font-bold">Separador +</button>
                             <button type="button" @click="addBlock('cta')" class="p-3 bg-white dark:bg-gray-800 border rounded-lg hover:bg-teal-50">Botón CTA</button>
                             <button type="button" @click="addBlock('testimonial')" class="p-3 bg-white dark:bg-gray-800 border rounded-lg hover:bg-teal-50">Testimonios</button>
                             <button type="button" @click="addBlock('contact_form')" class="p-3 bg-indigo-50 dark:bg-indigo-900/20 border border-indigo-200 rounded-lg hover:bg-indigo-100 font-bold">Contacto +</button>
                             <button type="button" @click="addBlock('newsletter')" class="p-3 bg-indigo-50 dark:bg-indigo-900/20 border border-indigo-200 rounded-lg hover:bg-indigo-100 font-bold">Newsletter +</button>
                             <button type="button" @click="addBlock('map')" class="p-3 bg-white dark:bg-gray-800 border rounded-lg hover:bg-teal-50">Mapa</button>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end">
                        <button type="submit" class="bg-teal-500 hover:bg-teal-600 text-white font-bold py-3 px-6 rounded-lg shadow-lg">
                            Actualizar Página
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        function pageBuilder(existingBlocks = [], galleries = []) {
            return {
                blocks: existingBlocks,
                galleries: galleries,

                addBlock(type) {
                    this.blocks.push({
                        id: null,
                        type: type,
                        content: {} 
                    });
                },

                removeBlock(index) {
                    if (confirm('¿Eliminar bloque?')) {
                        this.blocks.splice(index, 1);
                    }
                },

                moveUp(index) {
                    if (index > 0) {
                        const temp = this.blocks[index];
                        this.blocks[index] = this.blocks[index - 1];
                        this.blocks[index - 1] = temp;
                        this.blocks = [...this.blocks];
                    }
                },
                
                moveDown(index) {
                    if (index < this.blocks.length - 1) {
                        const temp = this.blocks[index];
                        this.blocks[index] = this.blocks[index + 1];
                        this.blocks[index + 1] = temp;
                        this.blocks = [...this.blocks];
                    }
                }
            }
        }
    </script>
    @endpush
</x-admin-layout>