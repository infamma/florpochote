<div>
    <template x-if="block.id">
        <input type="hidden" x-bind:name="`blocks[${index}][id]`" x-model="block.id">
    </template>
    
    <div class="space-y-4">
        <div>
            <x-input-label value="Título del Formulario" />
            <x-text-input type="text" class="mt-1 block w-full" x-model="block.content.title" x-bind:name="`blocks[${index}][content][title]`" placeholder="Contáctanos" />
        </div>
        
        <div>
            <x-input-label value="Email Pasivo (Destinatario)" />
            <x-text-input type="email" class="mt-1 block w-full" x-model="block.content.recipient_email" x-bind:name="`blocks[${index}][content][recipient_email]`" placeholder="admin@florpochote.com" />
            <p class="text-xs text-gray-500 mt-1">Si se deja vacío, se usará el email del administrador.</p>
        </div>
    </div>
</div>