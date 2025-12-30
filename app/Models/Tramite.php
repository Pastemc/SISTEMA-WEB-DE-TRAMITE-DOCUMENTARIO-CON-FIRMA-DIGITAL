<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class Tramite extends Model
{
    use SoftDeletes;

    protected $table = 'tramites';

    protected $fillable = [
        'numero_tramite',
        'tipo_documento',
        'asunto',
        'descripcion',
        'area_origen',
        'area_destino',
        'archivo_original',
        'archivo_firmado',
        'tiene_firma_digital',
        'estado',
        'user_id',
        'fecha_firma',
        'metadatos_firma'
    ];

    protected $casts = [
        'tiene_firma_digital' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'fecha_firma' => 'datetime',
        'metadatos_firma' => 'array',
    ];

    protected $appends = [
        'estado_text',
        'usuario_creador',
        'created_at_formatted',
        'tiene_archivo_original',
        'tiene_archivo_firmado',
        'url_archivo_original',
        'url_archivo_firmado'
    ];

    /**
     * Constantes para las rutas de almacenamiento
     */
    const CARPETA_SIN_FIRMA = 'tramites/sin_firma';
    const CARPETA_FIRMADOS = 'tramites/firmados';

    // =====================
    // RELACIONES
    // =====================

    public function usuario()
    {
        return $this->belongsTo(AdminUser::class, 'user_id');
    }

    // =====================
    // ACCESSORS (Getters)
    // =====================

    public function getEstadoTextAttribute(): string
    {
        $estados = [
            'pendiente' => 'Pendiente',
            'en_proceso' => 'En Proceso',
            'firmado' => 'Firmado',
            'finalizado' => 'Finalizado',
            'rechazado' => 'Rechazado'
        ];
        
        return $estados[$this->estado] ?? 'Desconocido';
    }

    public function getUsuarioCreadorAttribute(): string
    {
        if ($this->usuario) {
            return trim($this->usuario->name . ' ' . ($this->usuario->apellido ?? ''));
        }
        return 'Sistema';
    }

    public function getCreatedAtFormattedAttribute(): string
    {
        return $this->created_at ? $this->created_at->format('d/m/Y H:i') : '';
    }

    public function getTieneArchivoOriginalAttribute(): bool
    {
        return !empty($this->archivo_original) && 
               Storage::disk('public')->exists($this->archivo_original);
    }

    public function getTieneArchivoFirmadoAttribute(): bool
    {
        return !empty($this->archivo_firmado) && 
               Storage::disk('public')->exists($this->archivo_firmado);
    }

    public function getUrlArchivoOriginalAttribute(): ?string
    {
        if ($this->tiene_archivo_original) {
            return Storage::disk('public')->url($this->archivo_original);
        }
        return null;
    }

    public function getUrlArchivoFirmadoAttribute(): ?string
    {
        if ($this->tiene_archivo_firmado) {
            return Storage::disk('public')->url($this->archivo_firmado);
        }
        return null;
    }

    // =====================
    // MÉTODOS ESTÁTICOS
    // =====================

    /**
     * Generar número de trámite único
     */
    public static function generarNumeroTramite(string $tipoDocumento): string
    {
        $year = date('Y');
        $prefijo = strtoupper(substr($tipoDocumento, 0, 3));
        
        // Obtener el último número del año actual
        $ultimoTramite = self::where('numero_tramite', 'LIKE', "$prefijo-$year-%")
            ->orderBy('numero_tramite', 'desc')
            ->first();
        
        if ($ultimoTramite) {
            // Extraer el número secuencial
            $partes = explode('-', $ultimoTramite->numero_tramite);
            $ultimoNumero = isset($partes[2]) ? intval($partes[2]) : 0;
            $siguienteNumero = $ultimoNumero + 1;
        } else {
            $siguienteNumero = 1;
        }
        
        // Formato: OFI-2025-000001
        return sprintf('%s-%s-%06d', $prefijo, $year, $siguienteNumero);
    }

    /**
     * Obtener la ruta de carpeta según si tiene firma o no
     */
    public static function obtenerCarpetaDestino(bool $tieneFirma): string
    {
        return $tieneFirma ? self::CARPETA_FIRMADOS : self::CARPETA_SIN_FIRMA;
    }

    // =====================
    // MÉTODOS DE INSTANCIA
    // =====================

    /**
     * Eliminar archivos físicos asociados al trámite
     */
    public function eliminarArchivos(): void
    {
        if ($this->archivo_original && Storage::disk('public')->exists($this->archivo_original)) {
            Storage::disk('public')->delete($this->archivo_original);
        }

        if ($this->archivo_firmado && Storage::disk('public')->exists($this->archivo_firmado)) {
            Storage::disk('public')->delete($this->archivo_firmado);
        }
    }

    /**
     * Mover archivo original a carpeta de firmados
     */
    public function moverArchivoAFirmados(): bool
    {
        if (!$this->archivo_original || !Storage::disk('public')->exists($this->archivo_original)) {
            return false;
        }

        // Obtener el nombre del archivo
        $nombreArchivo = basename($this->archivo_original);
        $rutaDestino = self::CARPETA_FIRMADOS . '/' . $nombreArchivo;

        // Copiar archivo a carpeta de firmados
        if (Storage::disk('public')->copy($this->archivo_original, $rutaDestino)) {
            // Actualizar la ruta del archivo firmado
            $this->archivo_firmado = $rutaDestino;
            return true;
        }

        return false;
    }

    // =====================
    // BOOT METHOD (Eventos)
    // =====================

    protected static function boot()
    {
        parent::boot();
        
        // Evento: CREANDO un nuevo trámite
        static::creating(function ($tramite) {
            // Asignar usuario actual si no está definido
            if (!$tramite->user_id && Auth::check()) {
                $tramite->user_id = Auth::id();
            }
            
            // Generar número de trámite automáticamente
            if (!$tramite->numero_tramite) {
                $tramite->numero_tramite = self::generarNumeroTramite($tramite->tipo_documento);
            }
            
            // Estado por defecto
            if (!$tramite->estado) {
                $tramite->estado = 'pendiente';
            }
        });

        // Evento: ELIMINANDO un trámite
        static::deleting(function ($tramite) {
            // Si es borrado permanente (no soft delete), eliminar archivos
            if ($tramite->isForceDeleting()) {
                $tramite->eliminarArchivos();
            }
        });
    }
}