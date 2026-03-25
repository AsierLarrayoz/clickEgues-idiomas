<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\TextoLegal;
use App\Http\Controllers\Controller;

class TextosLegalesController extends Controller
{
    public function index()
    {
        $textos = TextoLegal::orderBy('created_at', 'desc')->get();
        $idiomas = ['es' => 'Castellano', 'eu' => 'Euskera'];

        return view('admin.textos-legales.index', compact('textos', 'idiomas'));
    }
    public function store(Request $request)
    {/*
        $validatedData = $request->validate([
            'slug' => 'required|unique:textos_legales',
            'titulo' => 'required|array',
            'contenido' => 'required|array',
        ]);

        $validatedData['is_active'] = $request->has('is_active');
        TextoLegal::create($validatedData);

        return redirect()->route('admin.configuracion.textos-legales.index')
            ->with('success', __('Texto legal creado correctamente.'));
            */
    }
    public function update(Request $request, $id)
    {
        $texto = TextoLegal::findOrFail($id);

        $validatedData = $request->validate([
            'titulo' => 'required|array',
            'contenido' => 'required|array',
        ]);

        $texto->titulo = $validatedData['titulo'];
        $texto->contenido = $validatedData['contenido'];
        $texto->is_active = $request->has('is_active');
        $texto->save();

        return redirect()->route('admin.configuracion.textos-legales.index')
            ->with('success', __('Texto legal actualizado correctamente.'));
    }
    public function destroy($id)
    {
        /*
        $texto = TextoLegal::findOrFail($id);
        $texto->delete();

        return redirect()->route('admin.configuracion.textos-legales.index')
            ->with('success', __('Texto legal eliminado correctamente.'));
        */
    }
    public function mostrarTextoLegal($slug)
    {
        $texto = \App\Models\TextoLegal::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('informacion.texto_legal', compact('texto'));
    }
}
