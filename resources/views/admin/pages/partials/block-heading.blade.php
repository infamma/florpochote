<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    {{-- INICIO: Campo oculto para el ID del bloque --}}
    <template x-if="block.id">
        <input type="hidden" x-bind:name="`blocks[${index}][id]`" x-model="block.id">
    </template>
    {{-- FIN: Campo oculto para el ID del bloque --}}

    <div class="md:col-span-2">
        <x-input-label x-bind:for="`blocks[${index}][content][text]`" value="Texto del Encabezado" />
        <x-text-input type="text" class="mt-1 block w-full" x-model="block.content.text" x-bind:name="`blocks[${index}][content][text]`" />
    </div>
    <div>
        <x-input-label x-bind:for="`blocks[${index}][content][level]`" value="Nivel (h2, h3...)" />
        <x-select class="mt-1 block w-full" x-model="block.content.level" x-bind:name="`blocks[${index}][content][level]`">
            <option value="h2">h2 (Principal)</option>
            <option value="h3">h3 (Secundario)</option>
            <option value="h4">h4 (Sub-sección)</option>
        </x-select>
    </div>
</div>