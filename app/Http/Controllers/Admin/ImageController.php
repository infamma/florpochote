<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImageController extends Controller
{
    public function store(Request $request, Gallery $gallery)
    {
        $request->validate([
            'images' => 'required|array',
            'images.*' => 'required|image|mimes:jpeg,jpg,png,webp|max:2048', // 2MB por imagen
        ]);

        foreach ($request->file('images') as $file) {
            // 1. Guardar el archivo en el disco
            // El segundo argumento 'public' usa el disco definido en config/filesystems.php
            // La carpeta 'galleries' se creará dentro de 'storage/app/public'
            $path = $file->store('galleries', 'public');

            // 2. Crear el registro en la base de datos usando la relación
            $gallery->images()->create([
                'path' => $path,
                'alt_text' => 'Imagen de la galería ' . $gallery->name, // Texto alternativo por defecto
            ]);
        }

        return back()->with('success', 'Imágenes subidas con éxito.');
    }

    public function destroy(Image $image)
    {
        // 1. Eliminar el archivo físico del almacenamiento
        // Usamos el disco 'public' para asegurarnos de que la ruta es correcta.
        Storage::disk('public')->delete($image->path);

        // 2. Eliminar el registro de la base de datos
        $image->delete();

        // 3. Redirigir de vuelta con un mensaje de éxito
        return back()->with('success', 'Imagen eliminada con éxito.');
    }
}
