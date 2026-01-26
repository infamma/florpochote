<x-admin-layout>
    {{-- Usamos x-data para inicializar Alpine.js en este componente --}}
    <div x-data="{ showDeleteModal: false, deleteUrl: '' }">
        <x-slot name="header">
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Gestión de Galerías
                </h2>
                <a href="{{ route('admin.galleries.create') }}" class="px-4 py-2 bg-green-500 hover:bg-green-700 rounded-lg text-white">
                    Crear Galería
                </a>
            </div>
        </x-slot>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        
                        <div class="relative overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                    <tr>
                                        <th scope="col" class="px-6 py-3">Nombre</th>
                                        <th scope="col" class="px-6 py-3">Imágenes</th>
                                        <th scope="col" class="px-6 py-3">Fecha Creación</th>
                                        <th scope="col" class="px-6 py-3">Acciones Rápidas</th>
                                        <th scope="col" class="px-6 py-3"><span class="sr-only">Acciones</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($galleries as $gallery)
                                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                            <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                {{ $gallery->name }}
                                            </td>
                                            <td class="px-6 py-4">
                                                {{ $gallery->images()->count() }} {{-- Asumiendo que tienes la relación --}}
                                            </td>
                                            <td class="px-6 py-4">
                                                {{ $gallery->created_at->format('d/m/Y') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                {{-- MODIFICAR ESTA LÍNEA --}}
                                                <a href="{{ route('admin.galleries.show', $gallery) }}" class="text-blue-600 dark:text-blue-400 hover:underline">Ver/Añadir Imágenes</a>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <a href="{{ route('admin.galleries.edit', $gallery) }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">Editar</a>
                                                {{-- Botón para abrir el modal --}}
                                                <button 
                                                    @click="showDeleteModal = true; deleteUrl = '{{ route('admin.galleries.destroy', $gallery) }}'"
                                                    class="ml-4 text-red-600 dark:text-red-400 hover:underline">
                                                    Eliminar
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                                No hay galerías para mostrar.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-4">
                            {{ $galleries->links() }}
                        </div>

                    </div>
                </div>
            </div>
        </div>

        {{-- Modal de Confirmación de Eliminación --}}
        <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center overflow-auto bg-black bg-opacity-50" @click.away="showDeleteModal = false">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl p-6 max-w-sm mx-auto" @click.stop>
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Confirmar Eliminación</h3>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                    ¿Estás seguro de que quieres eliminar esta galería? Esta acción no se puede deshacer.
                </p>
                <div class="mt-6 flex justify-end space-x-4">
                    <button @click="showDeleteModal = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600 dark:hover:bg-gray-600">
                        Cancelar
                    </button>
                    <form :action="deleteUrl" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            Eliminar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>