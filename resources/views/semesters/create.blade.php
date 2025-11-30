@extends('layouts.dashboard')

@section('title', 'Create Semester')
@section('page-title', 'Create New Semester')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-plus-circle me-2"></i> Semester Details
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

                    <form action="{{ route('semesters.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold">Semester ID (e.g., 251 for Fall 2025)</label>
                            <input type="number" name="id" class="form-control" placeholder="YYS (Year + 1/2/3)" required>
                            <div class="form-text">Format: 2 digits for year + 1 digit for term (1=Fall, 2=Spring, 3=Summer)</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Name</label>
                            <input type="text" name="name" class="form-control" placeholder="e.g., Fall 2025" required>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Start Date</label>
                                <input type="date" name="start_date" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">End Date</label>
                                <input type="date" name="end_date" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" name="is_active" id="is_active" value="1">
                            <label class="form-check-label fw-bold" for="is_active">Set as Active Semester</label>
                            <div class="form-text text-warning">Setting this to active will deactivate the current active semester.</div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('semesters.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-success text-white">Create Semester</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
