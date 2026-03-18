@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <h2 class="mb-4">Nueva Materia</h2>
        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('subjects.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nombre de la materia <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Profesor</label>
                        <input type="text" name="teacher" class="form-control"
                               value="{{ old('teacher') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Horario</label>
                        <input type="text" name="schedule" class="form-control"
                               placeholder="Ej: Lunes y Miércoles 10:00–12:00"
                               value="{{ old('schedule') }}">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="{{ route('subjects.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection