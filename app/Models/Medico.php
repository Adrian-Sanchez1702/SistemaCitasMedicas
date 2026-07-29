<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medico extends Model
{
    protected $table = 'medicos';

    protected $primaryKey = 'id_medico';

    protected $fillable = [
        'id_usuario',
        'id_especialidad',
        'cedula_profesional',
        'horario_atencion',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_usuario');
    }

    public function especialidad(): BelongsTo
    {
        return $this->belongsTo(Especialidad::class, 'id_especialidad', 'id_especialidad');
    }

    public function citas(): HasMany
    {
        return $this->hasMany(CitaMedica::class, 'id_medico', 'id_medico');
    }

    public function registrosClinicos(): HasMany
    {
        return $this->hasMany(RegistroClinico::class, 'id_medico', 'id_medico');
    }

    public function nombreCompleto(): string
    {
        $u = $this->usuario;

        return trim("{$u->nombre} {$u->apellido_paterno} {$u->apellido_materno}");
    }

    public static function horariosDisponibles(): array
    {
        return ['09:00', '10:00', '11:00', '12:00', '16:00', '17:00'];
    }
}
