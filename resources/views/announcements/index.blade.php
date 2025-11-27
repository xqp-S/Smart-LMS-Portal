@extends('layouts.dashboard')

@section('title', 'Announcements')
@section('page-title', 'Announcements')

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
                                    <span class="text-muted small">
                                        <i class="fas fa-bullhorn me-1"></i> 
                                        {{ $course->announcements_count ?? $course->announcements->count() }} Announcements
                                        @if(Auth::user()->isStudent() && isset($course->unread_announcements_count) && $course->unread_announcements_count > 0)
                                            <span class="badge bg-danger ms-1">{{ $course->unread_announcements_count }} New</span>
                                        @endif
                                    </span>
                                    <a href="{{ route('announcements.index', ['course_id' => $course->id]) }}" class="btn btn-outline-primary btn-sm stretched-link">
                                        View Announcements <i class="fas fa-arrow-right ms-1"></i>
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

        {{-- STATE 2: ANNOUNCEMENTS LIST FOR SELECTED COURSE --}}
        @else
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <a href="{{ route('announcements.index') }}" class="text-decoration-none text-muted small mb-1 d-block">
                        <i class="fas fa-arrow-left me-1"></i> Back to Courses
                    </a>
                    <h4 class="mb-0">
                        <span class="text-primary">{{ $selectedCourse->title }}</span> 
                        <span class="text-muted fw-light">Announcements</span>
                    </h4>
                </div>
                @if (Auth::user()->isInstructor())
                    <button class="btn btn-primary" data-coreui-toggle="modal" data-coreui-target="#createAnnouncementModal">
                        <i class="fas fa-plus me-1"></i> New Announcement
                    </button>

                    {{-- Create Announcement Modal --}}
                    <div class="modal fade" id="createAnnouncementModal" tabindex="-1">
                        <div class="modal-dialog">
                            <form action="{{ route('announcements.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="course_id" value="{{ $selectedCourse->id }}">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Post Announcement</h5>
                                        <button type="button" class="btn-close" data-coreui-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Title</label>
                                            <input type="text" name="title" class="form-control" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Content</label>
                                            <textarea name="content" class="form-control" rows="5" required></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Post</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            </div>

            <div class="row">
                <div class="col-12">
                    @forelse($announcements as $announcement)
                        <div class="card shadow-sm mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h5 class="card-title text-primary mb-1">{{ $announcement->title }}</h5>
                                    @if(Auth::user()->isInstructor())
                                        <form action="{{ route('announcements.destroy', $announcement->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link text-danger p-0">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                                <h6 class="card-subtitle mb-3 text-muted small">
                                    Posted {{ $announcement->created_at->diffForHumans() }}
                                </h6>
                                <p class="card-text" style="white-space: pre-wrap;">{{ $announcement->content }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="alert alert-light text-center border py-5">
                            <div class="mb-2"><i class="fas fa-bullhorn fa-2x text-gray-300"></i></div>
                            <p class="mb-0 text-muted">No announcements posted yet.</p>
                        </div>
                    @endforelse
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
