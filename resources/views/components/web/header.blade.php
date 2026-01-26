<header x-data="{ open: false }" class="bg-gray-900/80 backdrop-blur-sm sticky top-0 z-40">
    <nav class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center">
                {{-- Logo --}}
                <a href="{{ url('/') }}" class="flex-shrink-0">
                    <x-application-logo class="h-14 w-auto" />
                </a>

                {{-- Menú para Escritorio --}}
                <div class="hidden md:ml-6 md:flex md:space-x-4">
                    <x-web.nav-link :href="route('home')" :active="request()->routeIs('home')">
                        Inicio
                    </x-web.nav-link>
                    <x-web.nav-link :href="route('galleries.index')" :active="request()->routeIs('galleries.*')">
                        Galerías
                    </x-web.nav-link>
                    
                    {{-- Bucle para páginas dinámicas --}}
                    @if(isset($pages))
                        @foreach ($pages as $page)
                            <x-web.nav-link :href="route('page.show', $page->slug)" :active="request()->url() == route('page.show', $page->slug)">
                                {{ $page->title }}
                            </x-web.nav-link>
                        @endforeach
                    @endif
                </div>
            </div>

            {{-- Botón de Login/Admin y Menú Hamburguesa --}}
            <div class="flex items-center">
                <div class="hidden md:block">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="text-sm text-gray-300 hover:text-white">Panel Admin</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm text-gray-300 hover:text-white">Iniciar Sesión</a>
                    @endauth
                </div>

                {{-- Botón Hamburguesa --}}
                <div class="md:hidden ml-4 flex items-center">
                    <button @click="open = !open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white hover:bg-gray-700 focus:outline-none focus:bg-gray-700 focus:text-white">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Menú para Móvil --}}
        <div :class="{'block': open, 'hidden': !open}" class="hidden md:hidden pb-4">
            <div class="space-y-1">
                <x-web.nav-link :href="route('home')" :active="request()->routeIs('home')">
                    Inicio
                </x-web.nav-link>
                <x-web.nav-link :href="route('galleries.index')" :active="request()->routeIs('galleries.*')">
                    Galerías
                </x-web.nav-link>

                {{-- Bucle para páginas dinámicas en móvil --}}
                @if(isset($pages))
                    @foreach ($pages as $page)
                        <x-web.nav-link :href="route('page.show', $page->slug)" :active="request()->url() == route('page.show', $page->slug)">
                            {{ $page->title }}
                        </x-web.nav-link>
                    @endforeach
                @endif
            </div>
            <div class="pt-4 pb-1 border-t border-gray-700">
                 @auth
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-400 hover:text-white hover:bg-gray-700">Panel Admin</a>
                @else
                    <a href="{{ route('login') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-400 hover:text-white hover:bg-gray-700">Iniciar Sesión</a>
                @endauth
            </div>
        </div>
    </nav>
</header>