<div>
    <template x-if="block.id">
        <input type="hidden" x-bind:name="`blocks[${index}][id]`" x-model="block.id">
    </template>
    <x-input-label x-bind:for="`blocks[${index}][content][text]`" value="Contenido de Texto (HTML permitido)" />
    <textarea rows="6" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" x-model="block.content.text" x-bind:name="`blocks[${index}][content][text]`"></textarea>
    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Puedes usar etiquetas HTML como `<strong>` para negrita, `<em>` para cursiva, o `<p>` para párrafos.</p>
</div>