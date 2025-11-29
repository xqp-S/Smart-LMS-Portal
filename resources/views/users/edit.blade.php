@extends('layouts.dashboard')

@section('title', 'Edit User')
@section('page-title', 'Edit User: ' . $user->name)

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <i class="fas fa-edit me-2"></i> Edit Details
                </div>
                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Note: We use the update route with the User ID --}}
                    <form action="{{ route('users.update', $user->Academic_ID) }}" method="POST">
                        @csrf
                        @method('PUT') {{-- Required for Updates --}}

                        {{-- Academic ID (Read Only) --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">Academic ID</label>
                            <input type="text" class="form-control bg-light" value="{{ $user->Academic_ID }}" readonly
                                disabled>
                            <div class="form-text">ID cannot be changed.</div>
                        </div>

                        {{-- Role --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">Role</label>
                            <select name="role" class="form-select" required>
                                <option value="student" {{ $user->role == 'student' ? 'selected' : '' }}>Student</option>
                                <option value="instructor" {{ $user->role == 'instructor' ? 'selected' : '' }}>Instructor
                                </option>
                                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                        </div>

                        {{-- Name --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">Full Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}"
                                required>
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control"
                                value="{{ old('email', $user->email) }}" required>
                        </div>

                        <hr>
                        <h6 class="text-muted">Change Password (Optional)</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" name="password" class="form-control"
                                    placeholder="Leave blank to keep current">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirm New Password</label>
                                <input type="password" name="password_confirmation" class="form-control">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-3">
                            <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-warning">Update User</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
