@extends('layouts.dashboard')
@section('title', 'Student Dashboard')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">My Courses</h5>
                <p>{{ $coursesCount ?? 0 }} enrolled courses</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">Assignments</h5>
                <p>{{ $pendingAssignments ?? 0 }} pending</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Progress</h5>
                <p>{{ $overallProgress ?? 0 }}% completed</p>
            </div>
        </div>
    </div>
</div>
@endsection
