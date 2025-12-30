<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AdminUserController;
use App\Http\Controllers\Api\AreaController;
use App\Http\Controllers\Api\PersonaController;
use App\Http\Controllers\TramiteController;
use App\Http\Controllers\Api\TipoDocumentoController;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistema GERDAGRI
|--------------------------------------------------------------------------
|
| Aquí se registran todas las rutas web de la aplicación.
| Estas rutas son cargadas por RouteServiceProvider dentro del grupo "web"
| que contiene el middleware de sesión.
|
*/

// =====================================================
// RUTAS API DENTRO DEL PREFIJO 'api'
// =====================================================
Route::prefix('api')->group(function () {
    
    // =================================================
    // AUTENTICACIÓN
    // =================================================
    Route::post('auth/login', [AuthController::class, 'login']);
    Route::post('auth/verify', [AuthController::class, 'verify']);
    
    // =================================================
    // USUARIOS ADMINISTRATIVOS
    // =================================================
    Route::apiResource('admin-users', AdminUserController::class);
    
    // =================================================
    // ÁREAS
    // =================================================
    Route::apiResource('areas', AreaController::class);
    Route::get('areas-form-data', [AreaController::class, 'getFormData']);
    Route::get('areas-activas', [AreaController::class, 'getActivas']);
    Route::get('areas-piso/{piso}', [AreaController::class, 'getByPiso']);
    
    // =================================================
    // PERSONAS
    // =================================================
    Route::apiResource('personas', PersonaController::class);
    Route::get('personas-form-data', [PersonaController::class, 'getFormData']);
    Route::get('personas-activas', [PersonaController::class, 'getActivas']);
    
    // =================================================
    // TIPOS DE DOCUMENTO
    // =================================================
    Route::apiResource('tipos-documento', TipoDocumentoController::class);
    Route::get('tipos-documento-activos', [TipoDocumentoController::class, 'getActivos']);
    Route::get('tipos-documento-por-categoria', [TipoDocumentoController::class, 'getPorCategoria']);
    Route::get('tipos-documento-categorias', [TipoDocumentoController::class, 'getCategorias']);
    Route::get('tipos-documento-formatos', [TipoDocumentoController::class, 'getFormatosNumeracion']);
    Route::post('tipos-documento/{tipoDocumento}/siguiente-numero', [TipoDocumentoController::class, 'generarSiguienteNumero']);
    Route::get('tipos-documento/{tipoDocumento}/descargar-plantilla', [TipoDocumentoController::class, 'descargarPlantilla'])
    ->name('api.tipos-documento.descargar-plantilla');

Route::post('tipos-documento/{tipoDocumento}/firmar', [TipoDocumentoController::class, 'firmarDocumento'])
    ->name('api.tipos-documento.firmar');

Route::get('tipos-documento/{tipoDocumento}/descargar-firmado', [TipoDocumentoController::class, 'descargarFirmado'])
    ->name('api.tipos-documento.descargar-firmado');
    // =================================================
    // TRÁMITES DOCUMENTARIOS
    // =================================================
    
    // Rutas RESTful principales
    Route::apiResource('tramites', TramiteController::class);
    
    // Rutas adicionales para trámites
    Route::post('tramites/{tramite}/firmar', [TramiteController::class, 'firmarDocumento'])
        ->name('api.tramites.firmar');
    
    Route::get('tramites/{tramite}/descargar/{tipo}', [TramiteController::class, 'descargarArchivo'])
        ->where('tipo', 'original|firmado')
        ->name('api.tramites.descargar');
    
    // Estadísticas de trámites
    Route::get('tramites-estadisticas', function () {
        try {
            $estadisticas = [
                'total' => \App\Models\Tramite::count(),
                'por_estado' => [
                    'pendientes' => \App\Models\Tramite::where('estado', 'pendiente')->count(),
                    'en_proceso' => \App\Models\Tramite::where('estado', 'en_proceso')->count(),
                    'firmados' => \App\Models\Tramite::where('estado', 'firmado')->count(),
                    'finalizados' => \App\Models\Tramite::where('estado', 'finalizado')->count(),
                    'rechazados' => \App\Models\Tramite::where('estado', 'rechazado')->count(),
                ],
                'por_firma' => [
                    'con_firma_digital' => \App\Models\Tramite::where('tiene_firma_digital', true)->count(),
                    'sin_firma_digital' => \App\Models\Tramite::where('tiene_firma_digital', false)->count(),
                ],
                'por_tipo' => \App\Models\Tramite::selectRaw('tipo_documento, COUNT(*) as total')
                    ->groupBy('tipo_documento')
                    ->pluck('total', 'tipo_documento'),
                'ultimo_tramite' => \App\Models\Tramite::latest()->first()?->numero_tramite,
                'fecha_actualizacion' => now()->toDateTimeString()
            ];

            return response()->json([
                'success' => true,
                'data' => $estadisticas
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener estadísticas',
                'error' => $e->getMessage()
            ], 500);
        }
    })->name('api.tramites.estadisticas');
    
    // =================================================
    // RUTAS DE PRUEBA / DEBUG
    // =================================================
    Route::get('test-areas', function () {
        return response()->json([
            'success' => true,
            'message' => 'API de Áreas funcionando correctamente',
            'total_areas' => \App\Models\Area::count(),
            'timestamp' => now()->toDateTimeString()
        ]);
    });
    
    Route::get('test-personas', function () {
        return response()->json([
            'success' => true,
            'message' => 'API de Personas funcionando correctamente',
            'total_personas' => \App\Models\Persona::count(),
            'timestamp' => now()->toDateTimeString()
        ]);
    });
    
    Route::get('test-tipos-documento', function () {
        try {
            $total = \App\Models\TipoDocumento::count();
            $activos = \App\Models\TipoDocumento::where('activo', true)->count();
            
            return response()->json([
                'success' => true,
                'message' => 'API de Tipos de Documento funcionando correctamente',
                'total_tipos' => $total,
                'tipos_activos' => $activos,
                'timestamp' => now()->toDateTimeString()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al probar API de Tipos de Documento',
                'error' => $e->getMessage()
            ], 500);
        }
    });
    
    Route::get('test-tramites', function () {
        try {
            $total = \App\Models\Tramite::count();
            $con_firma = \App\Models\Tramite::where('tiene_firma_digital', true)->count();
            $sin_firma = \App\Models\Tramite::where('tiene_firma_digital', false)->count();
            
            return response()->json([
                'success' => true,
                'message' => 'API de Trámites funcionando correctamente',
                'data' => [
                    'total_tramites' => $total,
                    'con_firma_digital' => $con_firma,
                    'sin_firma_digital' => $sin_firma,
                ],
                'storage' => [
                    'carpeta_sin_firma' => storage_path('app/public/tramites/sin_firma'),
                    'carpeta_firmados' => storage_path('app/public/tramites/firmados'),
                    'carpeta_sin_firma_existe' => is_dir(storage_path('app/public/tramites/sin_firma')),
                    'carpeta_firmados_existe' => is_dir(storage_path('app/public/tramites/firmados')),
                    'storage_link_existe' => is_link(public_path('storage'))
                ],
                'timestamp' => now()->toDateTimeString()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al probar API de Trámites',
                'error' => $e->getMessage(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ], 500);
        }
    });
    
    // =================================================
    // HEALTH CHECK - Estado del Sistema
    // =================================================
    Route::get('health-check', function () {
        try {
            $dbConnection = false;
            $dbError = null;
            
            try {
                \DB::connection()->getPdo();
                $dbConnection = true;
            } catch (\Exception $e) {
                $dbError = $e->getMessage();
            }
            
            return response()->json([
                'success' => true,
                'status' => 'healthy',
                'system' => [
                    'name' => 'GERDAGRI',
                    'version' => '1.0.0',
                    'environment' => config('app.env'),
                    'debug_mode' => config('app.debug'),
                    'timezone' => config('app.timezone'),
                ],
                'modules' => [
                    'auth' => true,
                    'admin_users' => true,
                    'areas' => true,
                    'personas' => true,
                    'tipos_documento' => true,
                    'tramites' => true,
                ],
                'database' => [
                    'connected' => $dbConnection,
                    'error' => $dbError,
                    'driver' => config('database.default'),
                ],
                'storage' => [
                    'public_link_exists' => is_link(public_path('storage')),
                    'tramites_sin_firma_exists' => is_dir(storage_path('app/public/tramites/sin_firma')),
                    'tramites_firmados_exists' => is_dir(storage_path('app/public/tramites/firmados')),
                    'storage_writable' => is_writable(storage_path('app/public')),
                ],
                'counts' => [
                    'admin_users' => \App\Models\AdminUser::count(),
                    'areas' => \App\Models\Area::count(),
                    'personas' => \App\Models\Persona::count(),
                    'tipos_documento' => \App\Models\TipoDocumento::count(),
                    'tramites' => \App\Models\Tramite::count(),
                ],
                'timestamp' => now()->toDateTimeString()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'status' => 'unhealthy',
                'error' => $e->getMessage(),
                'timestamp' => now()->toDateTimeString()
            ], 500);
        }
    });
    
    // =================================================
    // RUTA DE INFORMACIÓN DEL SISTEMA
    // =================================================
    Route::get('system-info', function () {
        return response()->json([
            'success' => true,
            'system' => 'Sistema de Gestión de Recursos y Documentos Agrarios',
            'acronym' => 'GERDAGRI',
            'version' => '1.0.0',
            'modules' => [
                'authentication' => 'Sistema de autenticación de usuarios',
                'admin_users' => 'Gestión de usuarios administrativos',
                'areas' => 'Gestión de áreas organizacionales',
                'personas' => 'Gestión de personas y contactos',
                'tipos_documento' => 'Gestión de tipos de documentos',
                'tramites' => 'Gestión de trámites documentarios con firma digital',
            ],
            'features' => [
                'digital_signature' => 'Detección y firma digital de documentos',
                'document_storage' => 'Almacenamiento separado por tipo de firma',
                'document_types' => 'Configuración de tipos de documentos',
                'workflow' => 'Seguimiento de flujo de documentos',
                'audit_trail' => 'Trazabilidad completa de trámites',
            ],
            'endpoints' => [
                'auth' => '/api/auth/login',
                'users' => '/api/admin-users',
                'areas' => '/api/areas',
                'personas' => '/api/personas',
                'tipos_documento' => '/api/tipos-documento',
                'tramites' => '/api/tramites',
                'health' => '/api/health-check',
                'stats' => '/api/tramites-estadisticas',
            ],
            'timestamp' => now()->toDateTimeString()
        ]);
    });
});

// =====================================================
// RUTA PRINCIPAL (Homepage)
// =====================================================
Route::get('/', function () {
    return view('welcome');
});

// =====================================================
// RUTA CATCH-ALL PARA VUE ROUTER
// =====================================================
// IMPORTANTE: Esta ruta DEBE ir al final para que Vue Router
// maneje todas las rutas del frontend que no coincidan con
// las rutas del backend
Route::get('/{any}', function () {
    return view('welcome');
})->where('any', '.*');

/*
|--------------------------------------------------------------------------
| NOTAS IMPORTANTES
|--------------------------------------------------------------------------
|
| 1. ESTRUCTURA DE RUTAS:
|    - Todas las API están bajo el prefijo '/api'
|    - La ruta catch-all '{any}' SIEMPRE debe ir al final
|
| 2. RUTAS DE TIPOS DE DOCUMENTO DISPONIBLES:
|    - GET    /api/tipos-documento                       -> Listar todos
|    - POST   /api/tipos-documento                       -> Crear nuevo
|    - GET    /api/tipos-documento/{id}                  -> Ver uno
|    - PUT    /api/tipos-documento/{id}                  -> Actualizar
|    - DELETE /api/tipos-documento/{id}                  -> Eliminar
|    - GET    /api/tipos-documento-activos               -> Solo activos
|    - GET    /api/tipos-documento-por-categoria         -> Agrupados por categoría
|    - GET    /api/tipos-documento-categorias            -> Lista de categorías
|    - GET    /api/tipos-documento-formatos              -> Formatos de numeración
|    - POST   /api/tipos-documento/{id}/siguiente-numero -> Generar siguiente número
|
| 3. RUTAS DE TRÁMITES DISPONIBLES:
|    - GET    /api/tramites                           -> Listar todos
|    - POST   /api/tramites                           -> Crear nuevo
|    - GET    /api/tramites/{id}                      -> Ver uno
|    - PUT    /api/tramites/{id}                      -> Actualizar
|    - DELETE /api/tramites/{id}                      -> Eliminar
|    - POST   /api/tramites/{id}/firmar               -> Firmar documento
|    - GET    /api/tramites/{id}/descargar/original   -> Descargar original
|    - GET    /api/tramites/{id}/descargar/firmado    -> Descargar firmado
|    - GET    /api/tramites-estadisticas              -> Estadísticas
|
| 4. RUTAS DE PRUEBA:
|    - GET    /api/test-areas            -> Probar API de áreas
|    - GET    /api/test-personas         -> Probar API de personas
|    - GET    /api/test-tipos-documento  -> Probar API de tipos de documento
|    - GET    /api/test-tramites         -> Probar API de trámites
|    - GET    /api/health-check          -> Estado del sistema
|    - GET    /api/system-info           -> Información del sistema
|
| 5. ALMACENAMIENTO DE ARCHIVOS:
|    - Sin firma: storage/app/public/tramites/sin_firma/
|    - Firmados:  storage/app/public/tramites/firmados/
|
| 6. COMANDOS ÚTILES:
|    - php artisan route:list           -> Ver todas las rutas
|    - php artisan route:list --path=tramites  -> Ver rutas de trámites
|    - php artisan route:list --path=tipos-documento  -> Ver rutas de tipos
|    - php artisan storage:link         -> Crear enlace simbólico
|
*/