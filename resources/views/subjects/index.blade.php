@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Mis Materias</h2>
    <a href="{{ route('subjects.create') }}" class="btn btn-primary">+ Nueva Materia</a>
</div>

@if($subjects->isEmpty())
    <p class="text-muted">No tienes materias registradas aún.</p>
@else
<div class="row g-3">
    @foreach($subjects as $subject)
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="card-title">{{ $subject->name }}</h5>
                <p class="text-muted mb-1 small">{{ $subject->teacher ?? 'Sin profesor asignado' }}</p>
                <p class="text-muted mb-1 small">{{ $subject->schedule ?? 'Sin horario' }}</p>
                <span class="badge bg-secondary">{{ $subject->activities_count }} actividades</span>
            </div>
            <div class="card-footer d-flex gap-2 flex-wrap">
                <a href="{{ route('subjects.show', $subject) }}" class="btn btn-sm btn-primary">Ver calificaciones</a>
                <a href="{{ route('subjects.edit', $subject) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                <form action="{{ route('subjects.destroy', $subject) }}" method="POST"
                      onsubmit="return confirm('¿Seguro que deseas eliminar esta materia y todas sus actividades?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection