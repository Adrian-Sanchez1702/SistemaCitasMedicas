<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HistorialClinico extends Model
{
    protected $table = 'historiales_clinicos';

    protected $primaryKey = 'id_historial';

    protected $fillable = [
        'id_paciente',
    ];

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class, 'id_paciente', 'id_paciente');
    }

    public function registros(): HasMany
    {
        return $this->hasMany(RegistroClinico::class, 'id_historial', 'id_historial')
            ->orderByDesc('fecha');
    }
}
