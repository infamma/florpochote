<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <template x-if="block.id">
        <input type="hidden" x-bind:name="`blocks[${index}][id]`" x-model="block.id">
    </template>
    <div>
        <x-input-label x-bind:for="`blocks[${index}][content][text]`" value="Texto del Botón" />
        <x-text-input type="text" class="mt-1 block w-full" x-model="block.content.text" x-bind:name="`blocks[${index}][content][text]`" />
    </div>
    <div>
        <x-input-label x-bind:for="`blocks[${index}][content][url]`" value="URL del Enlace" />
        <x-text-input type="text" class="mt-1 block w-full" x-model="block.content.url" x-bind:name="`blocks[${index}][content][url]`" />
    </div>
    <div class="md:col-span-2 flex items-center mt-2">
        <input type="checkbox" x-model="block.content.target" x-bind:name="`blocks[${index}][content][target]`" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800">
        <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">Abrir en una nueva pestaña</span>
    </div>
</div>