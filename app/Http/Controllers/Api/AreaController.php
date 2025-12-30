<?php
// app/Http/Controllers/Api/AreaController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Persona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class AreaController extends Controller
{
    public function index()
    {
        try {
            $areas = Area::with(['jefe', 'trabajadores'])
                ->orderBy('nombre')
                ->get();
            
            $areasData = $areas->map(function ($area) {
                return [
                    'id' => $area->id,
                    'nombre' => $area->nombre,
                    'piso' => $area->piso,
                    'descripcion' => $area->descripcion,
                    'jefe_id' => $area->jefe_id,
                    'jefe_nombre' => $area->jefe ? $area->jefe->nombre_completo : 'Sin asignar',
                    'estado' => $area->estado,
                    'trabajadores' => $area->trabajadores->map(function($trabajador) {
                        return [
                            'id' => $trabajador->id,
                            'nombres' => $trabajador->nombres,
                            'apellidos' => $trabajador->apellidos,
                            'documento' => $trabajador->documento
                        ];
                    }),
                    'created_at' => $area->created_at->format('d/m/Y H:i')
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $areasData
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar áreas: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $area = Area::with(['jefe', 'trabajadores'])->findOrFail($id);
            
            $data = [
                'id' => $area->id,
                'nombre' => $area->nombre,
                'piso' => $area->piso,
                'descripcion' => $area->descripcion,
                'jefe_id' => $area->jefe_id,
                'jefe_nombre' => $area->jefe ? $area->jefe->nombre_completo : 'Sin asignar',
                'estado' => $area->estado,
                'trabajadores' => $area->trabajadores->map(function($trabajador) {
                    return [
                        'id' => $trabajador->id,
                        'nombres' => $trabajador->nombres,
                        'apellidos' => $trabajador->apellidos,
                        'documento' => $trabajador->documento
                    ];
                }),
                'created_at' => $area->created_at->format('d/m/Y H:i')
            ];

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Área no encontrada'
            ], 404);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:200|unique:area,nombre',
            'piso' => 'required|integer|min:1|max:10',
            'descripcion' => 'nullable|string',
            'jefe_id' => 'nullable|exists:personas,id',
            'estado' => 'required|in:activo,inactivo'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $area = Area::create($request->only([
                'nombre', 'piso', 'descripcion', 'jefe_id', 'estado'
            ]));

            return response()->json([
                'success' => true,
                'message' => 'Área creada exitosamente',
                'data' => $area
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear área: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $area = Area::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:200|unique:area,nombre,' . $id,
            'piso' => 'required|integer|min:1|max:10',
            'descripcion' => 'nullable|string',
            'jefe_id' => 'nullable|exists:personas,id',
            'estado' => 'required|in:activo,inactivo'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $area->update($request->only([
                'nombre', 'piso', 'descripcion', 'jefe_id', 'estado'
            ]));

            return response()->json([
                'success' => true,
                'message' => 'Área actualizada exitosamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar área: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $area = Area::findOrFail($id);
            
            // Verificar si tiene trabajadores asignados
            if ($area->trabajadores()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede eliminar el área porque tiene trabajadores asignados'
                ], 400);
            }
            
            $area->delete();

            return response()->json([
                'success' => true,
                'message' => 'Área eliminada exitosamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar área: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getFormData()
    {
        try {
            $personas = Persona::where('estado', 'activo')
                ->select('id', 'nombres', 'apellidos')
                ->get()
                ->map(function ($persona) {
                    return [
                        'id' => $persona->id,
                        'nombre' => $persona->nombre_completo
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => ['personas' => $personas]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar datos del formulario: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getActivas()
    {
        try {
            $areas = Area::where('estado', 'activo')
                ->select('id', 'nombre', 'piso')
                ->orderBy('nombre')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $areas
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar áreas activas: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getByPiso($piso)
    {
        try {
            $areas = Area::where('estado', 'activo')
                ->where('piso', $piso)
                ->select('id', 'nombre', 'piso')
                ->orderBy('nombre')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $areas
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar áreas del piso: ' . $e->getMessage()
            ], 500);
        }
    }
}