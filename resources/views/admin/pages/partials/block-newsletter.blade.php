<div>
    <template x-if="block.id">
        <input type="hidden" x-bind:name="`blocks[${index}][id]`" x-model="block.id">
    </template>
    
    <div class="space-y-4">
        <div>
            <x-input-label value="Título" />
            <x-text-input type="text" class="mt-1 block w-full" x-model="block.content.title" x-bind:name="`blocks[${index}][content][title]`" placeholder="Suscríbete a nuestro boletín" />
        </div>
        
        <div>
            <x-input-label value="Descripción Corta" />
            <x-text-input type="text" class="mt-1 block w-full" x-model="block.content.description" x-bind:name="`blocks[${index}][content][description]`" placeholder="Recibe ofertas exclusivas..." />
        </div>
        
        <div>
            <x-input-label value="Texto del Botón" />
            <x-text-input type="text" class="mt-1 block w-full" x-model="block.content.button_text" x-bind:name="`blocks[${index}][content][button_text]`" placeholder="Suscribirme" />
        </div>
    </div>
</div>