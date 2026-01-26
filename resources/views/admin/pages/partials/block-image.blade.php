<div class="space-y-4">
    <template x-if="block.id">
        <input type="hidden" x-bind:name="`blocks[${index}][id]`" x-model="block.id">
    </template>
    <div>
        <x-input-label x-bind:for="`blocks[${index}][content][image_upload]`" value="Subir Imagen Local" />
        <input type="file" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100" x-bind:name="`blocks[${index}][content][image_upload]`" />
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Esta opción tiene prioridad sobre la URL.</p>
    </div>
    <div>
        <x-input-label x-bind:for="`blocks[${index}][content][url]`" value="O URL de la Imagen" />
        <x-text-input type="text" class="mt-1 block w-full" x-model="block.content.url" x-bind:name="`blocks[${index}][content][url]`" />
    </div>
    <div>
        <x-input-label x-bind:for="`blocks[${index}][content][caption]`" value="Leyenda de la Imagen" />
        <x-text-input type="text" class="mt-1 block w-full" x-model="block.content.caption" x-bind:name="`blocks[${index}][content][caption]`" />
    </div>
</div>