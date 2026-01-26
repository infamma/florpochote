<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage; // <-- 1. Importar Storage

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::latest()->paginate(15); // Obtenemos los posts paginados

        return view('admin.posts.index', compact('posts')); // Pasamos los posts a la vista
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'required|string|max:500',
            'body' => 'required|string',
            'status' => 'required|in:DRAFT,PUBLISHED',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048', // <-- 2. Añadir validación para la imagen
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            // 3. Guardar la imagen y obtener su ruta
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        Post::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']),
            'excerpt' => $validated['excerpt'],
            'body' => $validated['body'],
            'status' => $validated['status'],
            'image_path' => $imagePath, // <-- 4. Guardar la ruta en la base de datos
            'published_at' => $validated['status'] === 'PUBLISHED' ? now() : null,
        ]);

        return redirect()->route('admin.posts.index')->with('success', 'Post creado con éxito.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //
    }

    /**
     * Muestra el formulario para editar el recurso especificado.
     */
    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'required|string|max:500',
            'body' => 'required|string',
            'status' => 'required|in:DRAFT,PUBLISHED',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048', // <-- 5. Añadir validación para la imagen
        ]);

        $dataToUpdate = [
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']),
            'excerpt' => $validated['excerpt'],
            'body' => $validated['body'],
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'PUBLISHED' && is_null($post->published_at) ? now() : $post->published_at,
        ];

        // 6. Lógica para actualizar la imagen
        if ($request->hasFile('image')) {
            // Eliminar la imagen anterior si existe
            if ($post->image_path) {
                Storage::disk('public')->delete($post->image_path);
            }
            // Subir la nueva imagen y guardar la ruta
            $dataToUpdate['image_path'] = $request->file('image')->store('posts', 'public');
        }

        $post->update($dataToUpdate);

        return redirect()->route('admin.posts.index')->with('success', 'Post actualizado con éxito.');
    }

    /**
     * Elimina el recurso especificado de la base de datos.
     */
    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('admin.posts.index')->with('warning', 'Post eliminado permanentemente.');
    }
}
