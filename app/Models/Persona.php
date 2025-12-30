<?php
// app/Models/Persona.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'nombres',
        'apellidos', 
        'documento',
        'telefono',
        'email',
        'fecha_nacimiento',
        'estado'
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date'
    ];

    protected $appends = ['nombre_completo'];

    public function getNombreCompletoAttribute()
    {
        return $this->nombres . ' ' . $this->apellidos;
    }

    public function getEstadoTextAttribute()
    {
        return $this->estado === 'activo' ? 'Activo' : 'Inactivo';
    }

    // Relación muchos a muchos con áreas
    public function areas()
    {
        return $this->belongsToMany(Area::class, 'persona_area', 'persona_id', 'area_id');
    }

    // Relación donde es jefe
    public function areasQueManeja()
    {
        return $this->hasMany(Area::class, 'jefe_id');
    }

    // CORREGIDO: Especificar tabla.columna para evitar ambigüedad
    public function getAreasTrabajoAttribute()
    {
        return $this->areas()->select('area.id', 'area.nombre', 'area.piso')->get();
    }

    // CORREGIDO: Especificar tabla.columna
    public function getAreasIdsAttribute()
    {
        return $this->areas()->pluck('area.id')->toArray();
    }

    public function getEsJefeDeAttribute()
    {
        $areas = $this->areasQueManeja()->pluck('nombre')->toArray();
        return !empty($areas) ? implode(', ', $areas) : null;
    }
}