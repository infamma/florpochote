<div>
    <template x-if="block.id">
        <input type="hidden" x-bind:name="`blocks[${index}][id]`" x-model="block.id">
    </template>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <x-input-label x-bind:for="`blocks[${index}][content][gallery_id]`" value="Seleccionar Galería" />
            <x-select class="mt-1 block w-full" x-model="block.content.gallery_id" x-bind:name="`blocks[${index}][content][gallery_id]`">
                <option value="">-- Elige una galería --</option>
                <template x-for="gallery in galleries" :key="gallery.id">
                    {{-- FIX: Forzamos la selección con x-bind:selected y comparación débil (==) para manejar tipos (int/string) --}}
                    <option x-bind:value="gallery.id" x-text="gallery.name" x-bind:selected="block.content.gallery_id == gallery.id"></option>
                </template>
            </x-select>
        </div>
        
        <div>
            <x-input-label x-bind:for="`blocks[${index}][content][autoplay]`" value="Reproducción Automática" />
            <x-select class="mt-1 block w-full" x-model="block.content.autoplay" x-bind:name="`blocks[${index}][content][autoplay]`">
                <option value="1">Sí, automático</option>
                <option value="0">No, manual</option>
            </x-select>
        </div>
    </div>
</div>