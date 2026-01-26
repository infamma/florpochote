<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display the specified resource.
     */
    public function show(Page $page)
    {
        // Carga la página con sus bloques de contenido ordenados
        $page->load(['contentBlocks' => function ($query) {
            $query->orderBy('order', 'asc');
        }]);

        return view('web.page', compact('page'));
    }
}