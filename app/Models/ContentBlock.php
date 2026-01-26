<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute; // <-- AÑADE ESTA LÍNEA
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentBlock extends Model
{
    use HasFactory;

    /**
     * Los atributos que se pueden asignar masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'page_id',
        'type',
        'content',
        'order',
    ];

    /**
     * Los atributos que deben ser convertidos a tipos nativos.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'content' => 'array', // Laravel convertirá automáticamente el JSON a un array y viceversa
    ];

    /**
     * Define la relación inversa "pertenece a" con el modelo Page.
     */
    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    /**
     * NUEVO: Accesor para obtener la URL incrustable del video.
     * Esto nos permite usar $block->embed_url en las vistas.
     */
    protected function embedUrl(): Attribute
    {
        return Attribute::make(
            get: function ($value, $attributes) {
                // Asegurarnos de que el bloque es de tipo 'video' y tiene contenido
                if ($attributes['type'] !== 'video' || empty($attributes['content'])) {
                    return null;
                }

                // Laravel decodifica el JSON automáticamente
                $content = json_decode($attributes['content'], true);
                $url = $content['url'] ?? null;

                if (!$url) {
                    return null;
                }

                // Lógica para YouTube
                if (str_contains($url, 'youtube.com') || str_contains($url, 'youtu.be')) {
                    preg_match('/(v=|embed\/|youtu\.be\/)([a-zA-Z0-9_-]+)/', $url, $matches);
                    return isset($matches[2]) ? 'https://www.youtube.com/embed/' . $matches[2] : null;
                }

                // Lógica para Vimeo
                if (str_contains($url, 'vimeo.com')) {
                    preg_match('/(video\/|vimeo\.com\/)([0-9]+)/', $url, $matches);
                    return isset($matches[2]) ? 'https://player.vimeo.com/video/' . $matches[2] : null;
                }

                return null;
            }
        );
    }
}
