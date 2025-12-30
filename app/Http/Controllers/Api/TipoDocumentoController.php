<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TipoDocumento;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TipoDocumentoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        try {
            $tiposDocumento = TipoDocumento::with('tramites:id,tipo_documento')
                ->orderBy('orden')
                ->orderBy('nombre')
                ->get()
                ->map(function($tipo) {
                    $tipo->total_documentos = $tipo->tramites->count();
                    unset($tipo->tramites); // No enviar la relación completa
                    return $tipo;
                });

            return response()->json([
                'success' => true,
                'data' => $tiposDocumento,
                'message' => 'Tipos de documento obtenidos exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener tipos de documento: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'codigo' => 'required|string|max:50|unique:tipos_documento|regex:/^[a-z0-9_]+$/',
                'nombre' => 'required|string|max:255',
                'categoria' => 'required|in:administrativo,legal,tecnico,financiero,personal,comunicacion,otro',
                'descripcion' => 'nullable|string|max:1000',
                'requiere_firma' => 'boolean',
                'orden' => 'nullable|integer|min:1',
                'prefijo_numeracion' => 'nullable|string|max:10',
                'formato_numeracion' => 'required|in:secuencial,anual,mensual',
                'activo' => 'boolean'
            ], [
                'codigo.required' => 'El código es obligatorio',
                'codigo.unique' => 'El código ya está en uso',
                'codigo.regex' => 'El código solo puede contener letras minúsculas, números y guiones bajos',
                'nombre.required' => 'El nombre es obligatorio',
                'categoria.required' => 'La categoría es obligatoria',
                'categoria.in' => 'La categoría seleccionada no es válida',
                'formato_numeracion.required' => 'El formato de numeración es obligatorio',
                'formato_numeracion.in' => 'El formato de numeración no es válido'
            ]);

            // Asignar orden automático si no se proporciona
            if (!isset($validated['orden'])) {
                $ultimoOrden = TipoDocumento::max('orden') ?? 0;
                $validated['orden'] = $ultimoOrden + 1;
            }

            $tipoDocumento = TipoDocumento::create($validated);

            return response()->json([
                'success' => true,
                'data' => $tipoDocumento,
                'message' => 'Tipo de documento creado exitosamente'
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors(),
                'message' => 'Error de validación'
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear tipo de documento: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(TipoDocumento $tipoDocumento): JsonResponse
    {
        try {
            $tipoDocumento->load('tramites:id,numero_tramite,asunto,created_at');
            $tipoDocumento->total_documentos = $tipoDocumento->tramites->count();
            
            return response()->json([
                'success' => true,
                'data' => $tipoDocumento,
                'message' => 'Tipo de documento obtenido exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener tipo de documento: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TipoDocumento $tipoDocumento): JsonResponse
    {
        try {
            $validated = $request->validate([
                'codigo' => 'required|string|max:50|unique:tipos_documento,codigo,' . $tipoDocumento->id . '|regex:/^[a-z0-9_]+$/',
                'nombre' => 'required|string|max:255',
                'categoria' => 'required|in:administrativo,legal,tecnico,financiero,personal,comunicacion,otro',
                'descripcion' => 'nullable|string|max:1000',
                'requiere_firma' => 'boolean',
                'orden' => 'nullable|integer|min:1',
                'prefijo_numeracion' => 'nullable|string|max:10',
                'formato_numeracion' => 'required|in:secuencial,anual,mensual',
                'activo' => 'boolean'
            ], [
                'codigo.required' => 'El código es obligatorio',
                'codigo.unique' => 'El código ya está en uso',
                'codigo.regex' => 'El código solo puede contener letras minúsculas, números y guiones bajos',
                'nombre.required' => 'El nombre es obligatorio',
                'categoria.required' => 'La categoría es obligatoria',
                'categoria.in' => 'La categoría seleccionada no es válida',
                'formato_numeracion.required' => 'El formato de numeración es obligatorio',
                'formato_numeracion.in' => 'El formato de numeración no es válido'
            ]);

            $tipoDocumento->update($validated);

            return response()->json([
                'success' => true,
                'data' => $tipoDocumento,
                'message' => 'Tipo de documento actualizado exitosamente'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors(),
                'message' => 'Error de validación'
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar tipo de documento: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TipoDocumento $tipoDocumento): JsonResponse
    {
        try {
            // Verificar si el tipo tiene trámites asociados
            $tramitesCount = $tipoDocumento->tramites()->count();
            
            if ($tramitesCount > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede eliminar el tipo de documento porque tiene trámites asociados'
                ], 422);
            }

            $tipoDocumento->delete();

            return response()->json([
                'success' => true,
                'message' => 'Tipo de documento eliminado exitosamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar tipo de documento: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get only active document types
     */
    public function getActivos(): JsonResponse
    {
        try {
            $tipos = TipoDocumento::getTiposActivos();

            return response()->json([
                'success' => true,
                'data' => $tipos,
                'message' => 'Tipos de documento activos obtenidos exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener tipos activos: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get document types grouped by category
     */
    public function getPorCategoria(): JsonResponse
    {
        try {
            $tiposPorCategoria = TipoDocumento::getTiposPorCategoria();

            return response()->json([
                'success' => true,
                'data' => $tiposPorCategoria,
                'message' => 'Tipos agrupados por categoría obtenidos exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener tipos por categoría: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get available categories
     */
    public function getCategorias(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => TipoDocumento::getCategorias(),
            'message' => 'Categorías obtenidas exitosamente'
        ]);
    }

    /**
     * Get numbering formats
     */
    public function getFormatosNumeracion(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => TipoDocumento::getFormatosNumeracion(),
            'message' => 'Formatos de numeración obtenidos exitosamente'
        ]);
    }

    /**
     * Generate next number for a document type
     */
    public function generarSiguienteNumero(TipoDocumento $tipoDocumento): JsonResponse
    {
        try {
            $siguienteNumero = $tipoDocumento->generarSiguienteNumero();

            return response()->json([
                'success' => true,
                'data' => [
                    'siguiente_numero' => $siguienteNumero,
                    'tipo_documento' => $tipoDocumento->codigo,
                    'prefijo' => $tipoDocumento->prefijo_numeracion,
                    'formato' => $tipoDocumento->formato_numeracion
                ],
                'message' => 'Siguiente número generado exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al generar siguiente número: ' . $e->getMessage()
            ], 500);
        }
    }
}