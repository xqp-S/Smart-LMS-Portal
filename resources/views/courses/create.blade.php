@extends('layouts.dashboard')

@section('title', 'Create Course')
@section('page-title', 'Create New Course')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-plus-circle me-2"></i> Course Details
                </div>
                <div class="card-body">

                    {{-- Display Validation Errors --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('courses.store') }}" method="POST">
                        @csrf

                        {{-- Row 1: Title & Code --}}
                        <div class="row mb-3">
                            <div class="col-md-8">
                                <label for="title" class="form-label fw-bold">Course Title</label>
                                <input type="text" name="title" id="title" class="form-control"
                                    placeholder="e.g. Advanced Laravel" value="{{ old('title') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="course_code" class="form-label fw-bold">Course Code</label>
                                <input type="text" name="course_code" id="course_code" class="form-control"
                                    placeholder="e.g. CS501" value="{{ old('course_code') }}" required>
                            </div>
                        </div>

                        {{-- Row 2: Classroom & Type (NEW FIELDS) --}}
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="classroom" class="form-label fw-bold">Classroom / Location</label>
                                <input type="text" name="classroom" id="classroom" class="form-control"
                                    placeholder="e.g. Room 101 or Online" value="{{ old('classroom') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="course_type" class="form-label fw-bold">Course Type</label>
                                <select name="course_type" id="course_type" class="form-select" required>
                                    <option value="" disabled selected>Select Type...</option>
                                    <option value="theory" {{ old('course_type') == 'theory' ? 'selected' : '' }}>Theory
                                    </option>
                                    <option value="lab" {{ old('course_type') == 'lab' ? 'selected' : '' }}>Lab</option>
                                </select>
                            </div>
                        </div>

                        {{-- Row 3: Description --}}
                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold">Description</label>
                            <textarea name="description" id="description" class="form-control" rows="4"
                                placeholder="Brief summary of the course...">{{ old('description') }}</textarea>
                        </div>

                        {{-- Row 4: Instructor ID (ONLY FOR ADMIN) --}}
                        @if (Auth::user()->isAdmin())
                            <div class="mb-4">
                                <label for="instructor_id" class="form-label fw-bold text-danger">Assign Instructor
                                    (ID)</label>
                                <input type="text" name="instructor_id" id="instructor_id"
                                    class="form-control border-danger" placeholder="Enter Academic ID (e.g. 2000)"
                                    value="{{ old('instructor_id') }}" required>
                                <div class="form-text">As an Admin, you must manually specify who teaches this course.</div>
                            </div>
                        @endif

                        {{-- Actions --}}
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-success text-white">
                                <i class="fas fa-save me-1"></i> Save Course
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
