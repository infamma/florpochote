<div>
    <template x-if="block.id">
        <input type="hidden" x-bind:name="`blocks[${index}][id]`" x-model="block.id">
    </template>
    <x-input-label x-bind:for="`blocks[${index}][content][gallery_id]`" value="Seleccionar Galería" />
    <x-select class="mt-1 block w-full" x-model="block.content.gallery_id" x-bind:name="`blocks[${index}][content][gallery_id]`">
        <option value="">-- Elige una galería --</option>
        <template x-for="gallery in galleries" :key="gallery.id">
            {{-- FIX: Forzamos la selección con x-bind:selected --}}
            <option x-bind:value="gallery.id" x-text="gallery.name" x-bind:selected="block.content.gallery_id == gallery.id"></option>
        </template>
    </x-select>
</div>