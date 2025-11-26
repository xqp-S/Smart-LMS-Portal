@extends('layouts.dashboard')

@section('title', 'Assignments')
@section('page-title', 'All Assignments')

@section('content')
    <div class="card">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <span class="fw-bold"><i class="fas fa-tasks me-2"></i> Assignments List</span>

            {{-- Create Button (Only for Instructor) --}}
            @if (Auth::user()->isInstructor())
                <a href="{{ route('assignments.create') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus"></i> New Assignment
                </a>
            @endif
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Course</th>
                            <th>Title</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assignments as $assignment)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $assignment->course->course_code }}</span></td>
                                <td class="fw-bold">{{ $assignment->title }}</td>
                                <td>{{ \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y') }}</td>
                                <td>
                                    {{-- Logic to check submission status could go here --}}
                                    <span class="badge bg-info">Open</span>
                                </td>
                                <td>
                                    <a href="{{ route('assignments.show', $assignment->id) }}"
                                        class="btn btn-sm btn-outline-dark">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No assignments found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
