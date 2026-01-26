@props([
    // El número de teléfono en formato internacional, sin +, espacios ni guiones.
    'phone' => '50558368701', 
    // Mensaje predeterminado que aparecerá en el chat del usuario.
    'message' => '¡Hola! Me gustaría recibir más información sobre Flor de Pochote.'
])

@php
    // Codificamos el mensaje para que sea seguro en una URL.
    $whatsappUrl = 'https://wa.me/' . $phone . '?text=' . urlencode($message);
@endphp

<a href="{{ $whatsappUrl }}"
   target="_blank"
   rel="noopener noreferrer"
   class="fixed bottom-6 right-6 z-50 bg-[#25D366] text-white rounded-full p-3 shadow-lg transition-transform duration-300 ease-in-out hover:scale-110 hover:bg-[#128C7E]"
   aria-label="Contactar por WhatsApp">
    
    {{-- Icono de WhatsApp - AHORA COMO IMAGEN PNG --}}
    <img src="{{ asset('images/whatsapp-icon-white.png') }}" alt="WhatsApp" class="h-8 w-8">

</a>