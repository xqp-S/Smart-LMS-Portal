@extends('layouts.dashboard')

@section('title', 'Gradebook')
@section('page-title', 'Gradebook')

@section('content')
<div class="row">
    <div class="col-12">
        
        {{-- STATE 1: COURSE SELECTION LIST --}}
        @if(!isset($selectedCourse))
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">Select a Course to View Gradebook</h4>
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
                                <div class="d-flex justify-content-end align-items-center mt-auto">
                                    <a href="{{ route('instructor.gradebook.index', ['course_id' => $course->id]) }}" class="btn btn-outline-primary btn-sm stretched-link">
                                        Open Gradebook <i class="fas fa-table ms-1"></i>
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

        {{-- STATE 2: GRADEBOOK MATRIX --}}
        @else
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <a href="{{ route('instructor.gradebook.index') }}" class="text-decoration-none text-muted small mb-1 d-block">
                        <i class="fas fa-arrow-left me-1"></i> Back to Courses
                    </a>
                    <h4 class="mb-0">
                        <span class="text-primary">{{ $selectedCourse->title }}</span> 
                        <span class="text-muted fw-light">Gradebook</span>
                    </h4>
                </div>
                <div>
                    <button class="btn btn-success btn-sm" onclick="window.print()">
                        <i class="fas fa-print me-1"></i> Print / Export PDF
                    </button>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover mb-0 align-middle text-center">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-start" style="min-width: 200px; position: sticky; left: 0; background: #f8f9fa; z-index: 10;">Student Name</th>
                                    @foreach($selectedCourse->assignments as $assignment)
                                        <th style="min-width: 100px;">
                                            <div class="small text-muted text-truncate" style="max-width: 150px;" title="{{ $assignment->title }}">
                                                {{ $assignment->title }}
                                            </div>
                                            <span class="badge bg-secondary rounded-pill">{{ $assignment->max_score }} pts</span>
                                        </th>
                                    @endforeach
                                    <th class="bg-light fw-bold" style="min-width: 100px;">Total %</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($selectedCourse->students as $student)
                                    @php
                                        $totalPointsEarned = 0;
                                        $totalMaxPoints = 0;
                                    @endphp
                                    <tr>
                                        <td class="text-start fw-bold" style="position: sticky; left: 0; background: #fff; z-index: 5;">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm bg-primary text-white me-2 rounded-circle d-flex justify-content-center align-items-center" style="width: 30px; height: 30px;">
                                                    {{ substr($student->name, 0, 1) }}
                                                </div>
                                                {{ $student->name }}
                                            </div>
                                        </td>
                                        
                                        @foreach($selectedCourse->assignments as $assignment)
                                            @php
                                                $submission = $gradeMatrix[$student->Academic_ID][$assignment->id] ?? null;
                                                $totalMaxPoints += $assignment->max_score;
                                                if ($submission && $submission->grade !== null) {
                                                    $totalPointsEarned += $submission->grade;
                                                }
                                            @endphp
                                            
                                            <td>
                                                @if($submission)
                                                    @if($submission->grade !== null)
                                                        <span class="fw-bold {{ $submission->grade < ($assignment->max_score * 0.6) ? 'text-danger' : 'text-success' }}">
                                                            {{ $submission->grade }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-warning text-dark" title="Submitted, not graded">?</span>
                                                    @endif
                                                @else
                                                    <span class="text-muted small">-</span>
                                                @endif
                                            </td>
                                        @endforeach

                                        {{-- TOTAL COLUMN --}}
                                        <td class="fw-bold bg-light">
                                            @if($totalMaxPoints > 0)
                                                @php $percentage = ($totalPointsEarned / $totalMaxPoints) * 100; @endphp
                                                <span class="{{ $percentage < 60 ? 'text-danger' : 'text-success' }}">
                                                    {{ round($percentage, 1) }}%
                                                </span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ $selectedCourse->assignments->count() + 2 }}" class="text-center py-5 text-muted">
                                            No students enrolled in this course.
                                        </td>
                                    </tr>
                                @endforelse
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
    /* Custom scrollbar for large tables */
    .table-responsive::-webkit-scrollbar {
        height: 8px;
    }
    .table-responsive::-webkit-scrollbar-track {
        background: #f1f1f1; 
    }
    .table-responsive::-webkit-scrollbar-thumb {
        background: #888; 
        border-radius: 4px;
    }
    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: #555; 
    }
</style>
@endsection
