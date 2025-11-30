@extends('layouts.dashboard')

@section('title', 'Edit Semester')
@section('page-title', 'Edit Semester')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <i class="fas fa-edit me-2"></i> Edit Semester: {{ $semester->name }}
                </div>
                <div class="card-body">
                    
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('semesters.update', $semester->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-bold">Semester ID</label>
                            <input type="text" class="form-control" value="{{ $semester->id }}" disabled>
                            <div class="form-text">ID cannot be changed.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Name</label>
                            <input type="text" name="name" class="form-control" value="{{ $semester->name }}" required>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Start Date</label>
                                <input type="date" name="start_date" class="form-control" value="{{ $semester->start_date->format('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">End Date</label>
                                <input type="date" name="end_date" class="form-control" value="{{ $semester->end_date->format('Y-m-d') }}" required>
                            </div>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" name="is_active" id="is_active" value="1" {{ $semester->is_active ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold" for="is_active">Set as Active Semester</label>
                            <div class="form-text text-warning">Setting this to active will deactivate any other active semester.</div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('semesters.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-warning">Update Semester</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
