@php $role = auth()->user()->role ?? 'student'; @endphp

<div class="sidebar sidebar-light border-end" id="sidebar">

    {{-- 1. HEADER --}}
    <div class="sidebar-header border-bottom">
        <div class="sidebar-brand d-flex align-items-center gap-2">
            <i class="fas fa-book-open fa-xl text-primary"></i>
            <span class="fw-bold">LMS Portal</span>
        </div>
    </div>

    {{-- 2. NAVIGATION --}}
    <ul class="sidebar-nav" data-coreui="navigation" data-simplebar>

        {{-- COMMON: Dashboard --}}
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="nav-icon fas fa-home"></i>
                <span>Dashboard</span>
            </a>
        </li>
        
        {{-- COMMON: Notifications --}}
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('notifications.index') ? 'active' : '' }}" href="{{ route('notifications.index') }}">
                <i class="nav-icon fas fa-bell"></i>
                <span>Notifications</span>
                @php
                    $unreadCount = auth()->user()->unreadNotifications->count();
                @endphp
                @if($unreadCount > 0)
                    <span class="badge badge-sm bg-danger ms-auto">{{ $unreadCount }}</span>
                @endif
            </a>
        </li>

        {{-- ========================================== --}}
        {{-- STUDENT MENU --}}
        {{-- ========================================== --}}
        @if ($role === 'student')
            <li class="nav-title">
                <i class="fas fa-graduation-cap me-2"></i>Student
            </li>

            {{-- My Courses --}}
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('courses.index*') ? 'active' : '' }}"
                    href="{{ route('courses.index') }}">
                    <i class="nav-icon fas fa-book"></i>
                    <span>My Courses</span>
                </a>
            </li>

            {{-- Assignments --}}
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('assignments.*') ? 'active' : '' }}"
                    href="{{ route('assignments.index') }}">
                    <i class="nav-icon fas fa-pencil-alt"></i>
                    <span>Assignments</span>
                </a>
            </li>



            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('student.grades.index') ? 'active' : '' }}"
                    href="{{ route('student.grades.index') }}">
                    <i class="nav-icon fas fa-chart-pie"></i>
                    <span>My Grades</span>
                </a>
            </li>

            {{-- NEW: Calendar --}}
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('student.calendar*') ? 'active' : '' }}"
                    href="{{ route('student.calendar.index') }}">
                    <i class="nav-icon fas fa-calendar-alt"></i>
                    <span>Calendar</span>
                </a>
            </li>

            {{-- NEW: Attendance --}}
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('student.attendance*') ? 'active' : '' }}"
                    href="{{ route('student.attendance.index') }}">
                    <i class="nav-icon fas fa-user-check"></i>
                    <span>Attendance</span>
                </a>
            </li>

            {{-- Announcements --}}
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('announcements*') ? 'active' : '' }}"
                    href="{{ route('announcements.index') }}">
                    <i class="nav-icon fas fa-bullhorn"></i>
                    <span>Announcements</span>
                    @php
                        // Calculate total unread announcements for student
                        $totalUnread = 0;
                        if (auth()->user()->isStudent()) {
                            $enrolledCourses = auth()->user()->enrolledCourses;
                            foreach ($enrolledCourses as $course) {
                                $total = $course->announcements()->count();
                                $viewed = \Illuminate\Support\Facades\DB::table('announcement_views')
                                    ->where('user_id', auth()->user()->Academic_ID)
                                    ->whereIn('announcement_id', $course->announcements()->pluck('id'))
                                    ->count();
                                $totalUnread += $total - $viewed;
                            }
                        }
                    @endphp
                    @if ($totalUnread > 0)
                        <span class="badge badge-sm bg-danger ms-auto">{{ $totalUnread }}</span>
                    @endif
                </a>
            </li>
        @endif

        {{-- ========================================== --}}
        {{-- INSTRUCTOR MENU --}}
        {{-- ========================================== --}}
        @if ($role === 'instructor')
            <li class="nav-title">
                <i class="fas fa-chalkboard-user me-2"></i>Instructor
            </li>

            {{-- Course Management Dropdown --}}
            <li
                class="nav-item nav-group {{ request()->routeIs('courses*', 'instructor.materials*', 'instructor.quizzes*', 'instructor.questions*') ? 'show' : '' }}">
                <a class="nav-link nav-group-toggle" href="javascript:void(0);">
                    <i class="nav-icon fas fa-book-open"></i>
                    <span>Course Manager</span>
                </a>
                <ul class="nav-group-items">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('courses.index*') ? 'active' : '' }}"
                            href="{{ route('courses.index') }}">
                            <span class="nav-icon"><span class="nav-icon-bullet"></span></span>
                            <span>My Courses</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('materials.*') ? 'active' : '' }}"
                            href="{{ route('materials.index') }}">
                            <span class="nav-icon"><span class="nav-icon-bullet"></span></span>
                            <span>Materials / Files</span>
                        </a>
                    </li>

                </ul>
            </li>

            {{-- Student Management --}}
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('teacher.students*') ? 'active' : '' }}"
                    href="{{ route('teacher.students.index') }}">
                    <i class="nav-icon fas fa-users"></i>
                    <span>Students</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('teacher.attendance*') ? 'active' : '' }}"
                    href="{{ route('teacher.attendance.index') }}">
                    <i class="nav-icon fas fa-calendar-check"></i>
                    <span>Attendance</span>
                </a>
            </li>

            {{-- Assessment --}}
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('assignments.*') ? 'active' : '' }}"
                    href="{{ route('assignments.index') }}">
                    <i class="nav-icon fas fa-pencil-alt"></i>
                    <span>Assignments</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('submissions.index') ? 'active' : '' }}"
                    href="{{ route('submissions.index') }}">
                    <i class="nav-icon fas fa-inbox"></i>
                    <span>Submissions</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('instructor.gradebook*') ? 'active' : '' }}"
                    href="{{ route('instructor.gradebook.index') }}">
                    <i class="nav-icon fas fa-table"></i>
                    <span>Gradebook</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('announcements*') ? 'active' : '' }}"
                    href="{{ route('announcements.index') }}">
                    <i class="nav-icon fas fa-bullhorn"></i>
                    <span>Announcements</span>
                </a>
            </li>
        @endif

        {{-- ========================================== --}}
        {{-- ADMIN MENU --}}
        {{-- ========================================== --}}
        @if ($role === 'admin')
            <li class="nav-title">
                <i class="fas fa-shield-alt me-2"></i>Admin
            </li>

            {{-- User Management --}}
            <li class="nav-item nav-group {{ request()->routeIs('admin.users*') ? 'show' : '' }}">
                <a class="nav-link nav-group-toggle" href="javascript:void(0);">
                    <i class="nav-icon fas fa-users"></i>
                    <span>Users</span>
                </a>
                <ul class="nav-group-items">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('users.index') ? 'active' : '' }}"
                            href="{{ route('users.index') }}">
                            <span class="nav-icon"><span class="nav-icon-bullet"></span></span>
                            <span>All Users</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('users.create') ? 'active' : '' }}"
                            href="{{ route('users.create') }}">
                            <span class="nav-icon"><span class="nav-icon-bullet"></span></span>
                            <span>Add User</span>
                        </a>
                    </li>
                </ul>
            </li>

            {{-- Course Management --}}
            <li class="nav-item nav-group {{ request()->routeIs('admin.courses*') ? 'show' : '' }}">
                <a class="nav-link nav-group-toggle" href="javascript:void(0);">
                    <i class="nav-icon fas fa-book-open"></i>
                    <span>Courses</span>
                </a>
                <ul class="nav-group-items">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('courses.index') ? 'active' : '' }}"
                            href="{{ route('courses.index') }}">
                            <span class="nav-icon"><span class="nav-icon-bullet"></span></span>
                            <span>All Courses</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('courses.create') ? 'active' : '' }}"
                            href="{{ route('courses.create') }}">
                            <span class="nav-icon"><span class="nav-icon-bullet"></span></span>
                            <span>Add Course</span>
                        </a>
                    </li>
                </ul>
            </li>

            {{-- NEW: Organization (Semesters/Depts) --}}
            {{-- NEW: Organization (Semesters/Depts) --}}
            {{-- This group will be dynamically populated in the next step --}}
            <li class="nav-item nav-group {{ request()->routeIs('admin.terms*', 'departments*') ? 'show' : '' }}">
                <a class="nav-link nav-group-toggle" href="javascript:void(0);">
                    <i class="nav-icon fas fa-building-columns"></i>
                    <span>Organization</span>
                </a>
                <ul class="nav-group-items">
                    {{-- This is where the 'Semesters' and 'Departments' links go --}}

                    {{-- Semesters Link --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('semesters.index') ? 'active' : '' }}"
                            href="{{ route('semesters.index') }}">
                            <span class="nav-icon"><span class="nav-icon-bullet"></span></span>
                            <span>Semesters</span>
                        </a>
                    </li>

                    {{-- Departments Link (Actual working link) --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('departments.index') ? 'active' : '' }}"
                            href="{{ route('departments.index') }}">
                            <span class="nav-icon"><span class="nav-icon-bullet"></span></span>
                            <span>Departments</span>
                        </a>
                    </li>
                </ul>
            </li>

            {{-- NEW: Logs & Notices --}}
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('logs.*') ? 'active' : '' }}"
                    href="{{ route('logs.index') }}">
                    <i class="nav-icon fas fa-history"></i>
                    <span>Audit Logs</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('notifications.create') ? 'active' : '' }}"
                    href="{{ route('notifications.create') }}">
                    <i class="nav-icon fas fa-bullhorn"></i>
                    <span>Global Notices</span>
                </a>
            </li>

            {{-- Reports & Settings --}}
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.reports.index') ? 'active' : '' }}"
                    href="{{ route('admin.reports.index') }}">
                    <i class="nav-icon fas fa-chart-bar"></i>
                    <span>Reports</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}"
                    href="{{ route('admin.settings.index') }}">
                    <i class="nav-icon fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </li>
        @endif

        {{-- ========================================== --}}
        {{-- FOOTER / ACCOUNT --}}
        {{-- ========================================== --}}

        <li class="nav-title mt-4">Account</li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('profile*') ? 'active' : '' }}"
                href="{{ route('profile.edit') }}">
                <i class="nav-icon fas fa-user-circle"></i>
                <span>Profile</span>
            </a>
        </li>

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

    {{-- 3. FOOTER --}}
    <div class="sidebar-footer border-top">
        <div class="d-flex align-items-center gap-2 flex-grow-1">
            <div class="small">
                <div class="fw-bold">{{ auth()->user()->name }}</div>
                <div class="text-muted text-capitalize">{{ $role }}</div>
            </div>
        </div>
        <button class="sidebar-toggler btn btn-link p-0" type="button" data-coreui-toggle="collapse"
            data-coreui-target="#sidebar" aria-label="Toggle sidebar">
            <i class="fas fa-chevron-left"></i>
        </button>
    </div>

</div>
