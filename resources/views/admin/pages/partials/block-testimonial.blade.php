<div class="space-y-4">
    <template x-if="block.id">
        <input type="hidden" x-bind:name="`blocks[${index}][id]`" x-model="block.id">
    </template>
    <div>
        <x-input-label x-bind:for="`blocks[${index}][content][text]`" value="Texto del Testimonio" />
        <textarea rows="3" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm" x-model="block.content.text" x-bind:name="`blocks[${index}][content][text]`"></textarea>
    </div>
    <div>
        <x-input-label x-bind:for="`blocks[${index}][content][author]`" value="Autor" />
        <x-text-input type="text" class="mt-1 block w-full" x-model="block.content.author" x-bind:name="`blocks[${index}][content][author]`" />
    </div>
    <div>
        <x-input-label x-bind:for="`blocks[${index}][content][role]`" value="Cargo del Autor" />
        <x-text-input type="text" class="mt-1 block w-full" x-model="block.content.role" x-bind:name="`blocks[${index}][content][role]`" />
    </div>
</div>