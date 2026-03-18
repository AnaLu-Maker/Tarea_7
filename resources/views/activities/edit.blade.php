@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <h2 class="mb-1">Editar Actividad</h2>
        <p class="text-muted mb-4">Materia: <strong>{{ $subject->name }}</strong></p>
        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('activities.update', [$subject, $activity]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tipo de actividad <span class="text-danger">*</span></label>
                        <select name="type" class="form-select" required>
                            @foreach($types as $type)
                                <option value="{{ $type }}"
                                    {{ old('type', $activity->type) == $type ? 'selected' : '' }}>
                                    {{ ucfirst(str_replace('_', ' ', $type)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Calificación (0–100) <span class="text-danger">*</span></label>
                        <input type="number" name="grade" class="form-control"
                               min="0" max="100" step="0.01"
                               value="{{ old('grade', $activity->grade) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Fecha <span class="text-danger">*</span></label>
                        <input type="date" name="date" class="form-control"
                               value="{{ old('date', $activity->date->format('Y-m-d')) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Notas <span class="text-muted fw-normal">(opcional)</span></label>
                        <textarea name="notes" class="form-control" rows="3">{{ old('notes', $activity->notes) }}</textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                        <a href="{{ route('subjects.show', $subject) }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection