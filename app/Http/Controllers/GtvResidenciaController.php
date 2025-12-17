<?php

namespace App\Http\Controllers;

use App\Models\GtvResidencia;
use Illuminate\Http\Request;

class GtvResidenciaController extends Controller
{
    /**
     * Mostrar listado de residencias.
     */
    public function index()
    {
        $residencias = GtvResidencia::all();
        return view('gtv_residencias.index', compact('residencias'));
    }

    /**
     * Formulario para crear una residencia.
     */
    public function create()
    {
        return view('gtv_residencias.create');
    }

    /**
     * Guardar una residencia.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_de_control'          => 'required|string|max:15',
            'periodo'                => 'required|string|max:50',
            'proyecto'               => 'required|string|max:255',
            'opcion'                 => 'required|string|max:50',
            'num_residentes'         => 'required|integer|min:1',

            'nombre_empresa'         => 'required|string|max:150',
            'giro'                   => 'required|string|max:100',
            'rfc'                    => 'required|string|max:15',
            'domicilio_dependencia'  => 'required|string|max:255',
            'colonia_dependencia'    => 'required|string|max:100',
            'cp_dependencia'         => 'required|string|max:10',
            'fax_dependencia'        => 'nullable|string|max:15',
            'tel_dependencia'        => 'required|string|max:15',

            'mision'                 => 'nullable|string',
            'titular'                => 'required|string|max:150',
            'puesto_titular'         => 'required|string|max:100',
        ]);

        GtvResidencia::create($validated);

        return redirect()->route('gtv_residencias.index')
            ->with('success', 'Residencia registrada correctamente.');
    }

    /**
     * Mostrar detalles de una residencia.
     */
    public function show($id)
    {
        $residencia = GtvResidencia::findOrFail($id);
        return view('gtv_residencias.show', compact('residencia'));
    }

    /**
     * Formulario para editar.
     */
    public function edit($id)
    {
        $residencia = GtvResidencia::findOrFail($id);
        return view('gtv_residencias.edit', compact('residencia'));
    }

    /**
     * Actualizar en BD.
     */
    public function update(Request $request, $id)
    {
        $residencia = GtvResidencia::findOrFail($id);

        $validated = $request->validate([
            'no_de_control'          => 'required|string|max:15',
            'periodo'                => 'required|string|max:50',
            'proyecto'               => 'required|string|max:255',
            'opcion'                 => 'required|string|max:50',
            'num_residentes'         => 'required|integer|min:1',

            'nombre_empresa'         => 'required|string|max:150',
            'giro'                   => 'required|string|max:100',
            'rfc'                    => 'required|string|max:15',
            'domicilio_dependencia'  => 'required|string|max:255',
            'colonia_dependencia'    => 'required|string|max:100',
            'cp_dependencia'         => 'required|string|max:10',
            'fax_dependencia'        => 'nullable|string|max:15',
            'tel_dependencia'        => 'required|string|max:15',

            'mision'                 => 'nullable|string',
            'titular'                => 'required|string|max:150',
            'puesto_titular'         => 'required|string|max:100',
        ]);

        $residencia->update($validated);

        return redirect()->route('gtv_residencias.index')
            ->with('success', 'Residencia actualizada correctamente.');
    }

    /**
     * Eliminar registro.
     */
    public function destroy($id)
    {
        $residencia = GtvResidencia::findOrFail($id);
        $residencia->delete();

        return redirect()->route('gtv_residencias.index')
            ->with('success', 'Residencia eliminada correctamente.');
    }
}
