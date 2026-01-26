<div class="space-y-4 p-4 border rounded-lg bg-gray-50 dark:bg-gray-800/50 shadow-sm">
    {{-- ID Oculto para persistencia --}}
    <template x-if="block.id">
        <input type="hidden" x-bind:name="`blocks[${index}][id]`" x-model="block.id">
    </template>

    <div class="flex flex-col md:flex-row gap-6">
        
        {{-- Sección de Imagen (Miniatura y Carga) --}}
        <div class="w-full md:w-1/3 space-y-3">
            <x-input-label value="Imagen del Bloque" class="text-xs uppercase tracking-wider opacity-70" />
            
            <div class="flex items-start gap-3">
                {{-- Preview Ultra Pequeño y Controlado --}}
                <div class="shrink-0">
                    <div class="w-20 h-20 md:w-24 md:h-24 bg-gray-200 dark:bg-gray-700 rounded-lg overflow-hidden border-2 border-white dark:border-gray-600 shadow-md">
                        <template x-if="block.content.image_url">
                            <img :src="block.content.image_url" 
                                 class="w-full h-full object-cover" 
                                 alt="Preview">
                        </template>
                        <template x-if="!block.content.image_url">
                            <div class="flex items-center justify-center h-full">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Inputs de Carga --}}
                <div class="flex-1 space-y-2">
                    <input type="file" 
                           class="block w-full text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" 
                           x-bind:name="`blocks[${index}][content][image]`" />
                    
                    <x-text-input type="text" 
                                 class="block w-full text-xs" 
                                 x-model="block.content.image_url" 
                                 x-bind:name="`blocks[${index}][content][image_url]`" 
                                 placeholder="O pega URL de imagen..." />
                </div>
            </div>
        </div>

        {{-- Configuración y Texto --}}
        <div class="flex-1 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Posición --}}
                <div>
                    <x-input-label value="Posición" class="text-xs" />
                    <x-select class="mt-1 block w-full text-sm" x-model="block.content.position" x-bind:name="`blocks[${index}][content][position]`">
                        <option value="left">Imagen Izquierda</option>
                        <option value="right">Imagen Derecha</option>
                    </x-select>
                </div>
                
                {{-- Tip Informativo --}}
                <div class="flex items-center">
                    <div class="text-[10px] leading-tight text-gray-500 bg-gray-100 dark:bg-gray-700/50 p-2 rounded border border-gray-200 dark:border-gray-600">
                        <strong>Nota:</strong> La imagen se redimensionará automáticamente a un formato cuadrado pequeño en la web.
                    </div>
                </div>
            </div>

            {{-- Área de Texto --}}
            <div>
                <x-input-label value="Contenido de Texto" class="text-xs" />
                <textarea rows="3" 
                          class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm text-sm" 
                          x-model="block.content.text" 
                          x-bind:name="`blocks[${index}][content][text]`"
                          placeholder="Escribe el contenido aquí..."></textarea>
            </div>
        </div>
    </div>
</div>