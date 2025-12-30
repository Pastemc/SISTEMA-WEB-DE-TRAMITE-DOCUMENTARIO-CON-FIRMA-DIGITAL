<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;

class AdminUser extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'persona_id', // Si tienes relación con personas
        'name',
        'email',
        'password',
        'role',
        'status'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Mutator para hashear password automáticamente
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }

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

    // RELACIONES (Si tienes campo persona_id)
    
    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    // SCOPES
    
    public function scopeActivos($query)
    {
        return $query->where('status', 'active');
    }
}