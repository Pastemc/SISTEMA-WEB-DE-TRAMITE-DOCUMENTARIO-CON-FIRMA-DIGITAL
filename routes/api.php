<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AdminUserController;
use App\Http\Controllers\Api\AreaController;
use App\Http\Controllers\Api\PersonaController;
use App\Http\Controllers\Api\TramiteController;
use App\Http\Controllers\Api\TipoDocumentoController;

// =====================================================
// RUTAS DE AUTENTICACIÓN
// =====================================================
Route::post('auth/login', [AuthController::class, 'login']);
Route::post('auth/verify', [AuthController::class, 'verify']);

// =====================================================
// RUTAS PRINCIPALES DEL SISTEMA GERDAGRI
// =====================================================
Route::apiResource('admin-users', AdminUserController::class);
Route::apiResource('areas', AreaController::class);
Route::apiResource('personas', PersonaController::class);
Route::apiResource('tramites', TramiteController::class);

// =====================================================
// RUTAS DE TIPOS DE DOCUMENTO
// =====================================================
Route::apiResource('tipos-documento', TipoDocumentoController::class);

// Rutas adicionales para tipos de documento
Route::get('tipos-documento-activos', [TipoDocumentoController::class, 'getActivos'])
    ->name('tipos-documento.activos');

Route::get('tipos-documento-por-categoria', [TipoDocumentoController::class, 'getPorCategoria'])
    ->name('tipos-documento.por-categoria');

Route::get('tipos-documento-categorias', [TipoDocumentoController::class, 'getCategorias'])
    ->name('tipos-documento.categorias');

Route::get('tipos-documento-formatos', [TipoDocumentoController::class, 'getFormatosNumeracion'])
    ->name('tipos-documento.formatos');

Route::get('tipos-documento/{tipoDocumento}/siguiente-numero', [TipoDocumentoController::class, 'generarSiguienteNumero'])
    ->name('tipos-documento.siguiente-numero');

// =====================================================
// RUTAS ADICIONALES PARA ÁREAS
// =====================================================
Route::get('areas-form-data', [AreaController::class, 'getFormData']);
Route::get('areas-activas', [AreaController::class, 'getActivas']);
Route::get('areas-piso/{piso}', [AreaController::class, 'getByPiso']);

// =====================================================
// RUTAS ADICIONALES PARA PERSONAS
// =====================================================
Route::get('personas-form-data', [PersonaController::class, 'getFormData']);
Route::get('personas-activas', [PersonaController::class, 'getActivas']);

// =====================================================
// RUTAS ADICIONALES PARA TRÁMITES
// =====================================================
Route::post('tramites/{tramite}/firmar', [TramiteController::class, 'firmarDocumento'])
    ->name('tramites.firmar');

Route::get('tramites/{tramite}/descargar/{tipo}', [TramiteController::class, 'descargarArchivo'])
    ->where('tipo', 'original|firmado')
    ->name('tramites.descargar');

Route::get('tramites-estadisticas', function () {
    $estadisticas = [
        'total' => \App\Models\Tramite::count(),
        'pendientes' => \App\Models\Tramite::where('estado', 'pendiente')->count(),
        'en_proceso' => \App\Models\Tramite::where('estado', 'en_proceso')->count(),
        'firmados' => \App\Models\Tramite::where('estado', 'firmado')->count(),
        'finalizados' => \App\Models\Tramite::where('estado', 'finalizado')->count(),
        'con_firma_digital' => \App\Models\Tramite::where('tiene_firma_digital', true)->count(),
        'sin_firma_digital' => \App\Models\Tramite::where('tiene_firma_digital', false)->count(),
    ];

    return response()->json([
        'success' => true,
        'data' => $estadisticas
    ]);
})->name('tramites.estadisticas');

// =====================================================
// RUTAS DE PRUEBA / DEBUG
// =====================================================
Route::get('test-tipos-documento', function () {
    return response()->json([
        'success' => true,
        'message' => 'API de Tipos de Documento funcionando correctamente',
        'total_tipos' => \App\Models\TipoDocumento::count(),
        'tipos_activos' => \App\Models\TipoDocumento::where('activo', true)->count(),
        'timestamp' => now()->toDateTimeString()
    ]);
});

Route::get('health-check', function () {
    return response()->json([
        'success' => true,
        'status' => 'healthy',
        'system' => 'GERDAGRI',
        'version' => '1.0.0',
        'modules' => [
            'auth' => true,
            'admin_users' => true,
            'areas' => true,
            'personas' => true,
            'tramites' => true,
            'tipos_documento' => true
        ],
        'timestamp' => now()->toDateTimeString()
    ]);
});