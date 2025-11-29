@extends('layouts.dashboard')

@section('title', 'Departments')
@section('page-title', 'Manage Departments')

@section('page-actions')
    <a href="{{ route('departments.create') }}" class="btn btn-primary text-white">
        <i class="fas fa-plus"></i> Add Department
    </a>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <i class="fas fa-building me-2"></i> Departments List
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Courses Count</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($departments as $dept)
                            <tr>
                                <td class="fw-bold text-primary">{{ $dept->code }}</td>
                                <td class="fw-bold">{{ $dept->name }}</td>
                                <td>
                                    <span class="badge bg-secondary">{{ $dept->courses_count }} Courses</span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('departments.edit', $dept->id) }}"
                                            class="btn btn-sm btn-primary text-white">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>

                                        <form action="{{ route('departments.destroy', $dept->id) }}" method="POST"
                                            onsubmit="return confirm('Delete this department? All linked courses will also be deleted.');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger text-white">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">No departments found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
