@extends('layouts.dashboard')

@section('title', 'Courses List')
@section('page-title', 'Courses')

{{-- Action Button: Add Course (Only for Admin/Instructor) --}}
@section('page-actions')
    @if (Auth::user()->isAdmin())
        <a href="{{ route('courses.create') }}" class="btn btn-primary text-white">
            <i class="fas fa-plus"></i> Add New Course
        </a>
    @endif
    {{-- Button for Student --}}
    @if (Auth::user()->isStudent())
        <a href="{{ route('courses.available') }}" class="btn btn-success text-white">
            <i class="fas fa-plus-circle"></i> Add Course
        </a>
    @endif
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <i class="fas fa-book-open me-2"></i> {{ Auth::user()->isAdmin() ? 'All Courses' : 'My Courses' }}
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Code</th>
                            <th>Title</th>
                            <th>Instructor</th>
                            <th>Department</th>
                            <th>Location</th>
                            <th>Type</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($courses as $course)
                            <tr>
                                {{-- 1. Course Code --}}
                                <td class="fw-bold text-primary">
                                    {{ $course->course_code }}
                                </td>

                                {{-- 2. Title --}}
                                <td class="fw-bold">
                                    {{ $course->title }}
                                </td>

                                {{-- 3. Instructor Name --}}
                                <td>
                                    <i class="fas fa-user-tie text-muted me-1"></i>
                                    {{ $course->instructor->name }}
                                </td>
                                {{-- 4. Department Name --}}
                                <td>
                                    @if($course->department)
                                        <span class="badge bg-secondary">{{ $course->department->code }}</span>
                                        <small class="d-block text-muted">{{ $course->department->name }}</small>
                                    @else
                                        <span class="text-muted fst-italic">None</span>
                                    @endif
                                    @if($course->semester)
                                        <span class="badge bg-info text-dark mt-1">{{ $course->semester->id }}</span>
                                    @endif
                                </td>

                                {{-- 5. Classroom (New) --}}
                                <td>
                                    {{ $course->classroom }}
                                </td>

                                {{-- 6. Course Type (New Badge Logic) --}}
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

                                {{-- 7. Actions --}}
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">

                                        {{-- View Button --}}
                                        <a href="{{ route('courses.show', $course->id) }}"
                                            class="btn btn-sm btn-primary text-white">
                                            View
                                        </a>

                                        {{-- Edit Button (Admin or Instructor) --}}
                                        @if (Auth::user()->isAdmin() || (Auth::user()->isInstructor() && Auth::user()->Academic_ID == $course->instructor_id))
                                            <a href="{{ route('courses.edit', $course->id) }}"
                                                class="btn btn-sm btn-warning text-dark">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endif

                                        {{-- Drop Button (Student Only) --}}
                                        @if (Auth::user()->isStudent())
                                            <form action="{{ route('courses.drop', $course->id) }}" method="POST"
                                                onsubmit="return confirm('Drop this course?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>

                                            {{-- Enroll Button (If NOT Enrolled) --}}
                                        @endif

                                        {{-- Delete Button (Admin Only) --}}
                                        @if (Auth::user()->isAdmin())
                                            <form action="{{ route('courses.destroy', $course->id) }}" method="POST"
                                                onsubmit="return confirm('Delete this course permanently?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger text-white">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fas fa-folder-open fa-3x mb-3"></i><br>
                                    No courses found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
