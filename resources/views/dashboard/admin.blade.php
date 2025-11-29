@extends('layouts.dashboard')

@section('title', 'Admin Dashboard')
@section('page-title', 'Admin Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white h-100 shadow-sm">
            <div class="card-body text-center">
                <i class="fas fa-users fa-3x mb-3 opacity-50"></i>
                <h5 class="card-title">Total Users</h5>
                <h2 class="mb-0">{{ $usersCount }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white h-100 shadow-sm">
            <div class="card-body text-center">
                <i class="fas fa-book-open fa-3x mb-3 opacity-50"></i>
                <h5 class="card-title">Total Courses</h5>
                <h2 class="mb-0">{{ $coursesCount }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white h-100 shadow-sm">
            <div class="card-body text-center">
                <i class="fas fa-pencil-alt fa-3x mb-3 opacity-50"></i>
                <h5 class="card-title">Assignments</h5>
                <h2 class="mb-0">{{ $assignmentsCount }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark h-100 shadow-sm">
            <div class="card-body text-center">
                <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                <h5 class="card-title">Submissions</h5>
                <h2 class="mb-0">{{ $submissionsCount }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <a href="{{ route('admin.users.create') }}" class="btn btn-outline-primary w-100 py-3">
                            <i class="fas fa-user-plus fa-2x mb-2 d-block"></i>
                            Add User
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.courses.create') }}" class="btn btn-outline-success w-100 py-3">
                            <i class="fas fa-plus-circle fa-2x mb-2 d-block"></i>
                            Add Course
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-info w-100 py-3">
                            <i class="fas fa-chart-bar fa-2x mb-2 d-block"></i>
                            View Reports
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.settings.index') }}" class="btn btn-outline-secondary w-100 py-3">
                            <i class="fas fa-cog fa-2x mb-2 d-block"></i>
                            Settings
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
