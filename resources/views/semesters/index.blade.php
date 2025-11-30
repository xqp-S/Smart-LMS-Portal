@extends('layouts.dashboard')

@section('title', 'Semesters')
@section('page-title', 'Semester Management')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <span><i class="fas fa-calendar-alt me-2"></i> All Semesters</span>
            <a href="{{ route('semesters.create') }}" class="btn btn-light btn-sm text-primary fw-bold">
                <i class="fas fa-plus"></i> Add Semester
            </a>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($semesters as $semester)
                        <tr>
                            <td><strong>{{ $semester->id }}</strong></td>
                            <td>{{ $semester->name }}</td>
                            <td>{{ $semester->start_date->format('M d, Y') }}</td>
                            <td>{{ $semester->end_date->format('M d, Y') }}</td>
                            <td>
                                @if($semester->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('semesters.edit', $semester->id) }}" class="btn btn-sm btn-warning text-dark me-1">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('semesters.destroy', $semester->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger text-white">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No semesters found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
