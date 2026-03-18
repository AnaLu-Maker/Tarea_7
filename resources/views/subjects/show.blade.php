@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h2 class="mb-0">{{ $subject->name }}</h2>
        <small class="text-muted">
            {{ $subject->teacher ?? '' }}
            {{ $subject->schedule ? '· '.$subject->schedule : '' }}
        </small>
    </div>
    <a href="{{ route('activities.create', $subject) }}" class="btn btn-success">+ Nueva Actividad</a>
</div>

@if($average !== null)
    <div class="alert alert-info">
        Promedio actual: <strong>{{ number_format($average, 1) }} / 100</strong>
    </div>
@endif

@if($activities->isEmpty())
    <p class="text-muted">Sin actividades registradas. Agrega una para comenzar.</p>
@else
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nombre</th>
                    <th>Tipo</th>
                    <th>Calificación</th>
                    <th>Fecha</th>
                    <th>Notas</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($activities as $activity)
                <tr>
                    <td>{{ $activity->name }}</td>
                    <td>
                        <span class="badge bg-primary">
                            {{ ucfirst(str_replace('_', ' ', $activity->type)) }}
                        </span>
                    </td>
                    <td><strong>{{ $activity->grade }}</strong></td>
                    <td>{{ $activity->date->format('d/m/Y') }}</td>
                    <td class="text-muted small">{{ $activity->notes ?? '—' }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('activities.edit', [$subject, $activity]) }}"
                               class="btn btn-sm btn-outline-secondary">Editar</a>
                            <form action="{{ route('activities.destroy', [$subject, $activity]) }}"
                                  method="POST" onsubmit="return confirm('¿Eliminar esta actividad?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<a href="{{ route('subjects.index') }}" class="btn btn-outline-secondary mt-3">← Volver a materias</a>
@endsection