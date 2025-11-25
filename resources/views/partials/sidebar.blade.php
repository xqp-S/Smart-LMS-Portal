@php $role = auth()->user()->role ?? 'student'; @endphp

<div class="sidebar border-end" id="sidebar">
    <div class="sidebar-header border-bottom">
        <div class="sidebar-brand d-flex align-items-center gap-2">
            <i class="fas fa-book-open fa-xl"></i>
            <span>LMS</span>
        </div>
    </div>


    <ul class="sidebar-nav">

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="">
                <i class="nav-icon fas fa-home"></i>
                <span>Dashboard</span>
            </a>
        </li>

 
        @if($role === 'student')
            <li class="nav-title">
                <i class="fas fa-graduation-cap me-2"></i>Student
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('courses.index*') ? 'active' : '' }}" href="{{route('courses.index')}}">
                    <i class="nav-icon fas fa-book"></i>
                    <span>My Courses</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('student.assignments*') ? 'active' : '' }}" href="">
                    <i class="nav-icon fas fa-pencil-alt"></i>
                    <span>Assignments</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('student.exams*') ? 'active' : '' }}" href="">
                    <i class="nav-icon fas fa-file-alt"></i>
                    <span>Exams</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('student.grades*') ? 'active' : '' }}" href="">
                    <i class="nav-icon fas fa-chart-pie"></i>
                    <span>My Grades</span>
                </a>
            </li>
        @endif

  
        @if($role === 'teacher')
            <li class="nav-title">
                <i class="fas fa-chalkboard-user me-2"></i>Teacher
            </li>

            <li class="nav-item nav-group">
                <a class="nav-link nav-group-toggle" href="#">
                    <i class="nav-icon fas fa-book-open"></i>
                    <span>Courses</span>
                </a>
                <ul class="nav-group-items">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('teacher.courses.index') ? 'active' : '' }}" href="">
                            <span class="nav-icon"><span class="nav-icon-bullet"></span></span>
                            <span>My Courses</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('teacher.courses.create') ? 'active' : '' }}" href="">
                            <span class="nav-icon"><span class="nav-icon-bullet"></span></span>
                            <span>Create Course</span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('teacher.assignments*') ? 'active' : '' }}" href="">
                    <i class="nav-icon fas fa-pencil-alt"></i>
                    <span>Assignments</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('teacher.submissions*') ? 'active' : '' }}" href="">
                    <i class="nav-icon fas fa-inbox"></i>
                    <span>Submissions</span>
                    <span class="badge bg-danger ms-auto">5</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('teacher.reports*') ? 'active' : '' }}" href="">
                    <i class="nav-icon fas fa-chart-bar"></i>
                    <span>Reports</span>
                </a>
            </li>
        @endif

        @if($role === 'admin')
            <li class="nav-title">
                <i class="fas fa-shield-alt me-2"></i>Admin
            </li>

            <li class="nav-item nav-group">
                <a class="nav-link nav-group-toggle" href="#">
                    <i class="nav-icon fas fa-users"></i>
                    <span>Users</span>
                </a>
                <ul class="nav-group-items">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.users.index') ? 'active' : '' }}" href="">
                            <span class="nav-icon"><span class="nav-icon-bullet"></span></span>
                            <span>All Users</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.users.create') ? 'active' : '' }}" href="">
                            <span class="nav-icon"><span class="nav-icon-bullet"></span></span>
                            <span>Add User</span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="nav-item nav-group">
                <a class="nav-link nav-group-toggle" href="#">
                    <i class="nav-icon fas fa-book-open"></i>
                    <span>Courses</span>
                </a>
                <ul class="nav-group-items">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.courses.index') ? 'active' : '' }}" href="">
                            <span class="nav-icon"><span class="nav-icon-bullet"></span></span>
                            <span>All Courses</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.courses.create') ? 'active' : '' }}" href="">
                            <span class="nav-icon"><span class="nav-icon-bullet"></span></span>
                            <span>Add Course</span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}" href="">
                    <i class="nav-icon fas fa-chart-bar"></i>
                    <span>Reports</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}" href="">
                    <i class="nav-icon fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </li>
        @endif

        <!-- Divider -->
        <li class="nav-title mt-4">Account</li>

        <!-- Profile -->
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('profile*') ? 'active' : '' }}" href="">
                <i class="nav-icon fas fa-user-circle"></i>
                <span>Profile</span>
            </a>
        </li>
        <!--log out-->
        <li class="nav-item">
    <a class="nav-link" href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class="nav-icon fas fa-sign-out-alt"></i>
        <span>Log out</span>
    </a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
</li>
    </ul>

    <!-- Sidebar Footer -->
    <div class="sidebar-footer border-top d-flex justify-content-between align-items-center p-3">
        <div class="d-flex align-items-center gap-2 flex-grow-1">
            <!-- <div class="avatar avatar-sm">
                <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=random" alt="{{ auth()->user()->name }}">
            </div> -->
            <div class="small">
                <div class="fw-bold">{{ auth()->user()->name }}</div>
                <div class="text-muted text-capitalize">{{ $role }}</div>
            </div>
        </div>
        <button class="sidebar-toggler btn btn-link p-0" type="button" data-coreui-toggle="collapse" data-coreui-target="#sidebar" aria-label="Toggle sidebar">
            <i class="fas fa-chevron-left"></i>
        </button>
    </div>
</div>