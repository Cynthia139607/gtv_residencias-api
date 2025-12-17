<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GtvResidencia;
use Illuminate\Http\Request;

class GtvResidenciaController extends Controller
{
    // GET /api/gtv-residencias
    public function index()
    {
        return response()->json(
            GtvResidencia::all(),
            200
        );
    }

    // POST /api/gtv-residencias
    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_de_control' => 'required|string|max:50',
            'periodo' => 'required|string|max:20',
            'proyecto' => 'required|string|max:255',
            'opcion' => 'required|string|max:50',
            'num_residentes' => 'required|integer',
            'nombre_empresa' => 'required|string|max:255',
            'giro' => 'required|string|max:255',
            'rfc' => 'required|string|max:13',
            'domicilio_dependencia' => 'required|string|max:255',
            'colonia_dependencia' => 'required|string|max:255',
            'cp_dependencia' => 'required|string|max:10',
            'fax_dependencia' => 'nullable|string|max:20',
            'tel_dependencia' => 'required|string|max:20',
            'mision' => 'required|string',
            'titular' => 'required|string|max:255',
            'puesto_titular' => 'required|string|max:255'
        ]);

        $residencia = GtvResidencia::create($validated);

        return response()->json([
            'message' => 'Residencia creada correctamente',
            'data' => $residencia
        ], 201);
    }

    // GET /api/gtv-residencias/{id}
    public function show($id)
    {
        $residencia = GtvResidencia::find($id);

        if (!$residencia) {
            return response()->json([
                'message' => 'Residencia no encontrada'
            ], 404);
        }

        return response()->json($residencia, 200);
    }

    // PUT /api/gtv-residencias/{id}
    public function update(Request $request, $id)
    {
        $residencia = GtvResidencia::find($id);

        if (!$residencia) {
            return response()->json([
                'message' => 'Residencia no encontrada'
            ], 404);
        }

        $validated = $request->validate([
            'no_de_control' => 'sometimes|string|max:50',
            'periodo' => 'sometimes|string|max:20',
            'proyecto' => 'sometimes|string|max:255',
            'opcion' => 'sometimes|string|max:50',
            'num_residentes' => 'sometimes|integer',
            'nombre_empresa' => 'sometimes|string|max:255',
            'giro' => 'sometimes|string|max:255',
            'rfc' => 'sometimes|string|max:13',
            'domicilio_dependencia' => 'sometimes|string|max:255',
            'colonia_dependencia' => 'sometimes|string|max:255',
            'cp_dependencia' => 'sometimes|string|max:10',
            'fax_dependencia' => 'nullable|string|max:20',
            'tel_dependencia' => 'sometimes|string|max:20',
            'mision' => 'sometimes|string',
            'titular' => 'sometimes|string|max:255',
            'puesto_titular' => 'sometimes|string|max:255'
        ]);

        $residencia->update($validated);

        return response()->json([
            'message' => 'Residencia actualizada correctamente',
            'data' => $residencia
        ], 200);
    }

    // DELETE /api/gtv-residencias/{id}
    public function destroy($id)
    {
        $residencia = GtvResidencia::find($id);

        if (!$residencia) {
            return response()->json([
                'message' => 'Residencia no encontrada'
            ], 404);
        }

        $residencia->delete();

        return response()->json([
            'message' => 'Residencia eliminada correctamente'
        ], 200);
    }
}