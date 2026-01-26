<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Crear Nueva Galería
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{-- Mostramos errores de validación si existen --}}
                    @if ($errors->any())
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                            <strong class="font-bold">¡Ups! Revisa los siguientes errores:</strong>
                            <ul class="mt-3 list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.galleries.store') }}" class="space-y-6">
                        @csrf

                        <!-- Nombre -->
                        <div>
                            <label for="name" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Nombre de la Galería</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus class="block mt-1 w-full rounded-md shadow-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <!-- Descripción -->
                        <div>
                            <label for="description" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Descripción (Opcional)</label>
                            <textarea id="description" name="description" rows="4" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 focus:border-indigo-500 focus:ring-indigo-500">{{ old('description') }}</textarea>
                        </div>

                        <!-- Botones de acción -->
                        <div class="flex items-center justify-end space-x-4">
                            <a href="{{ route('admin.galleries.index') }}" class="px-4 py-2 bg-gray-500 hover:bg-gray-700 rounded-lg text-white transition ease-in-out duration-150">Cancelar</a>
                            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-800 rounded-lg text-white transition ease-in-out duration-150">
                                Guardar Galería
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>