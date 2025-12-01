@extends('layouts.dashboard')

@section('title', 'Available Courses')
@section('page-title', 'Course Catalog')

{{-- FIX: Put the button in the 'page-actions' section and close it properly --}}
@section('page-actions')
    <a href="{{ route('courses.index') }}" class="btn btn-secondary text-white">
        <i class="fas fa-arrow-left me-1"></i> Back to My Courses
    </a>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <i class="fas fa-globe me-2"></i> Courses Available to Join ({{ \App\Models\Semester::getActive()->id ?? 'No Active Semester' }})
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Code</th>
                            <th>Title</th>
                            <th>Instructor</th>
                            <th>Location</th>
                            <th>Type</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($courses as $course)
                            <tr>
                                <td class="fw-bold text-primary">{{ $course->course_code }}</td>
                                <td class="fw-bold">{{ $course->title }}</td>
                                <td>{{ $course->instructor->name }}</td>
                                <td>{{ $course->classroom }}</td>
                                <td>
                                    @if ($course->course_type == 'lab')
                                        <span class="badge bg-warning text-dark">
                                            <i class="fas fa-laptop-code me-1"></i> Lab
                                        </span>
                                    @else
                                        <span class="badge bg-info text-white">
                                            <i class="fas fa-layer-group me-1"></i> Theory
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('courses.enroll', $course->id) }}" method="POST">
                                        @csrf
                                        @if(\App\Models\Setting::getValue('enrollment_open') == '1')
                                            <button class="btn btn-sm btn-success text-white">
                                                <i class="fas fa-sign-in-alt me-1"></i> Enroll Now
                                            </button>
                                        @else
                                            <button class="btn btn-sm btn-secondary text-white" disabled>
                                                <i class="fas fa-lock me-1"></i> Enrollment Closed
                                            </button>
                                        @endif
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fas fa-check-circle fa-3x mb-3 text-success"></i><br>
                                    You have enrolled in all available courses!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
