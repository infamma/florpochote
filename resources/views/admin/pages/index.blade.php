<x-admin-layout>
    {{-- Usamos x-data para inicializar Alpine.js para el modal de borrado --}}
    <div x-data="{ showDeleteModal: false, deleteUrl: '' }">
        <x-slot name="header">
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Gestionar Páginas
                </h2>
                <a href="{{ route('admin.pages.create') }}" class="px-4 py-2 bg-teal-500 hover:bg-teal-600 text-white font-semibold rounded-md shadow-sm">
                    Crear Nueva Página
                </a>
            </div>
        </x-slot>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">ID</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Título</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Slug</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Última Actualización</th>
                                        <th scope="col" class="relative px-6 py-3">
                                            <span class="sr-only">Acciones</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    @forelse ($pages as $page)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">{{ $page->id }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">{{ $page->title }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $page->slug }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $page->updated_at->format('d/m/Y H:i') }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                                <a href="{{ route('admin.pages.edit', $page) }}" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900">Editar</a>
                                                <button @click="showDeleteModal = true; deleteUrl = '{{ route('admin.pages.destroy', $page) }}'" class="text-red-600 dark:text-red-400 hover:text-red-900">Eliminar</button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500 dark:text-gray-400">
                                                No se encontraron páginas.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-6">
                            {{ $pages->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal de Confirmación de Eliminación --}}
        <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center overflow-auto bg-black bg-opacity-50" @click.away="showDeleteModal = false">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl p-6 max-w-sm mx-auto" @click.stop>
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Confirmar Eliminación</h3>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">¿Estás seguro de que quieres eliminar esta página? Esta acción no se puede deshacer.</p>
                <div class="mt-6 flex justify-end space-x-4">
                    <form :action="deleteUrl" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-md shadow-sm">
                            Eliminar
                        </button>
                    </form>
                    <button @click="showDeleteModal = false" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold rounded-md shadow-sm">
                        Cancelar
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>