@props(['content'])

@php
    $text = $content['text'] ?? '';
@endphp

{{-- Usamos las clases 'prose' de Tailwind para dar estilo automáticamente al contenido HTML. --}}
<div class="max-w-4xl mx-auto">
    <div class="prose prose-invert lg:prose-xl max-w-none">
        {!! $text !!}
    </div>
</div>