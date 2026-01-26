<x-admin-layout>
    {{-- 1. Inicializamos Alpine.js para el modal --}}
    <div x-data="{ showDeleteModal: false, deleteUrl: '' }">
        <x-slot name="header">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                        Gestionar Imágenes de: {{ $gallery->name }}
                    </h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        {{ $gallery->description }}
                    </p>
                </div>
                <a href="{{ route('admin.galleries.index') }}" class="px-4 py-2 bg-gray-500 hover:bg-gray-700 rounded-lg text-white">
                    Volver a Galerías
                </a>
            </div>
        </x-slot>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                {{-- SECCIÓN PARA SUBIR IMÁGENES --}}
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-8">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-medium mb-4">Subir Nuevas Imágenes</h3>
                        
                        {{-- Mostramos errores de validación si existen --}}
                        @if ($errors->any())
                            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                                <strong class="font-bold">¡Ups! Hubo algunos problemas con tu subida.</strong>
                                <ul class="mt-2 list-disc list-inside text-sm">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                            Puedes seleccionar múltiples imágenes a la vez.
                        </p>
                        
                        {{-- FORMULARIO DE SUBIDA --}}
                        <form action="{{ route('admin.galleries.images.store', $gallery) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                                <input 
                                    type="file" 
                                    name="images[]" 
                                    multiple 
                                    class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
                                >
                                <x-primary-button type="submit">
                                    Subir Imágenes
                                </x-primary-button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- SECCIÓN PARA MOSTRAR IMÁGENES EXISTENTES --}}
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-medium mb-4">Imágenes Actuales</h3>
                        
                        @if($gallery->images->isNotEmpty())
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                                @foreach ($gallery->images as $image)
                                    <div class="relative group">
                                        <img src="{{ asset('storage/' . $image->path) }}" alt="{{ $image->alt_text ?? 'Imagen de la galería' }}" class="w-full h-40 object-cover rounded-lg shadow-md">
                                        
                                        {{-- 2. Botón de eliminar que abre el modal --}}
                                        <div class="absolute top-2 right-2">
                                            <button 
                                                @click="showDeleteModal = true; deleteUrl = '{{ route('admin.images.destroy', $image) }}'"
                                                class="p-1.5 bg-red-600/80 hover:bg-red-700 rounded-full text-white transition-opacity opacity-0 group-hover:opacity-100">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-center text-gray-500 dark:text-gray-400">Esta galería aún no tiene imágenes.</p>
                        @endif
                    </div>
                </div>

            </div>
        </div>

        {{-- 3. Modal de Confirmación de Eliminación --}}
        <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center overflow-auto bg-black bg-opacity-50" @click.away="showDeleteModal = false">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl p-6 max-w-sm mx-auto" @click.stop>
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Confirmar Eliminación</h3>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                    ¿Estás seguro de que quieres eliminar esta imagen? Esta acción no se puede deshacer.
                </p>
                <div class="mt-6 flex justify-end space-x-4">
                    <button @click="showDeleteModal = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600 dark:hover:bg-gray-600">
                        Cancelar
                    </button>
                    <form :action="deleteUrl" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            Eliminar Imagen
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>