<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Paciente extends Model
{
    protected $table = 'pacientes';

    protected $primaryKey = 'id_paciente';

    protected $fillable = [
        'id_usuario',
        'fecha_nacimiento',
        'sexo',
        'direccion',
        'tipo_sangre',
        'alergias',
    ];

    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_usuario');
    }

    public function citas(): HasMany
    {
        return $this->hasMany(CitaMedica::class, 'id_paciente', 'id_paciente');
    }

    public function historialClinico(): HasOne
    {
        return $this->hasOne(HistorialClinico::class, 'id_paciente', 'id_paciente');
    }

    public function nombreCompleto(): string
    {
        $u = $this->usuario;

        return trim("{$u->nombre} {$u->apellido_paterno} {$u->apellido_materno}");
    }

    public function edad(): ?int
    {
        return $this->fecha_nacimiento
            ? Carbon::parse($this->fecha_nacimiento)->age
            : null;
    }

    public function iniciales(): string
    {
        $u = $this->usuario;
        $n = mb_substr($u->nombre, 0, 1);
        $a = mb_substr($u->apellido_paterno, 0, 1);

        return strtoupper($n.$a);
    }
}
