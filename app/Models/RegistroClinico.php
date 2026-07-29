<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistroClinico extends Model
{
    protected $table = 'registros_clinicos';

    protected $primaryKey = 'id_registro';

    protected $fillable = [
        'id_historial',
        'id_medico',
        'id_cita',
        'peso',
        'estatura',
        'temperatura',
        'presion_arterial',
        'motivo_consulta',
        'diagnostico',
        'tratamiento',
        'medicamentos',
        'observaciones',
        'notas_medicas',
        'fecha',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
        ];
    }

    public function historial(): BelongsTo
    {
        return $this->belongsTo(HistorialClinico::class, 'id_historial', 'id_historial');
    }

    public function medico(): BelongsTo
    {
        return $this->belongsTo(Medico::class, 'id_medico', 'id_medico');
    }

    public function cita(): BelongsTo
    {
        return $this->belongsTo(CitaMedica::class, 'id_cita', 'id_cita');
    }
}
