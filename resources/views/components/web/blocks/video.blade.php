@props(['content'])

@php
    $url = $content['url'] ?? '';
    $embedUrl = '';

    // Convertimos la URL normal de YouTube/Vimeo a una URL de incrustación (embed).
    if (preg_match('/(youtube\.com|youtu\.be)\/(watch\?v=)?([a-zA-Z0-9_-]+)/', $url, $matches)) {
        $embedUrl = 'https://www.youtube.com/embed/' . $matches[3];
    } elseif (preg_match('/vimeo\.com\/([0-9]+)/', $url, $matches)) {
        $embedUrl = 'https://player.vimeo.com/video/' . $matches[1];
    }
@endphp

@if ($embedUrl)
    <div class="max-w-4xl mx-auto">
        <div class="aspect-w-16 aspect-h-9 rounded-lg overflow-hidden shadow-lg">
            <iframe src="{{ $embedUrl }}"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                    class="w-full h-full">
            </iframe>
        </div>
    </div>
@endif