<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery; // Importar modelo
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB; // Importar DB
use Illuminate\Support\Facades\Storage; // Importar Storage

class PageController extends Controller
{
    /**
     * Muestra una lista de todas las páginas.
     */
    public function index()
    {
        $pages = Page::latest()->paginate(10);
        return view('admin.pages.index', compact('pages'));
    }

    /**
     * Muestra el formulario para crear una nueva página.
     */
    public function create()
    {
        $galleries = Gallery::select('id', 'name')->get();
        return view('admin.pages.create', compact('galleries'));
    }

    /**
     * Almacena una nueva página en la base de datos.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', Rule::unique('pages', 'slug')],
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:160',
            'blocks' => 'present|array',
        ]);

        $this->validateBlocks($request);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
            $count = Page::where('slug', $validated['slug'])->count();
            if ($count > 0) {
                $validated['slug'] = $validated['slug'] . '-' . ($count + 1);
            }
        }

        DB::beginTransaction();
        try {
            $page = Page::create($validated);

            $blocks = $this->processBlockUploads($request, 'blocks');

            if (!empty($blocks)) {
                foreach ($blocks as $blockData) {
                    $page->contentBlocks()->create([
                        'type' => $blockData['type'],
                        'content' => $blockData['content'],
                        'order' => $blockData['order'],
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('admin.pages.index')->with('success', 'Página creada con éxito.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Hubo un problema al crear la página: ' . $e->getMessage());
        }
    }

    /**
     * Muestra el formulario para editar una página existente.
     */
    public function edit(Page $page)
    {
        $page->load('contentBlocks');
        $galleries = Gallery::select('id', 'name')->get();
        return view('admin.pages.edit', compact('page', 'galleries'));
    }

    /**
     * Actualiza una página existente en la base de datos.
     */
    public function update(Request $request, Page $page)
    {
        $allowedTypes = [
            'heading', 'text', 'image', 'gallery', 'video', 
            'testimonial', 'cta', 'map',
            'carousel', 'image_text', 'separator', 'contact_form', 'newsletter'
        ];

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255', Rule::unique('pages')->ignore($page->id)],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:160'],
            'blocks' => ['nullable', 'array'],
            'blocks.*.type' => ['required', Rule::in($allowedTypes)],
            'blocks.*.order' => ['required', 'integer'],
            'blocks.*.content' => ['present', 'array'],
        ]);
        
        $this->validateBlocks($request);

        $processedBlocks = $this->processBlockUploads($request, 'blocks');

        DB::transaction(function () use ($page, $validated, $processedBlocks) {
            $page->update([
                'title' => $validated['title'],
                'slug' => Str::slug($validated['title']),
                'seo_title' => $validated['seo_title'],
                'seo_description' => $validated['seo_description'],
            ]);

            $page->contentBlocks()->delete();

            if (!empty($processedBlocks)) {
                foreach ($processedBlocks as $blockData) {
                    $page->contentBlocks()->create([
                        'type' => $blockData['type'],
                        'content' => $blockData['content'],
                        'order' => $blockData['order'],
                    ]);
                }
            }
        });

        return redirect()->route('admin.pages.edit', $page)->with('success', 'Página actualizada con éxito.');
    }

    /**
     * Elimina una página de la base de datos.
     */
    public function destroy(Page $page)
    {
        $page->delete();
        return redirect()->route('admin.pages.index')->with('success', 'Página eliminada con éxito.');
    }

    /**
     * Valida las reglas específicas para cada tipo de bloque.
     */
    private function validateBlocks(Request $request) 
    {
        $blockRules = [];
        
        foreach ($request->input('blocks', []) as $index => $block) {
            $type = $block['type'] ?? null;
            $prefix = "blocks.{$index}.content";

            switch ($type) {
                case 'heading':
                    $blockRules["{$prefix}.text"] = 'required|string';
                    $blockRules["{$prefix}.level"] = 'required|string';
                    break;
                case 'text':
                    $blockRules["{$prefix}.text"] = 'required|string';
                    break;
                case 'image':
                    // CAMBIO: 'string' en lugar de 'url' para permitir rutas relativas o vacíos
                    $blockRules["{$prefix}.url"] = 'nullable|string';
                    $blockRules["{$prefix}.image_upload"] = 'nullable|image|max:2048';
                    break;
                case 'gallery':
                case 'carousel':
                    $blockRules["{$prefix}.gallery_id"] = 'required|exists:galleries,id';
                    break;
                case 'video':
                    // CAMBIO: 'string' para ser menos estricto (la lógica extrae el ID)
                    $blockRules["{$prefix}.url"] = 'required|string';
                    break;
                case 'testimonial':
                    $blockRules["{$prefix}.text"] = 'required|string';
                    $blockRules["{$prefix}.author"] = 'required|string';
                    break;
                case 'cta':
                    $blockRules["{$prefix}.text"] = 'required|string';
                    // CAMBIO: 'string' en lugar de 'url' para permitir enlaces internos (e.j. /contacto)
                    $blockRules["{$prefix}.url"] = 'required|string';
                    break;
                case 'map':
                    $blockRules["{$prefix}.lat"] = 'required|numeric';
                    $blockRules["{$prefix}.lng"] = 'required|numeric';
                    break;
                case 'image_text':
                    $blockRules["{$prefix}.image"] = 'nullable|image|max:2048';
                    $blockRules["{$prefix}.image_url"] = 'nullable|string';
                    $blockRules["{$prefix}.text"] = 'nullable|string';
                    break;
                case 'separator':
                    $blockRules["{$prefix}.height"] = 'required|numeric';
                    break;
                case 'contact_form':
                case 'newsletter':
                    $blockRules["{$prefix}.title"] = 'nullable|string';
                    break;
            }
        }

        if (!empty($blockRules)) {
            $request->validate($blockRules);
        }
    }

    /**
     * Procesa las subidas de archivos para los bloques de contenido.
     */
    private function processBlockUploads(Request $request, string $key): array
    {
        $blocks = $request->input($key, []);
        $files = $request->file($key, []);

        foreach ($blocks as $index => &$block) {
            
            // CASO 1: Bloque 'image'
            if ($block['type'] === 'image') {
                if (isset($files[$index]['content']['image_upload'])) {
                    $file = $files[$index]['content']['image_upload'];
                    $path = $file->store('page_images', 'public');
                    $block['content']['url'] = Storage::url($path);
                }
                unset($block['content']['image_upload']);
            }

            // CASO 2: Bloque 'image_text'
            if ($block['type'] === 'image_text') {
                if (isset($files[$index]['content']['image'])) {
                    $file = $files[$index]['content']['image'];
                    $path = $file->store('page_images', 'public');
                    $block['content']['image_url'] = Storage::url($path); // <-- Se guarda aqui
                }
                unset($block['content']['image']);
            }
        }

        return $blocks;
    }
}