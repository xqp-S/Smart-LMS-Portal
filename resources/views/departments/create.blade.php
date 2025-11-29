@extends('layouts.dashboard')

@section('title', 'Add Department')
@section('page-title', 'Add New Department')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">Department Details</div>
                <div class="card-body">
                    <form action="{{ route('departments.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Department Name</label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Computer Science"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Department Code</label>
                            <input type="text" name="code" class="form-control" placeholder="e.g. CS" required>
                        </div>
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('departments.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-success text-white">Create</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
