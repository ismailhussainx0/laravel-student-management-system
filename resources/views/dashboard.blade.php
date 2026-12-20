
@extends('layout.app')

@section('content')

<div class="dashboard-wrapper">

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-logo">S</div>
            <span>Student<span class="brand-light">MS</span></span>
        </div>

        <div class="sidebar-menu">
            <small class="menu-heading">MENU</small>

            <a href="/dashboard" class="menu-link active">
                <span>▦</span> Dashboard
            </a>

            <a href="/students/list" class="menu-link">
                <span>♙</span> All Students
            </a>

            <a href="/add-students" class="menu-link">
                <span>＋</span> Add Student
            </a>
        </div>

        <div class="sidebar-footer">
            <div class="profile">
                <div class="profile-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div class="profile-info">
                    <strong>{{ $user->name }}</strong>
                    <small>Administrator</small>
                </div>
            </div>

            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                    ↪ Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Area -->
    <main class="main-area">

        <header class="dashboard-header">
            <div>
                <h4>Dashboard</h4>
                <p>Welcome back, {{ $user->name }}!</p>
            </div>

            <div class="header-avatar">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
        </header>

        <div class="dashboard-body">

            <div class="welcome-section">
                <div>
                    <h2>Overview</h2>
                    <p>Here's what's happening in your student management system.</p>
                </div>

                <a href="/add-students" class="primary-button">
                    + Add New Student
                </a>
            </div>

            <!-- Statistics -->
            <div class="row g-4 stats-row">

                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-top">
                            <span>Total Students</span>
                            <div class="stat-icon icon-blue">♙</div>
                        </div>
                        <h2>{{ $totalStudents }}</h2>
                        <small>Registered students</small>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-top">
                            <span>Total Courses</span>
                            <div class="stat-icon icon-purple">▤</div>
                        </div>
                        <h2>{{ $totalCourses }}</h2>
                        <small>Available courses</small>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-top">
                            <span>Total Batches</span>
                            <div class="stat-icon icon-orange">＋</div>
                        </div>
                        <h2>{{ $totalBatches }}</h2>
                        <small>Registered batches</small>
                    </div>
                </div>

            </div>

            <!-- Recent Students -->
            <div class="students-card">

                <div class="students-heading">
                    <div>
                        <h5>Recent Students</h5>
                        <p>Latest student registrations</p>
                    </div>

                    <a href="/students/list">View All →</a>
                </div>

                <div class="table-responsive">
                    <table class="table students-table">
                        <thead>
                            <tr>
                                <th>STUDENT</th>
                                <th>EMAIL</th>
                                <th>COURSE</th>
                                <th>BATCH</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($recentStudents as $student)
                                <tr>
                                    <td>
                                        <div class="student-name">
                                            <div class="student-avatar">
                                                {{ strtoupper(substr($student->name, 0, 1)) }}
                                            </div>
                                            <strong>{{ $student->name }}</strong>
                                        </div>
                                    </td>
                                    <td>{{ $student->email }}</td>
                                    <td>{{ $student->course }}</td>
                                    <td>
                                        <span class="batch-label">
                                            {{ $student->batch }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="empty-message">
                                        No students available.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </main>

</div>

@endsection
