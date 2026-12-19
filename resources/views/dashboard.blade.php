@extends('layout.app')

@section('content')
<div class="dashboard-wrapper">

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <span class="brand-icon">S</span>
            <span>Student MS</span>
        </div>

        <p class="sidebar-label">MAIN MENU</p>

        <a href="/dashboard" class="sidebar-link active">
            <span>▦</span> Dashboard
        </a>

        <a href="/students/list" class="sidebar-link">
            <span>♙</span> All Students
        </a>

        <a href="/add-students" class="sidebar-link">
            <span>＋</span> Add Student
        </a>

        <div class="sidebar-bottom">
            <div class="sidebar-user">
                <div class="user-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <strong>{{ $user->name }}</strong>
                    <small>Administrator</small>
                </div>
            </div>

            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    ↪ Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">

        <!-- Top Navbar -->
        <header class="top-navbar">
            <div>
                <h4>Dashboard</h4>
                <p>Welcome back, {{ $user->name }}!</p>
            </div>

            <div class="top-user">
                <div class="user-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <span>{{ $user->name }}</span>
            </div>
        </header>

        <!-- Page Content -->
        <div class="dashboard-content">

            <div class="page-heading">
                <div>
                    <h2>Overview</h2>
                    <p>Here's what's happening in your system.</p>
                </div>

                <a href="/add-students" class="add-student-btn">
                    + Add New Student
                </a>
            </div>

            <!-- Statistics Cards -->
            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon blue">♙</div>
                    <p>Total Students</p>
                    <h3>120</h3>
                    <small>Registered students</small>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">✓</div>
                    <p>Active Students</p>
                    <h3>105</h3>
                    <small>Currently enrolled</small>
                </div>

                <div class="stat-card">
                    <div class="stat-icon purple">▤</div>
                    <p>Total Courses</p>
                    <h3>08</h3>
                    <small>Available courses</small>
                </div>

                <div class="stat-card">
                    <div class="stat-icon orange">＋</div>
                    <p>New Students</p>
                    <h3>15</h3>
                    <small>Recently registered</small>
                </div>

            </div>

            <!-- Recent Students -->
            <div class="recent-section">

                <div class="section-heading">
                    <div>
                        <h3>Recent Students</h3>
                        <p>Latest student registrations</p>
                    </div>

                    <a href="/students/list">View All</a>
                </div>

                <div class="table-responsive">
                    <table class="table dashboard-table">
                        <thead>
                            <tr>
                                <th>Student Name</th>
                                <th>Email</th>
                                <th>Course</th>
                                <th>Batch</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>Ahmed Ali</td>
                                <td>ahmed@example.com</td>
                                <td>Web Development</td>
                                <td>Batch 01</td>
                                <td><span class="status-badge">Active</span></td>
                            </tr>

                            <tr>
                                <td>Usman Khan</td>
                                <td>usman@example.com</td>
                                <td>PHP Laravel</td>
                                <td>Batch 02</td>
                                <td><span class="status-badge">Active</span></td>
                            </tr>

                            <tr>
                                <td>Ali Hassan</td>
                                <td>ali@example.com</td>
                                <td>JavaScript</td>
                                <td>Batch 01</td>
                                <td><span class="status-badge">Active</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>

        </div>

    </main>

</div>

@endsection
