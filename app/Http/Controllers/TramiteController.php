<?php

namespace App\Http\Controllers;

use App\Models\Tramite;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TramiteController extends Controller
{
    /**
     * Listar todos los trámites
     */
    public function index(): JsonResponse
    {
        try {
            $tramites = Tramite::with('usuario')
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $tramites,
                'message' => 'Trámites obtenidos exitosamente'
            ]);
        } catch (\Exception $e) {
            Log::error('Error al obtener trámites: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener trámites',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crear un nuevo trámite con archivo PDF
     */
    public function store(Request $request): JsonResponse
    {
        try {
            // Validación de datos
            $validator = Validator::make($request->all(), [
                'tipo_documento' => 'required|string|in:oficio,memorandum,informe,solicitud,resolucion,carta,expediente,otro',
                'codigo_documento' => 'required|string|max:50|unique:tramites,numero_tramite',
                'carpeta_destino' => 'required|string|in:sin_firma,firmados',
                'asunto' => 'required|string|max:255',
                'descripcion' => 'nullable|string|max:1000',
                'area_origen' => 'required|string',
                'area_destino' => 'required|string|different:area_origen',
                'archivo' => 'required|file|mimes:pdf|max:10240' // 10MB máximo
            ], [
                'tipo_documento.required' => 'El tipo de documento es obligatorio',
                'tipo_documento.in' => 'El tipo de documento seleccionado no es válido',
                'codigo_documento.required' => 'El código del documento es obligatorio',
                'codigo_documento.unique' => 'Este código de documento ya existe',
                'carpeta_destino.required' => 'Debe seleccionar la carpeta de destino',
                'carpeta_destino.in' => 'La carpeta seleccionada no es válida',
                'asunto.required' => 'El asunto es obligatorio',
                'asunto.max' => 'El asunto no puede superar los 255 caracteres',
                'area_origen.required' => 'El área de origen es obligatoria',
                'area_destino.required' => 'El área de destino es obligatoria',
                'area_destino.different' => 'El área de origen y destino deben ser diferentes',
                'archivo.required' => 'El archivo PDF es obligatorio',
                'archivo.mimes' => 'El archivo debe ser un PDF',
                'archivo.max' => 'El archivo no puede superar los 10MB'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Error de validación'
                ], 422);
            }

            $archivo = $request->file('archivo');
            
            // Determinar carpeta según selección del usuario
            $carpetaDestino = $request->carpeta_destino === 'firmados' 
                ? Tramite::CARPETA_FIRMADOS 
                : Tramite::CARPETA_SIN_FIRMA;
            
            // Determinar si tiene firma según la carpeta seleccionada
            $tieneFirmaDigital = $request->carpeta_destino === 'firmados';
            
            // Generar nombre único para el archivo usando el código manual
            $codigoLimpio = $this->limpiarCodigoDocumento($request->codigo_documento);
            $nombreArchivo = $this->generarNombreArchivo($codigoLimpio, $archivo);
            
            // Guardar archivo en la carpeta correspondiente
            $rutaArchivo = $archivo->storeAs(
                $carpetaDestino,
                $nombreArchivo,
                'public'
            );

            // Crear registro del trámite
            $tramite = Tramite::create([
                'numero_tramite' => $request->codigo_documento,
                'tipo_documento' => $request->tipo_documento,
                'asunto' => $request->asunto,
                'descripcion' => $request->descripcion,
                'area_origen' => $request->area_origen,
                'area_destino' => $request->area_destino,
                'archivo_original' => $rutaArchivo,
                'tiene_firma_digital' => $tieneFirmaDigital,
                'estado' => $tieneFirmaDigital ? 'firmado' : 'pendiente'
            ]);

            // Si fue seleccionado como firmado, también asignar como archivo firmado
            if ($tieneFirmaDigital) {
                $tramite->update([
                    'archivo_firmado' => $rutaArchivo,
                    'fecha_firma' => now(),
                    'metadatos_firma' => [
                        'firmado_manualmente' => true,
                        'carpeta_seleccionada' => 'firmados',
                        'fecha_registro' => now()->toDateTimeString()
                    ]
                ]);
            }

            // Cargar relación de usuario
            $tramite->load('usuario');

            $carpetaNombre = $tieneFirmaDigital ? 'Firmados' : 'Sin Firma';
            $mensaje = "Trámite creado exitosamente. El documento fue almacenado en la carpeta: {$carpetaNombre}";

            return response()->json([
                'success' => true,
                'data' => $tramite,
                'message' => $mensaje
            ], 201);

        } catch (\Exception $e) {
            Log::error('Error al crear trámite: ' . $e->getMessage());
            Log::error($e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Error al crear trámite',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mostrar un trámite específico
     */
    public function show(Tramite $tramite): JsonResponse
    {
        try {
            $tramite->load('usuario');
            
            return response()->json([
                'success' => true,
                'data' => $tramite,
                'message' => 'Trámite obtenido exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener trámite',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar un trámite
     */
    public function update(Request $request, Tramite $tramite): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'tipo_documento' => 'sometimes|string|in:oficio,memorandum,informe,solicitud,resolucion,carta,expediente,otro',
                'asunto' => 'sometimes|string|max:255',
                'descripcion' => 'nullable|string|max:1000',
                'area_origen' => 'sometimes|string',
                'area_destino' => 'sometimes|string|different:area_origen',
                'estado' => 'sometimes|in:pendiente,en_proceso,firmado,finalizado,rechazado'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Error de validación'
                ], 422);
            }

            $tramite->update($validator->validated());
            $tramite->load('usuario');

            return response()->json([
                'success' => true,
                'data' => $tramite,
                'message' => 'Trámite actualizado exitosamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar trámite',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar un trámite
     */
    public function destroy(Tramite $tramite): JsonResponse
    {
        try {
            // Eliminar archivos físicos
            $tramite->eliminarArchivos();
            
            // Eliminar registro
            $tramite->forceDelete();

            return response()->json([
                'success' => true,
                'message' => 'Trámite eliminado exitosamente'
            ]);

        } catch (\Exception $e) {
            Log::error('Error al eliminar trámite: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar trámite',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Firmar documento digitalmente
     */
    public function firmarDocumento(Tramite $tramite): JsonResponse
    {
        try {
            if ($tramite->tiene_firma_digital) {
                return response()->json([
                    'success' => false,
                    'message' => 'El documento ya tiene firma digital'
                ], 422);
            }

            if (!$tramite->archivo_original || !Storage::disk('public')->exists($tramite->archivo_original)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontró el archivo original para firmar'
                ], 404);
            }

            // Procesar firma digital
            $archivoFirmado = $this->procesarFirmaDigital($tramite);

            if (!$archivoFirmado) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al procesar la firma digital'
                ], 500);
            }

            // Actualizar trámite
            $tramite->update([
                'archivo_firmado' => $archivoFirmado,
                'tiene_firma_digital' => true,
                'estado' => 'firmado',
                'fecha_firma' => now(),
                'metadatos_firma' => [
                    'firmado_por' => auth()->user()->name ?? 'Sistema',
                    'fecha_firma' => now()->toDateTimeString(),
                    'ip_firma' => request()->ip(),
                    'movido_a_firmados' => true
                ]
            ]);

            $tramite->load('usuario');

            return response()->json([
                'success' => true,
                'data' => $tramite,
                'message' => 'Documento firmado exitosamente. El archivo se movió a la carpeta de firmados.'
            ]);

        } catch (\Exception $e) {
            Log::error('Error al firmar documento: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error al firmar documento',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Descargar archivo (original o firmado)
     */
    public function descargarArchivo(Tramite $tramite, string $tipo = 'original')
    {
        try {
            $rutaArchivo = $tipo === 'firmado' 
                ? $tramite->archivo_firmado 
                : $tramite->archivo_original;
            
            if (!$rutaArchivo || !Storage::disk('public')->exists($rutaArchivo)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Archivo no encontrado'
                ], 404);
            }

            $nombreDescarga = sprintf(
                '%s_%s_%s.pdf',
                str_replace(['/', '-', ' '], '_', $tramite->numero_tramite),
                $tipo,
                date('Ymd_His')
            );

            return Storage::disk('public')->download($rutaArchivo, $nombreDescarga);

        } catch (\Exception $e) {
            Log::error('Error al descargar archivo: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error al descargar archivo',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // =====================
    // MÉTODOS PRIVADOS
    // =====================

    /**
     * Limpiar código de documento (eliminar espacios y caracteres especiales)
     */
    private function limpiarCodigoDocumento(string $codigo): string
    {
        // Eliminar espacios en blanco
        $codigo = trim($codigo);
        // Reemplazar espacios múltiples por uno solo
        $codigo = preg_replace('/\s+/', '_', $codigo);
        // Eliminar caracteres especiales excepto guiones y guiones bajos
        $codigo = preg_replace('/[^A-Za-z0-9\-_]/', '', $codigo);
        
        return $codigo;
    }

    /**
     * Generar nombre único para el archivo
     */
    private function generarNombreArchivo(string $codigoDocumento, $archivo): string
    {
        $extension = $archivo->getClientOriginalExtension();
        $timestamp = now()->format('Ymd_His');
        $random = Str::random(6);
        
        return sprintf(
            '%s_%s_%s.%s',
            $codigoDocumento,
            $timestamp,
            $random,
            $extension
        );
    }

    /**
     * Procesar firma digital del documento
     */
    private function procesarFirmaDigital(Tramite $tramite): ?string
    {
        try {
            // Obtener archivo original
            $rutaOriginal = storage_path('app/public/' . $tramite->archivo_original);
            
            if (!file_exists($rutaOriginal)) {
                return null;
            }

            // Generar nombre para archivo firmado
            $codigoLimpio = $this->limpiarCodigoDocumento($tramite->numero_tramite);
            $nombreFirmado = sprintf(
                '%s_FIRMADO_%s_%s.pdf',
                $codigoLimpio,
                now()->format('Ymd_His'),
                Str::random(6)
            );
            
            // Ruta completa del archivo firmado en carpeta de firmados
            $rutaFirmada = Tramite::CARPETA_FIRMADOS . '/' . $nombreFirmado;
            $rutaCompletaFirmada = storage_path('app/public/' . $rutaFirmada);
            
            // Crear directorio si no existe
            $directorio = dirname($rutaCompletaFirmada);
            if (!file_exists($directorio)) {
                mkdir($directorio, 0755, true);
            }

            // Copiar archivo a carpeta de firmados
            copy($rutaOriginal, $rutaCompletaFirmada);
            
            return $rutaFirmada;
            
        } catch (\Exception $e) {
            Log::error('Error al procesar firma digital: ' . $e->getMessage());
            return null;
        }
    }
}