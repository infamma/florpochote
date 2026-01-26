@props(['image', 'title'])

<div class="bg-gray-800/50 rounded-lg shadow-lg overflow-hidden group transition-all duration-300 hover:shadow-teal-900/50 hover:scale-[1.02]">
    {{-- Imagen --}}
    @if ($image)
        {{-- 1. Contenedor con aspect-ratio fijo --}}
        <div class="aspect-video overflow-hidden">
            {{-- 2. Imagen que llena el contenedor --}}
            <img src="{{ $image }}" alt="{{ $title }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
        </div>
    @endif

    {{-- Contenido --}}
    <div class="p-6">
        <h3 class="text-xl font-bold text-white mb-2">{{ $title }}</h3>
        <div class="text-gray-400 text-sm leading-relaxed">
            {{ $slot }}
        </div>
    </div>
</div>