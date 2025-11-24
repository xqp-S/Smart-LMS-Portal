@extends('layouts.dashboard')
@section('title', 'Instructor Dashboard')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5>My Courses</h5>
                <p>{{ $coursesCount ?? 0 }} courses</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5>Assignments to Grade</h5>
                <p>{{ $pendingGrades ?? 0 }} pending</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5>Student Progress</h5>
                <p>{{ $averageProgress ?? 0 }}% average</p>
            </div>
        </div>
    </div>
</div>
@endsection
