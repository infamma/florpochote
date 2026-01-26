<div>
    <template x-if="block.id">
        <input type="hidden" x-bind:name="`blocks[${index}][id]`" x-model="block.id">
    </template>
    <x-input-label x-bind:for="`blocks[${index}][content][url]`" value="URL del Video (YouTube o Vimeo)" />
    <x-text-input type="text" class="mt-1 block w-full" x-model="block.content.url" x-bind:name="`blocks[${index}][content][url]`" placeholder="https://www.youtube.com/watch?v=..." />
</div>