<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CitaMedica extends Model
{
    protected $table = 'citas_medicas';

    protected $primaryKey = 'id_cita';

    protected $fillable = [
        'id_paciente',
        'id_medico',
        'fecha_cita',
        'hora_cita',
        'motivo_consulta',
        'estado_cita',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha_cita' => 'date',
        ];
    }

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class, 'id_paciente', 'id_paciente');
    }

    public function medico(): BelongsTo
    {
        return $this->belongsTo(Medico::class, 'id_medico', 'id_medico');
    }

    public function registroClinico(): HasOne
    {
        return $this->hasOne(RegistroClinico::class, 'id_cita', 'id_cita');
    }

    public function horaFormateada(): string
    {
        return Carbon::parse($this->hora_cita)->format('g:i a');
    }

    public function fechaFormateada(): string
    {
        return $this->fecha_cita->locale('es')->isoFormat('D MMM');
    }

    public function fechaCompleta(): string
    {
        return $this->fecha_cita->locale('es')->isoFormat('dddd D [de] MMMM [del] YYYY');
    }

    public function estadoEtiqueta(): string
    {
        return match ($this->estado_cita) {
            'confirmada' => 'Confirmada',
            'pendiente' => 'Pendiente',
            'cancelada' => 'Cancelada',
            'completada' => 'Completada',
            'en_espera' => 'En espera',
            default => ucfirst($this->estado_cita),
        };
    }
}
