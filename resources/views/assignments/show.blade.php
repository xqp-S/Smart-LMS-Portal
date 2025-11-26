@extends('layouts.dashboard')

@section('title', $assignment->title)
@section('page-title', 'Assignment Details')

@section('content')
    <div class="row">
        {{-- LEFT COLUMN: Assignment Instructions --}}
        <div class="col-md-8">
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                    <span class="fw-bold"><i class="fas fa-pencil-alt me-2"></i> {{ $assignment->title }}</span>
                    <span class="badge bg-dark text-white">Max Score: {{ $assignment->max_score }}</span>
                </div>
                <div class="card-body">
                    <h6 class="text-muted fw-bold">Description:</h6>
                    <p class="lead">{{ $assignment->description ?? 'No description provided.' }}</p>

                    <hr>
                    <div class="d-flex justify-content-between text-muted small">
                        <span><i class="fas fa-book me-1"></i> Course: {{ $assignment->course->title }}</span>
                        <span><i class="far fa-clock me-1"></i> Due:
                            {{ \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y - h:i A') }}</span>
                    </div>
                </div>
            </div>

            {{-- INSTRUCTOR VIEW: List of Submissions --}}
            @if (Auth::user()->isInstructor())
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <i class="fas fa-users me-2"></i> Student Submissions
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Student</th>
                                        <th>Submitted</th>
                                        <th>File</th>
                                        <th>Grade</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($submissions as $submission)
                                        <tr>
                                            <td>{{ $submission->student->name }}</td>
                                            <td>{{ $submission->created_at->diffForHumans() }}</td>
                                            <td>
                                                <a href="{{ asset('storage/' . $submission->file_path) }}" target="_blank"
                                                    class="btn btn-sm btn-outline-secondary">
                                                    <i class="fas fa-download"></i> View
                                                </a>
                                            </td>
                                            <td>
                                                @if ($submission->grade)
                                                    <span class="badge bg-success">{{ $submission->grade }} /
                                                        {{ $assignment->max_score }}</span>
                                                @else
                                                    <span class="badge bg-warning text-dark">Pending</span>
                                                @endif
                                            </td>
                                            <td>
                                                {{-- Grade Button (Triggers Modal) --}}
                                                <button class="btn btn-sm btn-primary" data-coreui-toggle="modal"
                                                    data-coreui-target="#gradeModal{{ $submission->id }}">
                                                    Grade
                                                </button>

                                                {{-- Grade Modal --}}
                                                <div class="modal fade" id="gradeModal{{ $submission->id }}"
                                                    tabindex="-1">
                                                    <div class="modal-dialog">
                                                        <form action="{{ route('submissions.update', $submission->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">Grade Submission</h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-coreui-dismiss="modal"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="mb-3">
                                                                        <label class="form-label">Score (Max:
                                                                            {{ $assignment->max_score }})</label>
                                                                        <input type="number" name="grade"
                                                                            class="form-control"
                                                                            max="{{ $assignment->max_score }}"
                                                                            step="0.01" required
                                                                            value="{{ $submission->grade }}">
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label">Feedback</label>
                                                                        <textarea name="feedback" class="form-control" rows="3">{{ $submission->feedback }}</textarea>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-coreui-dismiss="modal">Close</button>
                                                                    <button type="submit" class="btn btn-primary">Save
                                                                        Grade</button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">No submissions yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- RIGHT COLUMN: Student Submission Box --}}
        <div class="col-md-4">
            @if (Auth::user()->isStudent())
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <i class="fas fa-upload me-2"></i> Your Work
                    </div>
                    <div class="card-body">

                        @if ($userSubmission)
                            {{-- ALREADY SUBMITTED --}}
                            <div class="alert alert-success text-center">
                                <i class="fas fa-check-circle fa-2x mb-2"></i><br>
                                <strong>Submitted</strong><br>
                                <small>{{ $userSubmission->created_at->format('M d, Y h:i A') }}</small>
                            </div>

                            <div class="mb-3 text-center">
                                <a href="{{ asset('storage/' . $userSubmission->file_path) }}" target="_blank"
                                    class="btn btn-outline-dark btn-sm">
                                    <i class="fas fa-file-pdf text-danger me-1"></i> View My File
                                </a>
                            </div>

                            @if ($userSubmission->grade)
                                <hr>
                                <div class="text-center">
                                    <h5>Grade</h5>
                                    <span class="display-6 text-primary fw-bold">{{ $userSubmission->grade }}</span>
                                    <span class="text-muted">/ {{ $assignment->max_score }}</span>
                                    @if ($userSubmission->feedback)
                                        <div class="alert alert-light mt-3 text-start small border">
                                            <strong>Feedback:</strong><br>
                                            {{ $userSubmission->feedback }}
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="alert alert-warning text-center small">
                                    Waiting for grading...
                                </div>
                            @endif
                        @else
                            {{-- NOT SUBMITTED YET --}}
                            <form action="{{ route('submissions.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="assignment_id" value="{{ $assignment->id }}">

                                <div class="mb-3">
                                    <label for="file" class="form-label fw-bold">Upload File (PDF/Doc)</label>
                                    <input type="file" name="submission_file" id="file" class="form-control"
                                        required>
                                </div>

                                <button type="submit" class="btn btn-success w-100 text-white">
                                    <i class="fas fa-paper-plane me-1"></i> Turn In
                                </button>
                            </form>
                        @endif

                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
