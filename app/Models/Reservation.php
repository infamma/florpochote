<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'customer_phone',
        'customer_email',
        'service_type',
        'reservation_date',
        'estimated_arrival_time',
        'number_of_people',
        'details',
        'status',
        'customer_comments',
    ];

    protected $casts = [
        'details' => 'array', // ¡Muy importante! Laravel casteará el JSON a un array automáticamente
        'reservation_date' => 'datetime', // <-- AÑADE ESTA LÍNEA
    ];
}
