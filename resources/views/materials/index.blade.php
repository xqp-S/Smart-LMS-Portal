@extends('layouts.dashboard')

@section('title', 'My Materials')
@section('page-title', 'Materials Manager')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-bold"><i class="fas fa-file-alt me-2"></i> Uploaded Files</span>
        
        {{-- Note: Usually materials are added via the Course Page, 
             but you can add a direct link here if you build a generic create page later --}}
        <a href="{{ route('courses.index') }}" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-plus"></i> Add via Course
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Document Title</th>
                        <th>Course</th>
                        <th>Type</th>
                        <th>Date Uploaded</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($materials as $material)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $material->title }}</div>
                            </td>
                            <td>
                                <span class="badge bg-info text-white">{{ $material->course->course_code }}</span>
                                <small class="d-block text-muted">{{ $material->course->title }}</small>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ strtoupper($material->file_type ?? 'FILE') }}</span>
                            </td>
                            <td>{{ $material->created_at->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ asset('storage/' . $material->file_path) }}" target="_blank" class="btn btn-sm btn-outline-dark" title="Download">
                                    <i class="fas fa-download"></i>
                                </a>
                                {{-- Add Delete Button if needed later --}}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-folder-open fa-3x mb-3 text-light"></i><br>
                                No materials found. Go to a <a href="{{ route('courses.index') }}">Course</a> to upload files.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection