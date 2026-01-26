<x-mail::message>
# Nueva Solicitud de Reserva Recibida

Se ha recibido una nueva solicitud de reserva a través del sitio web.

---

### **Datos del Cliente**
- **Nombre:** {{ $reservation->customer_name }}
- **Teléfono:** {{ $reservation->customer_phone }}
- **Correo Electrónico:** {{ $reservation->customer_email }}

---

### **Detalles de la Reserva**
- **Tipo de Servicio:** {{ ucfirst(str_replace('_', ' ', $reservation->service_type)) }}
- **Fecha de Reserva:** {{ $reservation->reservation_date ? $reservation->reservation_date->format('d/m/Y') : 'No especificada' }}
- **Hora de Llegada Estimada:** {{ $reservation->estimated_arrival_time ?? 'No especificada' }}
- **Número de Personas:** {{ $reservation->number_of_people ?? 'No especificado' }}

@if ($reservation->details && count($reservation->details) > 0)
---

### **Detalles Específicos del Servicio**
@php
    // Mapea las claves en inglés a etiquetas en español
    $labels = [
        'cabin_type' => 'Tipo de cabaña',
        'cabin_quantity' => 'Cantidad de cabañas',
        'check_in_date' => 'Fecha de entrada',
        'check_out_date' => 'Fecha de salida',
        'adults' => 'Adultos',
        'children' => 'Niños',
        'pet' => 'Mascota',
        'tour_type' => 'Tipo de tour',
        'tour_date' => 'Fecha del tour',
        'tour_time' => 'Hora del tour',
        'service' => 'Servicio',
        'notes' => 'Notas',
        'Number of adults' => 'Numero de adultos',
        'Cabin observations' => 'Observaciones de la cabaña',
        // Agrega aquí más traducciones según tus claves
    ];
@endphp

@if(is_array($reservation->details) && count($reservation->details))
<ul>
    @foreach($reservation->details as $key => $value)
        <li>
            <strong>{{ $labels[$key] ?? ucfirst(str_replace('_', ' ', $key)) }}:</strong>
            @if(is_array($value))
                {{ implode(', ', $value) }}
            @else
                {{ $value !== '' ? $value : 'No especificado' }}
            @endif
        </li>
    @endforeach
</ul>
@else
<p>No hay detalles adicionales.</p>
@endif
@endif

@if ($reservation->customer_comments)
---

### **Comentarios del Cliente**
{{ $reservation->customer_comments }}
@endif


Gracias,<br>
Flor de pochote
</x-mail::message>
