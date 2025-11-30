@extends('layouts.dashboard')

@section('title', 'All Users')
@section('page-title', 'User Management')

@section('page-actions')
    <a href="{{ route('users.create') }}" class="btn btn-primary text-white">
        <i class="fas fa-user-plus"></i> Add New User
    </a>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <i class="fas fa-users me-2"></i> Users List
        </div>
        <div class="card-body">
            {{-- Search & Filter Form --}}
            <form action="{{ route('users.index') }}" method="GET" class="row g-3 mb-4">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Search by Name, ID, or Email" value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="role" class="form-select">
                        <option value="">All Roles</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="instructor" {{ request('role') == 'instructor' ? 'selected' : '' }}>Instructor</option>
                        <option value="student" {{ request('role') == 'student' ? 'selected' : '' }}>Student</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Filter
                    </button>
                </div>
                @if(request()->anyFilled(['search', 'role']))
                    <div class="col-md-2">
                        <a href="{{ route('users.index') }}" class="btn btn-secondary w-100">
                            <i class="fas fa-times"></i> Clear
                        </a>
                    </div>
                @endif
            </form>

            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Joined</th>
                            {{-- Fixed width to prevent button stacking --}}
                            <th class="text-center" style="width: 200px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td class="fw-bold">{{ $user->Academic_ID }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if ($user->role === 'admin')
                                        <span class="badge bg-danger">Admin</span>
                                    @elseif($user->role === 'instructor')
                                        <span class="badge bg-warning text-dark">Instructor</span>
                                    @else
                                        <span class="badge bg-success">Student</span>
                                    @endif
                                </td>
                                <td>{{ $user->created_at->format('M d, Y') }}</td>
                                
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        
                                        {{-- Edit Button (Blue) --}}
                                        <a href="{{ route('users.edit', $user->Academic_ID) }}" 
                                           class="btn btn-sm btn-primary text-white">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>

                                        {{-- Delete Button --}}
                                        @if (Auth::user()->Academic_ID !== $user->Academic_ID)
                                            <form action="{{ route('users.destroy', $user->Academic_ID) }}" method="POST" 
                                                  onsubmit="return confirm('Are you sure you want to delete {{ $user->name }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger text-white">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        @else
                                            {{-- Disabled button for self --}}
                                            <button class="btn btn-sm btn-secondary disabled" title="You cannot delete yourself">
                                                <i class="fas fa-user-lock"></i>
                                            </button>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection