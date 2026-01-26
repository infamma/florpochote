<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    /**
     * Muestra una lista de los servicios.
     */
    public function index()
    {
        $services = Service::orderBy('order', 'asc')->get();
        return view('admin.services.index', compact('services'));
    }

    /**
     * Muestra el formulario para crear un nuevo servicio.
     */
    public function create()
    {
        return view('admin.services.create');
    }

    /**
     * Almacena un nuevo servicio en la base de datos.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,jpg,png,webp|max:2048',
            'order' => 'nullable|integer',
            'is_visible' => 'nullable|boolean',
        ]);

        $path = $request->file('image')->store('services', 'public');

        Service::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'image_path' => $path,
            'order' => $validated['order'] ?? 0,
            'is_visible' => $request->has('is_visible'),
        ]);

        return redirect()->route('admin.services.index')->with('success', 'Servicio creado con éxito.');
    }

    /**
     * Muestra el formulario para editar un servicio existente.
     */
    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    /**
     * Actualiza un servicio específico en la base de datos.
     */
    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'order' => 'nullable|integer',
            'is_visible' => 'nullable|boolean',
        ]);

        $data = [
            'title' => $validated['title'],
            'description' => $validated['description'],
            'order' => $validated['order'] ?? 0,
            'is_visible' => $request->has('is_visible'),
        ];

        if ($request->hasFile('image')) {
            // Eliminar la imagen anterior
            Storage::disk('public')->delete($service->image_path);
            // Guardar la nueva imagen
            $data['image_path'] = $request->file('image')->store('services', 'public');
        }

        $service->update($data);

        return redirect()->route('admin.services.index')->with('success', 'Servicio actualizado con éxito.');
    }

    /**
     * Elimina un servicio de la base de datos.
     */
    public function destroy(Service $service)
    {
        // Eliminar la imagen asociada
        Storage::disk('public')->delete($service->image_path);
        
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Servicio eliminado con éxito.');
    }
}
