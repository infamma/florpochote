<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <template x-if="block.id">
        <input type="hidden" x-bind:name="`blocks[${index}][id]`" x-model="block.id">
    </template>
    <div>
        <x-input-label x-bind:for="`blocks[${index}][content][lat]`" value="Latitud" />
        <x-text-input type="text" class="mt-1 block w-full" x-model="block.content.lat" x-bind:name="`blocks[${index}][content][lat]`" />
    </div>
    <div>
        <x-input-label x-bind:for="`blocks[${index}][content][lng]`" value="Longitud" />
        <x-text-input type="text" class="mt-1 block w-full" x-model="block.content.lng" x-bind:name="`blocks[${index}][content][lng]`" />
    </div>
    <div class="md:col-span-2">
        {{-- Mapa visual: aquí el ID es en un DIV normal, así que :id funciona bien y Blade lo ignora --}}
        <div x-bind:id="`map-${index}`" style="height: 300px; z-index: 1;"></div>
        
        <div class="mt-2 text-sm text-gray-500">
            Haz clic en el mapa para actualizar las coordenadas.
        </div>

        <div x-init="
            $nextTick(() => {
                const lat = block.content.lat || 11.9344; // Coordenada por defecto
                const lng = block.content.lng || -86.0996; // Coordenada por defecto

                const map = L.map('map-' + index).setView([lat, lng], 13);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
                
                let marker = L.marker([lat, lng], {draggable: true}).addTo(map);

                // Actualizar inputs al arrastrar
                marker.on('dragend', function(event) {
                    var position = marker.getLatLng();
                    block.content.lat = position.lat;
                    block.content.lng = position.lng;
                });

                // Actualizar marker al hacer clic en mapa
                map.on('click', function(e) {
                    marker.setLatLng(e.latlng);
                    block.content.lat = e.latlng.lat;
                    block.content.lng = e.latlng.lng;
                });
            })
        "></div>
    </div>
</div>