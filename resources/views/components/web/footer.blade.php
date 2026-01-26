<footer class="bg-gray-900 border-t border-gray-800 text-gray-400">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-16">
        {{-- Grid principal: 1/3 para el logo, 2/3 para el resto --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 items-start">
            
            {{-- Columna 1: SOLO EL LOGO (ocupa 1 de 3 columnas) --}}
            <div class="lg:col-span-1 flex justify-center lg:justify-start">
                <a href="{{ url('/') }}">
                    {{-- CAMBIO: El logo ahora ocupa todo el ancho de su contenedor --}}
                    <x-application-logo class="w-full h-auto max-w-xs mx-auto lg:max-w-none lg:mx-0" />
                </a>
            </div>

            {{-- Contenedor para TODO el resto del contenido (ocupa 2 de 3 columnas) --}}
            <div class="lg:col-span-2 space-y-8">
                {{-- Título y Descripción --}}
                <div class="space-y-4">
                    <h2 class="font-bold text-3xl text-white">Flor de Pochote</h2>
                    <p class="text-base max-w-lg">
                        Un rinconcito encantador en Masatepe. Disfruta de la tranquilidad, la naturaleza y experiencias inolvidables.
                    </p>
                </div>

                {{-- Enlaces, Contacto y Redes --}}
                <div class="grid grid-cols-2 md:grid-cols-3 gap-8">
                    {{-- Columna de Navegación --}}
                    <div>
                        <h3 class="text-sm font-semibold text-gray-300 tracking-wider uppercase">Navegación</h3>
                        <ul class="mt-4 space-y-3">
                            <li><a href="{{ url('/') }}" class="text-sm hover:text-white transition-colors">Inicio</a></li>
                            <li><a href="#" class="text-sm hover:text-white transition-colors">Sobre Nosotros</a></li>
                            <li><a href="{{ route('galleries.index') }}" class="text-sm hover:text-white transition-colors">Galerías</a></li>
                            <li><a href="#" class="text-sm hover:text-white transition-colors">Blog</a></li>
                            <li><a href="#" class="text-sm hover:text-white transition-colors">Contacto</a></li>
                        </ul>
                    </div>

                    {{-- Columna de Contacto --}}
                    <div>
                        <h3 class="text-sm font-semibold text-gray-300 tracking-wider uppercase">Contacto</h3>
                        <ul class="mt-4 space-y-3">
                            <li class="flex items-start">
                                <span class="text-teal-400 mr-2 mt-1 flex-shrink-0">&#9906;</span>
                                <span class="text-sm">{{ $settings->get('contact_address') ?? 'Masatepe, Masaya, Nicaragua' }}</span>
                            </li>
                            <li class="flex items-center">
                                <span class="text-teal-400 mr-2 flex-shrink-0">&#9993;</span>
                                <a href="mailto:{{ $settings->get('contact_email') ?? 'contacto@flordepochote.com' }}" class="text-sm hover:text-white transition-colors">
                                    {{ $settings->get('contact_email') ?? 'contacto@flordepochote.com' }}
                                </a>
                            </li>
                            @if($settings->get('contact_phone'))
                            <li class="flex items-center">
                                <span class="text-teal-400 mr-2 flex-shrink-0">&#9742;</span>
                                <a href="tel:{{ str_replace(' ', '', $settings->get('contact_phone')) }}" class="text-sm hover:text-white transition-colors">
                                    {{ $settings->get('contact_phone') }}
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>

                    {{-- Columna de Redes Sociales --}}
                    <div>
                        <h3 class="text-sm font-semibold text-gray-300 tracking-wider uppercase">Síguenos</h3>
                        <div class="flex mt-4 space-x-4">
                            @if($settings->get('social_facebook'))
                            <a href="{{ $settings->get('social_facebook') }}" target="_blank" class="hover:text-white transition-colors">
                                <span class="sr-only">Facebook</span>
                                <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" /></svg>
                            </a>
                            @endif
                            
                            @if($settings->get('social_instagram'))
                            <a href="{{ $settings->get('social_instagram') }}" target="_blank" class="hover:text-white transition-colors">
                                <span class="sr-only">Instagram</span>
                                <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 012.153 2.153c.247.636.416 1.363.465 2.427.048 1.024.06 1.378.06 3.808s-.012 2.784-.06 3.808c-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-2.153 2.153c-.636.247-1.363.416-2.427.465-1.024.048-1.378.06-3.808.06s-2.784-.013-3.808-.06c-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-2.153-2.153c-.247-.636-.416-1.363-.465-2.427-.048-1.024-.06-1.378-.06-3.808s.012-2.784.06-3.808c.049-1.064.218 1.791.465 2.427a4.902 4.902 0 012.153-2.153c.636-.247 1.363.416 2.427.465C9.53 2.013 9.884 2 12.315 2zM12 7a5 5 0 100 10 5 5 0 000-10zm0 8a3 3 0 110-6 3 3 0 010 6zm5.25-9.75a1.25 1.25 0 100-2.5 1.25 1.25 0 000 2.5z" clip-rule="evenodd" /></svg>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Barra inferior con Copyright y Créditos --}}
        <div class="mt-16 pt-8 border-t border-gray-800 flex flex-col sm:flex-row justify-between items-center">
            <p class="text-sm text-center sm:text-left">
                &copy; {{ date('Y') }} Flor de Pochote. Todos los derechos reservados.
            </p>
            <p class="text-xs mt-4 sm:mt-0">
                Desarrollado por: <a href="https://www.linkedin.com/in/henry-tapia/" target="_blank" rel="noopener noreferrer" class="hover:text-white font-semibold">Ing. Henry Tapia</a>
            </p>
        </div>
    </div>
</footer>