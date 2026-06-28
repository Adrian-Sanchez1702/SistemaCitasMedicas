<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'id_rol',
    'nombre',
    'apellido_paterno',
    'apellido_materno',
    'email',
    'telefono',
    'password',
    'estado'
])]

#[Hidden([
    'password',
    'remember_token'
])]

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Nombre de la tabla.
     */
    protected $table = 'usuarios';

    /**
     * Llave primaria.
     */
    protected $primaryKey = 'id_usuario';

    /**
     * Conversión de atributos.
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'estado' => 'boolean',
        ];
    }

    /**
     * Relación con Rol.
     */
    public function rol()
    {
        return $this->belongsTo(Rol::class, 'id_rol', 'id_rol');
    }

    public function getNameAttribute()
    {
        return $this->nombre;
    }
    
}