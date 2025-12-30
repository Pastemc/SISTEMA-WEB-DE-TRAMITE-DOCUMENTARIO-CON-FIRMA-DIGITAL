<?php
// app/Models/Area.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    use HasFactory;

    protected $table = 'area'; // CORRECTO: Tu tabla se llama 'area'
    
    protected $fillable = [
        'nombre',
        'piso',
        'descripcion',
        'jefe_id',
        'estado'
    ];

    protected $casts = [
        'piso' => 'integer'
    ];

    public function getEstadoTextAttribute()
    {
        return $this->estado === 'activo' ? 'Activo' : 'Inactivo';
    }

    public function getPisoTextAttribute()
    {
        $pisos = [
            1 => 'Primer Piso',
            2 => 'Segundo Piso', 
            3 => 'Tercer Piso',
            4 => 'Cuarto Piso',
            5 => 'Quinto Piso'
        ];
        return $pisos[$this->piso] ?? "Piso {$this->piso}";
    }

    public function jefe()
    {
        return $this->belongsTo(Persona::class, 'jefe_id');
    }

    public function trabajadores()
    {
        return $this->belongsToMany(Persona::class, 'persona_area', 'area_id', 'persona_id');
    }

    public function getJefeNombreAttribute()
    {
        return $this->jefe ? $this->jefe->nombre_completo : 'Sin asignar';
    }

    public function scopeActivas($query)
    {
        return $query->where('estado', 'activo');
    }

    public function scopePiso($query, $piso)
    {
        return $query->where('piso', $piso);
    }
}