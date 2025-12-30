<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'persona_id',
        'email',
        'password',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // ACCESSORS
    
    public function getRoleTextAttribute()
    {
        $roles = [
            'admin' => 'Administrador',
            'moderator' => 'Moderador',
            'user' => 'Usuario'
        ];
        return $roles[$this->role] ?? 'Usuario';
    }

    public function getStatusTextAttribute()
    {
        return $this->status === 'active' ? 'Activo' : 'Inactivo';
    }

    public function getNombreAttribute()
    {
        return $this->persona->nombre_completo ?? 'Sin nombre';
    }

    // RELACIONES
    
    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }
}