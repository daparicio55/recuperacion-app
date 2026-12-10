<?php

namespace App\Http\Controllers;

use App\Models\Etiqueta;
use Illuminate\Http\Request;

class EtiquetaController extends Controller
{
    public function index()
    {
        $etiquetas = Etiqueta::get();
        return view('etiquetas.index',compact('etiquetas'));
    }

    public function create()
    {
        return view('etiquetas.create');
    }

    public function store(Request $request)
    {
        $etiqueta = new Etiqueta();
        $etiqueta->nombre = $request->nombre;
        $etiqueta->descripcion = $request->descripcion;
        $etiqueta->save();
        return redirect()->route('etiquetas.index')->with('success','Etiqueta guardada correctamente');
    }

    public function edit($id)
    {
        $etiqueta = Etiqueta::find($id);
        return view('etiquetas.edit',compact('etiqueta'));
    }

    public function update(Request $request,$id)
    {
        $etiqueta = Etiqueta::find($id);
        $etiqueta->nombre = $request->nombre;
        $etiqueta->descripcion = $request->descripcion;
        $etiqueta->update();
        return redirect()->route('etiquetas.index')->with('success','Etiqueta actualizada correctamente');
    }

    public function show($id)
    {

    }

    public function destroy($id)
    {
        $etiqueta = Etiqueta::find($id);
        $etiqueta->delete();
        return redirect()->route('etiquetas.index')->with('success','Etiqueta eliminada correctamente');
    }
}
