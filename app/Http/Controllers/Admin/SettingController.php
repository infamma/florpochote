<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Muestra la página de ajustes.
     */
    public function index()
    {
        // Obtenemos todos los ajustes y los convertimos a una colección clave-valor
        $settings = Setting::all()->pluck('value', 'key');
        
        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Actualiza los ajustes en la base de datos.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'hero_image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            // 1. NUEVA VALIDACIÓN PARA EL PDF
            'restaurant_menu' => 'nullable|mimes:pdf|max:10240', // Max 10MB
        ]);

        // Procesa la subida de la imagen del hero
        if ($request->hasFile('hero_image')) {
            $this->uploadFile($request, 'hero_image', 'site');
        }

        // 2. PROCESA LA SUBIDA DEL MENÚ PDF
        if ($request->hasFile('restaurant_menu')) {
            $this->uploadFile($request, 'restaurant_menu', 'documents');
        }

        // 3. PROCESAR OTROS CAMPOS DE TEXTO (NUEVO)
        // Excluimos _token, _method y los archivos ya procesados manualmente
        $inputs = $request->except(['_token', '_method', 'hero_image', 'restaurant_menu']);

        foreach ($inputs as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return back()->with('success', 'Ajustes guardados con éxito.');
    }

    /**
     * Helper para subir archivos y limpiar anteriores
     */
    private function uploadFile(Request $request, string $key, string $folder)
    {
        $currentSetting = Setting::where('key', $key)->first();
        $path = $request->file($key)->store($folder, 'public');

        Setting::updateOrCreate(
            ['key' => $key],
            ['value' => $path]
        );

        if ($currentSetting && $currentSetting->value) {
            Storage::disk('public')->delete($currentSetting->value);
        }
    }
}
