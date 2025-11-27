@extends('layouts.dashboard')

@section('title', 'Submissions')
@section('page-title', 'Submissions')

@section('content')
<div class="row">
    <div class="col-12">
        
        {{-- STATE 1: COURSE SELECTION LIST --}}
        @if(!isset($selectedCourse))
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">Select a Course</h4>
            </div>

            <div class="row">
                @forelse($courses as $course)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm hover-shadow transition-all">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="card-title text-primary mb-0">{{ $course->title }}</h5>
                                    <span class="badge bg-light text-dark border">{{ $course->course_code }}</span>
                                </div>
                                <p class="card-text text-muted small mb-3">
                                    {{ Str::limit($course->description, 80) }}
                                </p>
                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    @if(Auth::user()->isInstructor())
                                        @php
                                            $totalSubmissions = $course->assignments->sum('submissions_count');
                                        @endphp
                                        <span class="text-muted small">
                                            <i class="fas fa-file-alt me-1"></i> {{ $totalSubmissions }} Submissions
                                        </span>
                                    @endif
                                    <a href="{{ route('submissions.index', ['course_id' => $course->id]) }}" class="btn btn-outline-primary btn-sm stretched-link">
                                        View Submissions <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <i class="fas fa-info-circle me-2"></i> No courses found.
                        </div>
                    </div>
                @endforelse
            </div>

        {{-- STATE 2: SUBMISSIONS LIST FOR SELECTED COURSE --}}
        @else
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    @if(isset($selectedAssignmentId))
                        <a href="{{ route('submissions.index', ['course_id' => $selectedCourse->id]) }}" class="text-decoration-none text-muted small mb-1 d-block">
                            <i class="fas fa-arrow-left me-1"></i> Back to All Course Submissions
                        </a>
                        <h4 class="mb-0">
                            <span class="text-primary">{{ $selectedCourse->assignments->first()->title }}</span> 
                            <span class="text-muted fw-light">Submissions</span>
                        </h4>
                    @else
                        <a href="{{ route('submissions.index') }}" class="text-decoration-none text-muted small mb-1 d-block">
                            <i class="fas fa-arrow-left me-1"></i> Back to Courses
                        </a>
                        <h4 class="mb-0">
                            <span class="text-primary">{{ $selectedCourse->title }}</span> 
                            <span class="text-muted fw-light">Submissions</span>
                        </h4>
                    @endif
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 25%;">Assignment</th>
                                    <th style="width: 20%;">Student</th>
                                    <th style="width: 15%;">Submitted</th>
                                    <th style="width: 10%;">File</th>
                                    <th style="width: 15%;">Grade</th>
                                    <th style="width: 15%;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $submissionCount = 0; @endphp
                                @foreach($selectedCourse->assignments as $assignment)
                                    @foreach($assignment->submissions as $submission)
                                        @php $submissionCount++; @endphp
                                        <tr>
                                            <td>
                                                <a href="{{ route('assignments.show', $assignment->id) }}" class="fw-bold text-decoration-none text-dark">
                                                    {{ $assignment->title }}
                                                </a>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar avatar-sm bg-secondary text-white me-2 rounded-circle d-flex justify-content-center align-items-center" style="width: 30px; height: 30px;">
                                                        {{ substr($submission->student->name, 0, 1) }}
                                                    </div>
                                                    {{ $submission->student->name }}
                                                </div>
                                            </td>
                                            <td>
                                                <small class="text-muted" title="{{ $submission->created_at }}">
                                                    {{ $submission->created_at->diffForHumans() }}
                                                </small>
                                            </td>
                                            <td>
                                                <a href="{{ route('submissions.download', $submission->id) }}"
                                                    class="btn btn-sm btn-light border">
                                                    <i class="fas fa-file-download text-danger"></i>
                                                </a>
                                            </td>
                                            <td>
                                                @if ($submission->grade)
                                                    <span class="badge bg-success">{{ $submission->grade }} / {{ $assignment->max_score }}</span>
                                                @else
                                                    <span class="badge bg-warning text-dark">Pending</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if(Auth::user()->isInstructor())
                                                    <button class="btn btn-sm btn-primary" data-coreui-toggle="modal"
                                                        data-coreui-target="#gradeModal{{ $submission->id }}">
                                                        Grade
                                                    </button>

                                                    {{-- Grade Modal --}}
                                                    <div class="modal fade" id="gradeModal{{ $submission->id }}" tabindex="-1">
                                                        <div class="modal-dialog">
                                                            <form action="{{ route('submissions.update', $submission->id) }}" method="POST" enctype="multipart/form-data">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title">Grade Submission</h5>
                                                                        <button type="button" class="btn-close" data-coreui-dismiss="modal"></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="mb-3">
                                                                            <label class="form-label">Score (Max: {{ $assignment->max_score }})</label>
                                                                            <input type="number" name="grade" class="form-control"
                                                                                max="{{ $assignment->max_score }}" step="0.01" required
                                                                                value="{{ $submission->grade }}">
                                                                        </div>
                                                                        <div class="mb-3">
                                                                            <textarea name="feedback" class="form-control" rows="3">{{ $submission->feedback }}</textarea>
                                                                        </div>
                                                                        <div class="mb-3">
                                                                            <label class="form-label">Feedback File (Optional)</label>
                                                                            <input type="file" name="feedback_file" class="form-control">
                                                                            @if($submission->feedback_file_path)
                                                                                <div class="mt-2 small">
                                                                                    Current File: 
                                                                                    <a href="{{ route('submissions.feedback.download', $submission->id) }}" target="_blank">
                                                                                        {{ $submission->feedback_original_filename }}
                                                                                    </a>
                                                                                </div>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Close</button>
                                                                        <button type="submit" class="btn btn-primary">Save Grade</button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                @else
                                                    <span class="text-muted small">No actions</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                @endforeach

                                @if($submissionCount === 0)
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <div class="mb-2"><i class="fas fa-inbox fa-2x text-gray-300"></i></div>
                                            No submissions found for this course.
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<style>
    .hover-shadow:hover {
        transform: translateY(-2px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
    .transition-all {
        transition: all 0.3s ease;
    }
</style>
@endsection
