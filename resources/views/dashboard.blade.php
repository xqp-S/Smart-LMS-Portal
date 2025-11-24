@extends('layouts.dashboard')

@section('page-title', 'Dashboard')

@section('breadcrumb')
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
    </ol>
@endsection

@section('content')
    <div class="row g-4">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <div class="text-muted small">Courses</div>
                            <div class="h4 mb-0">{{ $coursesCount ?? 8 }}</div>
                        </div>
                        <div class="ms-auto">
                            <span class="badge bg-primary rounded-pill">View</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <div class="text-muted small">Assignments</div>
                            <div class="h4 mb-0">{{ $assignmentsCount ?? 27 }}</div>
                        </div>
                        <div class="ms-auto">
                            <span class="badge bg-warning text-dark rounded-pill">Due</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <div class="text-muted small">Submissions</div>
                            <div class="h4 mb-0">{{ $submissionsCount ?? 142 }}</div>
                        </div>
                        <div class="ms-auto">
                            <span class="badge bg-success rounded-pill">Recent</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <div class="text-muted small">Users</div>
                            <div class="h4 mb-0">{{ $usersCount ?? 56 }}</div>
                        </div>
                        <div class="ms-auto">
                            <span class="badge bg-info text-dark rounded-pill">Members</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12 col-lg-8">
            <div class="card">
                <div class="card-header">Recent Activity</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>When</th>
                                    <th>User</th>
                                    <th>Action</th>
                                    <th>Context</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentActivity ?? [
                                    ['when' => '2m ago','user'=>'Alice','action'=>'Submitted','context'=>'Assignment 3'],
                                    ['when' => '1h ago','user'=>'Bob','action'=>'Enrolled','context'=>'CS101'],
                                    ['when' => 'Yesterday','user'=>'Carol','action'=>'Uploaded','context'=>'Lecture 5 Material']
                                ] as $act)
                                    <tr>
                                        <td class="align-middle">{{ $act['when'] }}</td>
                                        <td class="align-middle">{{ $act['user'] }}</td>
                                        <td class="align-middle">{{ $act['action'] }}</td>
                                        <td class="align-middle">{{ $act['context'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card">
                <div class="card-header">Quick Links</div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('courses.index') }}" class="list-group-item list-group-item-action">All Courses</a>
                    <a href="{{ route('assignments.index') }}" class="list-group-item list-group-item-action">All Assignments</a>
                    <a href="{{ route('submissions.index') }}" class="list-group-item list-group-item-action">Submissions</a>
                    <a href="{{ route('materials.index') }}" class="list-group-item list-group-item-action">Materials</a>
                </div>
            </div>
        </div>
    </div>

@endsection
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
