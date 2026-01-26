<x-app-layout>
    {{-- Envolvemos todo el contenido en un componente Alpine para el estado del modal --}}
    <div x-data="{ contactModalOpen: false }">
        
        {{-- HERO PRINCIPAL --}}
        @php
            // Define la imagen por defecto y la sobreescribe si existe en los ajustes
            $defaultHero = 'https://images.unsplash.com/photo-1501854140801-50d01698950b?q=80&w=2400';
            $heroImage = $settings->get('hero_image') ? asset('storage/' . $settings->get('hero_image')) : $defaultHero;
        @endphp
        <section class="relative h-[60vh] min-h-[450px] bg-cover bg-center text-white" style="background-image: url('{{ $heroImage }}')">
            {{-- Overlay oscuro --}}
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/50 to-transparent"></div>

            <div class="relative z-10 flex flex-col items-center justify-center h-full text-center px-4">
                <h1 class="text-4xl md:text-6xl font-bold tracking-tight text-shadow-lg">
                    Centro Ecoturístico Flor de Pochote
                </h1>
                <p class="mt-4 max-w-2xl text-lg md:text-xl text-shadow">
                    Un paraíso natural en el corazón de Masatepe. Descubre la belleza, la aventura y la tranquilidad que te esperan.
                </p>
                <div class="mt-8 flex gap-4">
                    <a href="{{ route('reservations.create') }}" class="px-8 py-3 bg-green-600 hover:bg-green-700 rounded-md font-semibold transition-colors">
                        Reservar Ahora
                    </a>
                    
                    {{-- BOTÓN CONTÁCTANOS MODIFICADO --}}
                    <button 
                        @click="contactModalOpen = true" 
                        type="button"
                        class="px-8 py-3 bg-gray-700/50 hover:bg-gray-700/80 rounded-md font-semibold backdrop-blur-sm transition-colors text-white"
                    >
                        Contáctanos
                    </button>
                </div>
            </div>
        </section>

        {{-- Aquí irán las secciones de carruseles --}}
        <div class="py-16 space-y-24"> {{-- Aumentado el espacio entre secciones --}}
            {{-- Carrusel de Últimas Novedades --}}
            @if($latestPosts->isNotEmpty())
                <x-web.carousel title="Últimos Posts" :posts="$latestPosts" />
            @endif

            {{-- SECCIÓN DE SERVICIOS DINÁMICA --}}
            @if($services->isNotEmpty())
            <section class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-white">Nuestros Servicios</h2>
                    <p class="text-lg text-gray-400 mt-2 max-w-2xl mx-auto">Descubre todo lo que Flor de Pochote tiene para ofrecerte.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($services as $service)
                        <x-web.service-card 
                            :image="asset('storage/' . $service->image_path)" 
                            :title="$service->title"
                        >
                            <p>{{ $service->description }}</p>
                        </x-web.service-card>
                    @endforeach
                </div>
            </section>
            @endif
        </div>

        {{-- MODAL DE INFORMACIÓN DE CONTACTO --}}
        <div
            x-show="contactModalOpen"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[60] flex items-center justify-center bg-black/80 backdrop-blur-sm p-4"
            style="display: none;"
            @click.self="contactModalOpen = false"
        >
            <div class="bg-gray-900 border border-gray-700 rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all">
                {{-- Encabezado del Modal --}}
                <div class="bg-gradient-to-r from-teal-600 to-green-600 p-6 relative">
                    <button @click="contactModalOpen = false" class="absolute top-4 right-4 text-white/80 hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                    <h3 class="text-2xl font-bold text-white">Información de Contacto</h3>
                    <p class="text-teal-100 mt-1">Estamos aquí para atenderte</p>
                </div>

                {{-- Cuerpo del Modal --}}
                <div class="p-6 space-y-6">
                    
                    {{-- Teléfono --}}
                    <div class="flex items-start space-x-4">
                        <div class="bg-gray-800 p-3 rounded-lg text-teal-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-400">Número de Teléfono</p>
                            <p class="text-lg text-white font-semibold">{{ $settings->get('contact_phone') ?? '+505 8888 8888' }}</p>
                            <a href="tel:{{ str_replace([' ', '-'], '', $settings->get('contact_phone') ?? '+50588888888') }}" class="text-sm text-teal-400 hover:text-teal-300 mt-1 inline-block">
                                Llamar ahora &rarr;
                            </a>
                        </div>
                    </div>

                    {{-- Dirección --}}
                    <div class="flex items-start space-x-4">
                        <div class="bg-gray-800 p-3 rounded-lg text-teal-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-400">Dirección</p>
                            <p class="text-base text-white">{{ $settings->get('contact_address') ?? 'Masatepe, Masaya, Nicaragua.' }}</p>
                        </div>
                    </div>

                    {{-- Correo Electrónico --}}
                    <div class="flex items-start space-x-4">
                        <div class="bg-gray-800 p-3 rounded-lg text-teal-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-400">Correo Electrónico</p>
                            <a href="mailto:{{ $settings->get('contact_email') ?? 'info@florpochote.com' }}" class="text-base text-white hover:text-teal-400 transition-colors">
                                {{ $settings->get('contact_email') ?? 'info@florpochote.com' }}
                            </a>
                        </div>
                    </div>

                    {{-- Horarios --}}
                    <div class="flex items-start space-x-4">
                         <div class="bg-gray-800 p-3 rounded-lg text-teal-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-400">Horario de Atención</p>
                            <div class="text-base text-white space-y-1">
                                <p>{{ $settings->get('contact_hours') ?? 'Lunes a Domingo: 8:00 AM - 6:00 PM' }}</p>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="bg-gray-800 p-4 text-center">
                    <button @click="contactModalOpen = false" class="text-gray-400 hover:text-white text-sm font-medium transition-colors">
                        Cerrar Ventana
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>