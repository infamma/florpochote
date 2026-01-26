<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    /**
     * Muestra una lista de todas las galerías.
     */
    public function index(): View
    {
        // Obtenemos todas las galerías, las más recientes primero, y las paginamos.
        // Usamos with('images') para cargar la primera imagen de cada galería (eager loading).
        // Usamos withCount('images') para obtener el conteo de imágenes de forma eficiente.
        $galleries = Gallery::with('images')->withCount('images')->latest()->paginate(12);

        return view('web.galleries.index', compact('galleries'));
    }

    /**
     * Muestra una galería específica con todas sus imágenes.
     */
    public function show(Gallery $gallery): View
    {
        // Cargamos todas las imágenes asociadas a esta galería.
        $gallery->load('images');

        return view('web.galleries.show', compact('gallery'));
    }
}