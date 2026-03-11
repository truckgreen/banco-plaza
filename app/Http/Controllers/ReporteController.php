<?php

namespace App\Http\Controllers;

use App\Models\Reporte;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReporteController extends Controller
{
    // 👷‍♂️ Ambos roles pueden ver la lista
    public function index()
    {
        $reportes = Reporte::all();
        return view('reportes.index', compact('reportes'));
    }

    // 👷‍♂️ Ambos roles pueden ver el formulario de creación
    public function create()
    {
        return view('reportes.create');
    }

    // 👷‍♂️ Ambos roles pueden guardar nuevos reportes
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cliente' => 'required|string|max:255',
            'monto' => 'required|numeric|min:0',
            'tipo_transaccion' => 'required|in:Deposito,Retiro',
        ]);

        Reporte::create($validated);

        return redirect()->route('reportes.index')->with('success', 'Reporte creado correctamente.');
    }

    // 👮‍♂️ SOLO SUPERVISOR: Ver formulario de edición
    public function edit(Reporte $reporte)
    {
        Gate::authorize('admin-action'); // Bloquea al trabajador
        return view('reportes.edit', compact('reporte'));
    }

    // 👮‍♂️ SOLO SUPERVISOR: Actualizar datos
    public function update(Request $request, Reporte $reporte)
    {
        Gate::authorize('admin-action'); // Bloquea al trabajador

        $validated = $request->validate([
            'cliente' => 'required|string|max:255',
            'monto' => 'required|numeric|min:0',
            'tipo_transaccion' => 'required|in:Deposito,Retiro',
        ]);

        $reporte->update($validated);

        return redirect()->route('reportes.index')->with('success', 'Reporte actualizado por el supervisor.');
    }

    // 👮‍♂️ SOLO SUPERVISOR: Eliminar reporte
    public function destroy(Reporte $reporte)
    {
        Gate::authorize('admin-action'); // Bloquea al trabajador
        $reporte->delete();

        return redirect()->route('reportes.index')->with('success', 'Reporte eliminado correctamente.');
    }
}
