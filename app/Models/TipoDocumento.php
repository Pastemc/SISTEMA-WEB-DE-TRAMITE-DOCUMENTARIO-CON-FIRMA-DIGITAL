<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoDocumento extends Model
{
    use HasFactory;

    protected $table = 'tipos_documento';

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'categoria',
        'requiere_firma',
        'orden',
        'prefijo_numeracion',
        'formato_numeracion',
        'activo'
    ];

    protected $casts = [
        'requiere_firma' => 'boolean',
        'orden' => 'integer',
        'activo' => 'boolean'
    ];

    // Relación con trámites
    public function tramites()
    {
        return $this->hasMany(Tramite::class, 'tipo_documento', 'codigo');
    }

    // Scope para tipos activos
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    // Obtener tipos activos ordenados
    public static function getTiposActivos()
    {
        return self::where('activo', true)
            ->orderBy('orden')
            ->orderBy('nombre')
            ->get();
    }

    // Obtener tipos agrupados por categoría
    public static function getTiposPorCategoria()
    {
        return self::where('activo', true)
            ->orderBy('categoria')
            ->orderBy('orden')
            ->orderBy('nombre')
            ->get()
            ->groupBy('categoria');
    }

    // Obtener categorías disponibles
    public static function getCategorias()
    {
        return [
            'administrativo' => 'Administrativo',
            'legal' => 'Legal',
            'tecnico' => 'Técnico',
            'financiero' => 'Financiero',
            'personal' => 'Personal',
            'comunicacion' => 'Comunicación',
            'otro' => 'Otro'
        ];
    }

    // Obtener formatos de numeración
    public static function getFormatosNumeracion()
    {
        return [
            'secuencial' => 'Secuencial (1, 2, 3...)',
            'anual' => 'Por año (001-2024, 002-2024...)',
            'mensual' => 'Por mes (001-01-2024...)'
        ];
    }

    // Generar siguiente número según el formato
    public function generarSiguienteNumero()
    {
        $ultimoTramite = $this->tramites()
            ->orderBy('created_at', 'desc')
            ->first();

        $numero = 1;
        
        if ($ultimoTramite) {
            // Extraer el número del último trámite según el formato
            $numero = $this->extraerNumero($ultimoTramite->numero_tramite) + 1;
        }

        return $this->formatearNumero($numero);
    }

    // Extraer número del string según formato
    private function extraerNumero($numeroTramite)
    {
        // Implementar lógica según formato_numeracion
        preg_match('/\d+/', $numeroTramite, $matches);
        return $matches[0] ?? 0;
    }

    // Formatear número según configuración
    private function formatearNumero($numero)
    {
        $prefijo = $this->prefijo_numeracion ?? '';
        
        switch ($this->formato_numeracion) {
            case 'anual':
                return sprintf('%s%03d-%d', $prefijo, $numero, date('Y'));
            case 'mensual':
                return sprintf('%s%03d-%02d-%d', $prefijo, $numero, date('m'), date('Y'));
            default: // secuencial
                return sprintf('%s%d', $prefijo, $numero);
        }
    }
}