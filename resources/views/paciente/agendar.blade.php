@extends('layouts.medical')

@section('title', 'Agendar cita médica')
@section('sidebar')
    <p class="sidebar-section">Panel</p>
    <nav class="sidebar-nav">
        <a href="{{ route('paciente.dashboard') }}" class="sidebar-link">
            <i class="fas fa-th-large"></i> Inicio
        </a>
        <a href="{{ route('paciente.citas.agendar') }}" class="sidebar-link active">
            <i class="fas fa-calendar-plus"></i> Agendar cita
        </a>
        <a href="{{ route('paciente.citas') }}" class="sidebar-link">
            <i class="fas fa-calendar-alt"></i> Mis citas
        </a>
    </nav>
    <p class="sidebar-section">Cuenta</p>
    <nav class="sidebar-nav">
        <a href="{{ route('profile.edit') }}" class="sidebar-link">
            <i class="fas fa-user-circle"></i> Mi perfil
        </a>
    </nav>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title" style="text-transform:none;font-size:22px;">Agendar cita médica</h1>
        <p class="page-subtitle">Selecciona fecha, horario y el médico de tu agrado</p>
    </div>
</div>

@if($errors->any())
    <div class="alert-error" style="margin-bottom:16px;">
        @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
    </div>
@endif

<div class="agendar-grid">
    <div class="card">
        <div class="card-header">
            <div class="card-header-left"><i class="fas fa-stethoscope"></i> Médicos</div>
            <div class="search-input">
                <i class="fas fa-search"></i>
                <input type="text" id="buscar-medico" placeholder="Buscar médico">
            </div>
        </div>
        <div class="card-body">
            <ul class="doctor-list" id="doctor-list">
                @foreach($medicos as $medico)
                <li>
                    <a href="{{ route('paciente.citas.agendar', ['medico' => $medico->id_medico, 'mes' => $mes, 'anio' => $anio, 'fecha' => $fecha]) }}"
                       class="doctor-item {{ $medicoSeleccionado?->id_medico === $medico->id_medico ? 'selected' : '' }}"
                       data-name="{{ strtolower($medico->nombreCompleto()) }}">
                        <div class="doctor-avatar">{{ substr($medico->usuario->nombre, 0, 1) }}{{ substr($medico->usuario->apellido_paterno, 0, 1) }}</div>
                        <div>
                            <div class="doctor-name">{{ $medico->nombreCompleto() }}</div>
                            <div class="doctor-specialty">{{ $medico->especialidad?->nombre_especialidad ?? 'Médico general' }}</div>
                        </div>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-header-left">
                <i class="fas fa-calendar"></i>
                {{ \Carbon\Carbon::create($anio, $mes)->locale('es')->isoFormat('MMMM YYYY') }}
            </div>
            <div style="display:flex;gap:8px;">
                <a href="{{ route('paciente.citas.agendar', ['medico' => $medicoSeleccionado?->id_medico, 'mes' => $mes == 1 ? 12 : $mes - 1, 'anio' => $mes == 1 ? $anio - 1 : $anio, 'fecha' => $fecha]) }}" class="action-btn"><i class="fas fa-chevron-left"></i></a>
                <a href="{{ route('paciente.citas.agendar', ['medico' => $medicoSeleccionado?->id_medico, 'mes' => $mes == 12 ? 1 : $mes + 1, 'anio' => $mes == 12 ? $anio + 1 : $anio, 'fecha' => $fecha]) }}" class="action-btn"><i class="fas fa-chevron-right"></i></a>
            </div>
        </div>
        <div class="card-body">
            @php
                $firstDay = \Carbon\Carbon::create($anio, $mes, 1);
                $daysInMonth = $firstDay->daysInMonth;
                $startDow = $firstDay->dayOfWeekIso;
            @endphp
            <div class="calendar-grid">
                @foreach(['L','M','M','J','V','S','D'] as $d)
                    <div class="calendar-day-header">{{ $d }}</div>
                @endforeach
                @for($i = 1; $i < $startDow; $i++)
                    <div></div>
                @endfor
                @for($day = 1; $day <= $daysInMonth; $day++)
                    @php
                        $dateStr = sprintf('%04d-%02d-%02d', $anio, $mes, $day);
                        $isPast = \Carbon\Carbon::parse($dateStr)->isPast() && !\Carbon\Carbon::parse($dateStr)->isToday();
                        $isSelected = $fecha === $dateStr;
                        $hasCitas = in_array($day, $fechasConCitas);
                    @endphp
                    @if($isPast)
                        <div class="calendar-day disabled">{{ $day }}</div>
                    @else
                        <a href="{{ route('paciente.citas.agendar', ['medico' => $medicoSeleccionado?->id_medico, 'mes' => $mes, 'anio' => $anio, 'fecha' => $dateStr, 'hora' => $hora]) }}"
                           class="calendar-day {{ $isSelected ? 'selected' : '' }} {{ $hasCitas && !$isSelected ? 'has-citas' : '' }}">
                            {{ $day }}
                        </a>
                    @endif
                @endfor
            </div>
            <div class="calendar-legend">
                <span><span class="legend-dot" style="background:#1a6fc4;"></span> Seleccionado</span>
                <span><span class="legend-dot" style="background:#e3f0fc;"></span> Con citas</span>
                <span><span class="legend-dot" style="background:#e2e8f0;"></span> No disponible</span>
            </div>
        </div>
    </div>

    @if($medicoSeleccionado)
    <div class="card">
        <div class="card-header">
            <div class="card-header-left">
                <i class="fas fa-clock"></i>
                Horarios - {{ \Carbon\Carbon::parse($fecha)->locale('es')->isoFormat('dddd D [de] MMM') }}
            </div>
        </div>
        <div class="card-body">
            <div class="time-slots">
                @foreach($horarios as $slot)
                    @php $ocupado = in_array($slot, $horariosOcupados); @endphp
                    <a href="{{ route('paciente.citas.agendar', ['medico' => $medicoSeleccionado->id_medico, 'mes' => $mes, 'anio' => $anio, 'fecha' => $fecha, 'hora' => $slot]) }}"
                       class="time-slot {{ $hora === $slot ? 'selected' : '' }} {{ $ocupado ? 'occupied' : '' }}">
                        {{ $slot }}
                    </a>
                @endforeach
            </div>
            <p style="font-size:12px;color:#94a3b8;margin-top:12px;">
                <i class="fas fa-info-circle"></i> Los horarios tachados ya están reservados
            </p>
        </div>
    </div>
    @endif

    @if($medicoSeleccionado && $hora)
    <div class="agendar-full">
        <div class="summary-box">
            <i class="fas fa-check-circle"></i>
            Resumen de tu cita — {{ \Carbon\Carbon::parse($fecha)->locale('es')->isoFormat('dddd D [de] MMMM [del] YYYY') }}
            a las {{ \Carbon\Carbon::parse($hora)->format('g a') }} con {{ $medicoSeleccionado->nombreCompleto() }}
        </div>
        <form method="POST" action="{{ route('paciente.citas.store') }}">
            @csrf
            <input type="hidden" name="id_medico" value="{{ $medicoSeleccionado->id_medico }}">
            <input type="hidden" name="fecha_cita" value="{{ $fecha }}">
            <input type="hidden" name="hora_cita" value="{{ $hora }}:00">
            <button type="submit" class="btn-outline" style="padding:12px 28px;">
                <i class="fas fa-calendar-check"></i> Confirmar cita
            </button>
        </form>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.getElementById('buscar-medico')?.addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#doctor-list .doctor-item').forEach(el => {
        el.closest('li').style.display = el.dataset.name.includes(q) ? '' : 'none';
    });
});
</script>
@endpush
