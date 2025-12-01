@extends('layouts.dashboard')

@section('page-title', 'Academic Settings')

@section('breadcrumb')
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item active">Settings</li>
    </ol>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            General Settings
        </div>
        <div class="card-body">
            <form action="{{ route('admin.settings.store') }}" method="POST">
                @csrf
                
                <div class="mb-3 form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="registration_open" name="registration_open" 
                        {{ \App\Models\Setting::getValue('registration_open') == '1' ? 'checked' : '' }}>
                    <label class="form-check-label" for="registration_open">Open Student Registration</label>
                    <div class="form-text">If enabled, students can register for new accounts.</div>
                </div>

                <div class="mb-3 form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="enrollment_open" name="enrollment_open" 
                        {{ \App\Models\Setting::getValue('enrollment_open') == '1' ? 'checked' : '' }}>
                    <label class="form-check-label" for="enrollment_open">Open Course Enrollment</label>
                    <div class="form-text">If enabled, students can enroll in courses.</div>
                </div>

                <div class="mb-3">
                    <label for="current_semester" class="form-label">Current Semester</label>
                    <select class="form-select" id="current_semester" name="current_semester">
                        <option value="">Select Semester</option>
                        @php
                            $savedSemester = \App\Models\Setting::getValue('current_semester');
                            $activeSemester = \App\Models\Semester::where('is_active', true)->first();
                            $selectedId = $savedSemester ?: ($activeSemester ? $activeSemester->id : null);
                        @endphp
                        @foreach($semesters as $semester)
                            <option value="{{ $semester->id }}" 
                                {{ $selectedId == $semester->id ? 'selected' : '' }}>
                                {{ $semester->id }} ({{ $semester->name }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="drop_deadline" class="form-label">Course Drop Deadline</label>
                    <input type="date" class="form-control" id="drop_deadline" name="drop_deadline"
                        value="{{ \App\Models\Setting::getValue('drop_deadline') }}">
                    <div class="form-text">Students cannot drop courses after this date.</div>
                </div>

                <button type="submit" class="btn btn-primary">Save Settings</button>
            </form>
        </div>
    </div>
@endsection
