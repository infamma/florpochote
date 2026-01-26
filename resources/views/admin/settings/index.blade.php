<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Ajustes Generales
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="space-y-6">
                            {{-- Campo para la Imagen del Hero --}}
                            <div>
                                <label for="hero_image" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Imagen de Portada (Hero)</label>
                                <div class="mt-2">
                                    {{-- Vista previa de la imagen actual --}}
                                    @if ($settings->get('hero_image'))
                                        <div class="mb-4">
                                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">Imagen actual:</p>
                                            <img src="{{ asset('storage/' . $settings->get('hero_image')) }}" alt="Imagen de portada actual" class="rounded-md max-h-48">
                                        </div>
                                    @endif

                                    <input type="file" name="hero_image" id="hero_image" class="block w-full text-sm text-gray-500
                                        file:mr-4 file:py-2 file:px-4
                                        file:rounded-full file:border-0
                                        file:text-sm file:font-semibold
                                        file:bg-teal-50 file:text-teal-700
                                        hover:file:bg-teal-100
                                        dark:file:bg-gray-700 dark:file:text-gray-300 dark:hover:file:bg-gray-600
                                    ">
                                </div>
                                @error('hero_image')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Sube una imagen para la sección principal de la página de inicio. Recomendado: 1920x1080px.</p>
                            </div>

                            {{-- NUEVO CAMPO: MENÚ DEL RESTAURANTE (PDF) --}}
                            <div class="pt-6 border-t border-gray-200 dark:border-gray-700">
                                <label for="restaurant_menu" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Menú del Restaurante (PDF)</label>
                                <div class="mt-2">
                                    @if ($settings->get('restaurant_menu'))
                                        <div class="mb-4 flex items-center space-x-2">
                                            <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                            <a href="{{ asset('storage/' . $settings->get('restaurant_menu')) }}" target="_blank" class="text-sm text-teal-600 hover:underline font-medium">
                                                Ver Menú Actual
                                            </a>
                                        </div>
                                    @endif

                                    <input type="file" name="restaurant_menu" id="restaurant_menu" accept="application/pdf" class="block w-full text-sm text-gray-500
                                        file:mr-4 file:py-2 file:px-4
                                        file:rounded-full file:border-0
                                        file:text-sm file:font-semibold
                                        file:bg-red-50 file:text-red-700
                                        hover:file:bg-red-100
                                        dark:file:bg-gray-700 dark:file:text-gray-300 dark:hover:file:bg-gray-600
                                    ">
                                </div>
                                @error('restaurant_menu')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Sube el menú en formato PDF. Máx 10MB.</p>
                            </div>

                            {{-- SECCIÓN: INFORMACIÓN DE CONTACTO --}}
                            <div class="pt-6 border-t border-gray-200 dark:border-gray-700">
                                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Información de Contacto</h3>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    {{-- Teléfono --}}
                                    <div>
                                        <label for="contact_phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Teléfono</label>
                                        <input type="text" name="contact_phone" id="contact_phone" value="{{ $settings->get('contact_phone') }}" 
                                            class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 sm:text-sm"
                                            placeholder="+505 8888 8888">
                                    </div>

                                    {{-- Email --}}
                                    <div>
                                        <label for="contact_email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Correo Electrónico</label>
                                        <input type="email" name="contact_email" id="contact_email" value="{{ $settings->get('contact_email') }}" 
                                            class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 sm:text-sm"
                                            placeholder="info@florpochote.com">
                                    </div>

                                    {{-- Horario --}}
                                    <div class="md:col-span-2">
                                        <label for="contact_hours" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Horario de Atención</label>
                                        <input type="text" name="contact_hours" id="contact_hours" value="{{ $settings->get('contact_hours') }}" 
                                            class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 sm:text-sm"
                                            placeholder="Lunes a Domingo: 8:00 AM - 6:00 PM">
                                    </div>

                                    {{-- Dirección --}}
                                    <div class="md:col-span-2">
                                        <label for="contact_address" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Dirección Física</label>
                                        <textarea name="contact_address" id="contact_address" rows="2" 
                                            class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 sm:text-sm">{{ $settings->get('contact_address') }}</textarea>
                                    </div>
                                </div>
                            </div>

                            {{-- SECCIÓN: REDES SOCIALES --}}
                            <div class="pt-6 border-t border-gray-200 dark:border-gray-700">
                                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Redes Sociales (URLs Completas)</h3>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label for="social_facebook" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Facebook</label>
                                        <input type="url" name="social_facebook" id="social_facebook" value="{{ $settings->get('social_facebook') }}" 
                                            class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 sm:text-sm"
                                            placeholder="https://facebook.com/...">
                                    </div>

                                    <div>
                                        <label for="social_instagram" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Instagram</label>
                                        <input type="url" name="social_instagram" id="social_instagram" value="{{ $settings->get('social_instagram') }}" 
                                            class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 sm:text-sm"
                                            placeholder="https://instagram.com/...">
                                    </div>
                                    
                                     <div>
                                        <label for="social_whatsapp" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Whatsapp (Enlace directo)</label>
                                        <input type="url" name="social_whatsapp" id="social_whatsapp" value="{{ $settings->get('social_whatsapp') }}" 
                                            class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 sm:text-sm"
                                            placeholder="https://wa.me/505...">
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="mt-8 border-t border-gray-200 dark:border-gray-700 pt-5">
                            <div class="flex justify-end">
                                <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-teal-600 hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500">
                                    Guardar Cambios
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-admin-layout>