@props(['content'])

@php
    $lat = $content['lat'] ?? 0;
    $lng = $content['lng'] ?? 0;
    $mapId = 'map-' . uniqid(); // ID único para cada mapa en la página
@endphp

@if ($lat && $lng)
    <div class="max-w-6xl mx-auto">
        {{-- Contenedor del mapa --}}
        <div id="{{ $mapId }}" class="w-full h-96 rounded-lg shadow-lg z-10"></div>
    </div>

    {{-- 3. Empujar el script a la pila 'scripts' --}}
    @push('scripts')
    <script>
        // Asegurarnos de que el script se ejecuta después de que la página cargue
        document.addEventListener('DOMContentLoaded', function () {
            // Inicializamos el mapa en el div con el ID único
            const map = L.map('{{ $mapId }}').setView([{{ $lat }}, {{ $lng }}], 15); // El '15' es el nivel de zoom

            // Añadimos la capa de teselas de OpenStreetMap
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            // Añadimos un marcador en la ubicación
            L.marker([{{ $lat }}, {{ $lng }}]).addTo(map)
                .bindPopup('¡Aquí estamos!')
                .openPopup();
        });
    </script>
    @endpush
@endif