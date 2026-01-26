<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        {{-- Añadir esta línea para el Favicon --}}
        <link rel="icon" href="{{ asset('images/logo4.png') }}" type="image/png">

        {{-- Sección para SEO --}}
        @hasSection ('seo')
            @yield('seo')
        @else
            <title>{{ config('app.name', 'Laravel') }}</title>
        @endif

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://fonts.bunny.net/css?family=playfair-display:400,700&display=swap" rel="stylesheet" />

        {{-- 1. Estilos de Leaflet --}}
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        {{-- Stack para estilos adicionales --}}
        @stack('styles')
    </head>
    <body class="font-sans antialiased bg-gray-900 text-gray-200">
        {{-- INICIO: PRELOADER DE TRANSICIÓN --}}
        <div id="page-preloader" class="fixed inset-0 bg-gray-900 z-[100] pointer-events-none opacity-0 transition-opacity duration-300">
            {{-- El contenedor de las flores será llenado por JavaScript --}}
        </div>
        {{-- FIN: PRELOADER DE TRANSICIÓN --}}

        {{-- Reemplazamos el comentario por el componente real --}}
        <x-web.header />

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>

        {{-- Aquí irá el Footer del sitio público --}}
        <x-web.footer />

        {{-- Botón flotante de WhatsApp --}}
        <x-web.whatsapp-button />

        {{-- 2. Scripts de Leaflet y otros --}}
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script src="//unpkg.com/alpinejs" defer></script>
        @stack('scripts')
    </body>
</html>