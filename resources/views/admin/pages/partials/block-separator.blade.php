<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <template x-if="block.id">
        <input type="hidden" x-bind:name="`blocks[${index}][id]`" x-model="block.id">
    </template>

    <div>
        <x-input-label value="Estilo" />
        <x-select class="mt-1 block w-full" x-model="block.content.style" x-bind:name="`blocks[${index}][content][style]`">
            <option value="transparent">Espacio Vacío</option>
            <option value="solid">Línea Sólida</option>
            <option value="dotted">Línea Puntedada</option>
        </x-select>
    </div>

    <div>
        <x-input-label value="Altura / Margen (px)" />
        <x-text-input type="number" class="mt-1 block w-full" x-model="block.content.height" x-bind:name="`blocks[${index}][content][height]`" placeholder="Ej: 50" />
    </div>

    <div>
        <x-input-label value="Color de Línea (opcional)" />
        <input type="color" class="h-10 w-full mt-1" x-model="block.content.color" x-bind:name="`blocks[${index}][content][color]`">
    </div>
</div>