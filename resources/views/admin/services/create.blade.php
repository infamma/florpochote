<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Añadir Nuevo Servicio
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8 text-gray-900 dark:text-gray-100">
                    
                    <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="space-y-6">

                            {{-- Título --}}
                            <div>
                                <x-input-label for="title" value="Título del Servicio" />
                                <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title')" required />
                                <x-input-error class="mt-2" :messages="$errors->get('title')" />
                            </div>

                            {{-- Descripción --}}
                            <div>
                                <x-input-label for="description" value="Descripción" />
                                <textarea id="description" name="description" rows="4" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full">{{ old('description') }}</textarea>
                                <x-input-error class="mt-2" :messages="$errors->get('description')" />
                            </div>

                            {{-- Imagen --}}
                            <div>
                                <x-input-label for="image" value="Imagen del Servicio" />
                                <input id="image" name="image" type="file" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100" required>
                                <x-input-error class="mt-2" :messages="$errors->get('image')" />
                            </div>

                            {{-- Orden y Visibilidad --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <x-input-label for="order" value="Orden de aparición" />
                                    <x-text-input id="order" name="order" type="number" class="mt-1 block w-full" value="{{ old('order', 0) }}" />
                                    <p class="text-xs text-gray-500 mt-1">Números más bajos aparecen primero.</p>
                                    <x-input-error class="mt-2" :messages="$errors->get('order')" />
                                </div>
                                <div>
                                    <label for="is_visible" class="flex items-center mt-2">
                                        <input id="is_visible" name="is_visible" type="checkbox" value="1" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" checked>
                                        <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">¿Hacer visible este servicio?</span>
                                    </label>
                                </div>
                            </div>

                        </div>

                        {{-- Botones --}}
                        <div class="mt-8 border-t border-gray-200 dark:border-gray-700 pt-5 flex justify-end space-x-4">
                            <a href="{{ route('admin.services.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-lg">
                                Cancelar
                            </a>
                            <button type="submit" class="bg-teal-500 hover:bg-teal-600 text-white font-bold py-2 px-4 rounded-lg">
                                Guardar Servicio
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-admin-layout>