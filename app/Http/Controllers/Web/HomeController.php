<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Setting;
use App\Models\Service; // <-- 1. IMPORTAR EL MODELO SERVICE
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Muestra la página de inicio del sitio web.
     */
    public function __invoke(Request $request): View
    {
        $latestPosts = Post::where('status', 'PUBLISHED')
            ->with('image') // <--- IMPORTANTE
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        // Obtenemos los ajustes del sitio
        $settings = Setting::all()->pluck('value', 'key');

        // Obtenemos los servicios que son visibles, ordenados por el campo 'order'
        $services = Service::where('is_visible', true)
            ->orderBy('order', 'asc')
            ->get();

        // Pasamos los posts, los ajustes y los servicios a la vista
        return view('web.home', compact('latestPosts', 'settings', 'services'));
    }
}
