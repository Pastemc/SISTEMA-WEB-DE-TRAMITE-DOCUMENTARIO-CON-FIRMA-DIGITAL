<?php
// app/Http/Controllers/Api/PersonaController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Persona;
use App\Models\Area;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class PersonaController extends Controller
{
    public function index()
    {
        try {
            $personas = Persona::orderBy('nombres')->orderBy('apellidos')->get();
            
            $personasData = $personas->map(function ($persona) {
                // Cargar áreas de trabajo de forma segura
                $areasTrabajos = DB::table('area')
                    ->select('area.id', 'area.nombre', 'area.piso')
                    ->join('persona_area', 'area.id', '=', 'persona_area.area_id')
                    ->where('persona_area.persona_id', $persona->id)
                    ->get();
                
                // Cargar áreas donde es jefe
                $areasJefe = Area::where('jefe_id', $persona->id)->pluck('nombre')->toArray();
                
                return [
                    'id' => $persona->id,
                    'nombres' => $persona->nombres,
                    'apellidos' => $persona->apellidos,
                    'nombre_completo' => $persona->nombre_completo,
                    'documento' => $persona->documento,
                    'telefono' => $persona->telefono,
                    'email' => $persona->email,
                    'fecha_nacimiento' => $persona->fecha_nacimiento?->format('Y-m-d'),
                    'estado' => $persona->estado,
                    'estado_text' => $persona->estado_text,
                    'areas_trabajo' => $areasTrabajos,
                    'areas_ids' => $areasTrabajos->pluck('id')->toArray(),
                    'es_jefe_de' => !empty($areasJefe) ? implode(', ', $areasJefe) : null,
                    'created_at' => $persona->created_at->format('d/m/Y H:i')
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $personasData
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar personas: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $persona = Persona::findOrFail($id);
            
            // Cargar áreas de trabajo de forma segura
            $areasTrabajos = DB::table('area')
                ->select('area.id', 'area.nombre', 'area.piso')
                ->join('persona_area', 'area.id', '=', 'persona_area.area_id')
                ->where('persona_area.persona_id', $persona->id)
                ->get();
            
            // Cargar áreas donde es jefe
            $areasJefe = Area::where('jefe_id', $persona->id)->pluck('nombre')->toArray();
            
            $data = [
                'id' => $persona->id,
                'nombres' => $persona->nombres,
                'apellidos' => $persona->apellidos,
                'nombre_completo' => $persona->nombre_completo,
                'documento' => $persona->documento,
                'telefono' => $persona->telefono,
                'email' => $persona->email,
                'fecha_nacimiento' => $persona->fecha_nacimiento?->format('Y-m-d'),
                'estado' => $persona->estado,
                'estado_text' => $persona->estado_text,
                'areas_trabajo' => $areasTrabajos,
                'areas_ids' => $areasTrabajos->pluck('id')->toArray(),
                'es_jefe_de' => !empty($areasJefe) ? implode(', ', $areasJefe) : null,
                'created_at' => $persona->created_at->format('d/m/Y H:i')
            ];

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Persona no encontrada'
            ], 404);
        }
    }

    // ... resto de métodos igual que antes ...

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'documento' => 'required|string|unique:personas,documento',
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|unique:personas,email',
            'fecha_nacimiento' => 'nullable|date',
            'estado' => 'required|in:activo,inactivo',
            'areas' => 'nullable|array',
            'areas.*' => 'exists:area,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $persona = Persona::create($request->only([
                'nombres', 'apellidos', 'documento', 'telefono', 
                'email', 'fecha_nacimiento', 'estado'
            ]));

            if ($request->has('areas') && is_array($request->areas)) {
                $areasValidas = array_filter($request->areas, 'is_numeric');
                if (!empty($areasValidas)) {
                    $persona->areas()->sync($areasValidas);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Persona creada exitosamente',
                'data' => $persona
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al crear persona: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $persona = Persona::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'documento' => 'required|string|unique:personas,documento,' . $id,
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|unique:personas,email,' . $id,
            'fecha_nacimiento' => 'nullable|date',
            'estado' => 'required|in:activo,inactivo',
            'areas' => 'nullable|array',
            'areas.*' => 'exists:area,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $persona->update($request->only([
                'nombres', 'apellidos', 'documento', 'telefono', 
                'email', 'fecha_nacimiento', 'estado'
            ]));

            if ($request->has('areas')) {
                $areas = is_array($request->areas) ? $request->areas : [];
                $areasValidas = array_filter($areas, 'is_numeric');
                $persona->areas()->sync($areasValidas);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Persona actualizada exitosamente'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar persona: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $persona = Persona::findOrFail($id);
            $persona->areas()->detach();
            $persona->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Persona eliminada exitosamente'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar persona: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getFormData()
    {
        try {
            $areas = Area::where('estado', 'activo')
                ->select('id', 'nombre', 'piso')
                ->orderBy('nombre')
                ->get();

            return response()->json([
                'success' => true,
                'data' => ['areas' => $areas]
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
                'data' => $personas
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar personas activas: ' . $e->getMessage()
            ], 500);
        }
    }
}