<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Editar Post
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    {{-- 1. Añadir enctype y método PUT --}}
                    <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="space-y-6">
                            {{-- Título --}}
                            <div>
                                <x-input-label for="title" :value="__('Title')" />
                                <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $post->title)" required autofocus />
                                <x-input-error class="mt-2" :messages="$errors->get('title')" />
                            </div>

                            {{-- 2. Campo para la Imagen --}}
                            <div>
                                <x-input-label for="image" value="Imagen del Post (Opcional)" />
                                
                                {{-- Mostrar imagen actual si existe --}}
                                @if ($post->image_path)
                                    <div class="my-2">
                                        <p class="text-sm text-gray-500 mb-2">Imagen actual:</p>
                                        <img src="{{ asset('storage/' . $post->image_path) }}" alt="Imagen actual del post" class="w-48 h-auto rounded-md">
                                    </div>
                                @endif

                                <input id="image" name="image" type="file" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                                <p class="mt-1 text-xs text-gray-500">Sube una nueva imagen solo si quieres reemplazar la actual.</p>
                                <x-input-error class="mt-2" :messages="$errors->get('image')" />
                            </div>

                            {{-- Extracto --}}
                            <div>
                                <label for="excerpt" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Extracto</label>
                                <textarea id="excerpt" name="excerpt" rows="3" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 focus:border-indigo-500 focus:ring-indigo-500">{{ old('excerpt', $post->excerpt) }}</textarea>
                            </div>

                            {{-- Contenido --}}
                            <div>
                                <label for="body" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Contenido</label>
                                <textarea id="body" name="body" rows="10" required class="block mt-1 w-full rounded-md shadow-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 focus:border-indigo-500 focus:ring-indigo-500">{{ old('body', $post->body) }}</textarea>
                            </div>

                            {{-- Estado --}}
                            <div>
                                <label for="status" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Estado</label>
                                <select id="status" name="status" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="DRAFT" @selected(old('status', $post->status) == 'DRAFT')>Borrador (Draft)</option>
                                    <option value="PUBLISHED" @selected(old('status', $post->status) == 'PUBLISHED')>Publicado (Published)</option>
                                </select>
                            </div>

                            <!-- Botones de acción -->
                            <div class="flex items-center justify-end space-x-4">
                                <a href="{{ route('admin.posts.index') }}" class="px-4 py-2 bg-gray-500 hover:bg-gray-700 rounded-lg text-white transition ease-in-out duration-150">Cancelar</a>
                                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-800 rounded-lg text-white transition ease-in-out duration-150">
                                    Actualizar Post
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>