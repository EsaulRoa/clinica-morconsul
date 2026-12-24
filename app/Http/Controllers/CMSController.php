<?php

namespace App\Http\Controllers;

use App\Models\CmsPagina;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class CMSController extends Controller
{
    public function index()
    {
        $this->authorize('cms.index');
        $paginas = CmsPagina::with('user')->paginate(10);
        return view('cms.index', compact('paginas'));
    }

    public function create()
    {
        $this->authorize('cms.index');
        return view('cms.create');
    }

    public function store(Request $request)
    {
        $this->authorize('cms.index');
        $request->validate([
            'titulo' => 'required|string|max:200',
            'contenido' => 'required',
            'estado' => 'required|in:BORRADOR,PUBLICADO,OCULTO',
        ]);

        CmsPagina::create([
            'titulo' => $request->titulo,
            'slug' => Str::slug($request->titulo),
            'contenido' => $request->contenido,
            'estado' => $request->estado,
            'usuario_id' => Auth::id(),
            'meta_datos' => $request->meta_datos,
        ]);

        return redirect()->route('cms.index')->with('success', 'Página creada correctamente.');
    }

    public function edit(CmsPagina $cm) // 'cm' because the route parameter will be 'cm' by default if I use resource shortened or I'll name it cmspagina
    {
        $this->authorize('cms.index');
        return view('cms.edit', ['pagina' => $cm]);
    }

    public function update(Request $request, CmsPagina $cm)
    {
        $this->authorize('cms.index');
        $request->validate([
            'titulo' => 'required|string|max:200',
            'contenido' => 'required',
            'estado' => 'required|in:BORRADOR,PUBLICADO,OCULTO',
        ]);

        $cm->update([
            'titulo' => $request->titulo,
            'slug' => Str::slug($request->titulo),
            'contenido' => $request->contenido,
            'estado' => $request->estado,
            'meta_datos' => $request->meta_datos,
        ]);

        return redirect()->route('cms.index')->with('success', 'Página actualizada correctamente.');
    }

    public function destroy(CmsPagina $cm)
    {
        $this->authorize('cms.index');
        $cm->delete();
        return redirect()->route('cms.index')->with('success', 'Página eliminada correctamente.');
    }

    public function showPublic($slug)
    {
        $pagina = CmsPagina::where('slug', $slug)
            ->where('estado', 'PUBLICADO')
            ->firstOrFail();

        $config = [
            'nombre' => \App\Models\Configuracion::get('empresa_nombre', 'Clínica Morconsul'),
            'logo' => \App\Models\Configuracion::get('logo_path'),
            'telefono' => \App\Models\Configuracion::get('empresa_telefono'),
            'email' => \App\Models\Configuracion::get('empresa_email'),
            'direccion' => \App\Models\Configuracion::get('empresa_direccion'),
            'ruc' => \App\Models\Configuracion::get('empresa_ruc'),
            'facebook' => \App\Models\Configuracion::get('empresa_facebook'),
            'instagram' => \App\Models\Configuracion::get('empresa_instagram'),
            'tiktok' => \App\Models\Configuracion::get('empresa_tiktok'),
            'whatsapp' => \App\Models\Configuracion::get('empresa_whatsapp'),
        ];

        return view('cms.show', compact('pagina', 'config'));
    }
}
