<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ingrediente;

class IngredienteController extends Controller
{
    
    public function create()
    {
        return view('ingredientes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required'
        ], [
            'nombre.required' => 'El nombre es obligatorio'
        ]);

        Ingrediente::create($request->only(['nombre']));

        return redirect()->route('ingredientes.showAllIngredientes');
    }

    public function showAllIngredientes()
    {
        $ingredientes = Ingrediente::all();
        return view('ingredientes.showAllIngredientes', compact('ingredientes'));
    }

    
    public function showOneIngredientes(Ingrediente $ingrediente)
    {
        return view('ingredientes.showOneIngredientes', compact('ingrediente'));
    }

    public function edit(Ingrediente $ingrediente)
    {
        return view('ingredientes.edit', compact('ingrediente'));
    }

    public function update(Request $request, Ingrediente $ingrediente)
    {
        $request->validate([
            'nombre' => 'required'
        ], [
            'nombre.required' => 'El nombre es obligatorio'
        ]);

        $ingrediente->update($request->only(['nombre']));

        
        return redirect()->route('ingredientes.showAllIngredientes')
                         ->with('success', 'Ingrediente actualizado');
    }

    public function confirmDelete(Ingrediente $ingrediente)
    {
        return view('ingredientes.confirmDelete', compact('ingrediente'));
    }

    public function destroy(Ingrediente $ingrediente)
    {
        $ingrediente->delete();

        return redirect()
            ->route('ingredientes.showAllIngredientes')
            ->with('success', 'Ingrediente eliminado correctamente');
    }
}
