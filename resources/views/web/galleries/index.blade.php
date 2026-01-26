<x-app-layout>
    <div class="bg-gray-900 text-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">

            {{-- Encabezado --}}
            <header class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight">Nuestras Galerías</h1>
                <p class="mt-4 text-lg md:text-xl text-gray-400 max-w-3xl mx-auto">
                    Explora los momentos, paisajes y experiencias únicas capturadas en Flor de Pochote.
                </p>
            </header>

            {{-- Grid de Galerías --}}
            @if ($galleries->count())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
                    @foreach ($galleries as $gallery)
                        {{--
                            Aquí usamos el withCount que se genera automáticamente al usar with('images')
                            en el controlador para mostrar el número de imágenes sin consultas adicionales.
                        --}}
                        <x-web.gallery-card :gallery="$gallery" />
                    @endforeach
                </div>

                {{-- Paginación --}}
                <div class="mt-12">
                    {{ $galleries->links() }}
                </div>
            @else
                <div class="text-center py-16">
                    <p class="text-xl text-gray-500">No hay galerías para mostrar en este momento.</p>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>