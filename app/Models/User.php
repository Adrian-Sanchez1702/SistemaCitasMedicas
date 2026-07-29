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

    public function paciente()
    {
        return $this->hasOne(Paciente::class, 'id_usuario', 'id_usuario');
    }

    public function medico()
    {
        return $this->hasOne(Medico::class, 'id_usuario', 'id_usuario');
    }

    public function auditorias()
    {
        return $this->hasMany(AuditoriaActividad::class, 'id_usuario', 'id_usuario');
    }

    public function getNameAttribute()
    {
        return $this->nombre;
    }

    public function nombreCompleto(): string
    {
        return trim("{$this->nombre} {$this->apellido_paterno} {$this->apellido_materno}");
    }

    public function iniciales(): string
    {
        $n = mb_substr($this->nombre, 0, 1);
        $a = mb_substr($this->apellido_paterno, 0, 1);

        return strtoupper($n.$a);
    }

    public function esAdministrador(): bool
    {
        return $this->rol?->nombre === 'Administrador';
    }

    public function esMedico(): bool
    {
        return $this->rol?->nombre === 'Medico';
    }

    public function esPaciente(): bool
    {
        return $this->rol?->nombre === 'Paciente';
    }
}