@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <h2 class="mb-1">Nueva Actividad</h2>
        <p class="text-muted mb-4">Materia: <strong>{{ $subject->name }}</strong></p>
        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('activities.store', $subject) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tipo de actividad <span class="text-danger">*</span></label>
                        <select name="type" class="form-select" required>
                            <option value="">-- Selecciona un tipo --</option>
                            @foreach($types as $type)
                                <option value="{{ $type }}" {{ old('type') == $type ? 'selected' : '' }}>
                                    {{ ucfirst(str_replace('_', ' ', $type)) }}
                                </option>
                            @endforeach
                        </select>
                        @error('type')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nombre de la actividad <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}" placeholder="Ej: Tarea 1, Examen unidad 2..." required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Calificación (0–100) <span class="text-danger">*</span></label>
                        <input type="number" name="grade" class="form-control @error('grade') is-invalid @enderror"
                               min="0" max="100" step="0.01" value="{{ old('grade') }}" required>
                        @error('grade')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Fecha <span class="text-danger">*</span></label>
                        <input type="date" name="date" class="form-control @error('date') is-invalid @enderror"
                               value="{{ old('date') }}" required>
                        @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Notas <span class="text-muted fw-normal">(opcional)</span></label>
                        <textarea name="notes" class="form-control" rows="3"
                                  placeholder="Comentarios adicionales...">{{ old('notes') }}</textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">Guardar actividad</button>
                        <a href="{{ route('subjects.show', $subject) }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection