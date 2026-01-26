{{-- Ya no se necesita @props, la variable $block viene del @include --}}

{{-- El accesor $block->embed_url sigue haciendo el trabajo pesado. --}}
@if ($block->embed_url)
<div class="my-8">
    {{-- Este contenedor mantiene la proporción 16:9 --}}
    <div class="relative w-full" style="padding-top: 56.25%;">
        <iframe 
            class="absolute top-0 left-0 w-full h-full rounded-lg shadow-lg" 
            src="{{ $block->embed_url }}" 
            frameborder="0" 
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
            allowfullscreen>
        </iframe>
    </div>
</div>
@endif