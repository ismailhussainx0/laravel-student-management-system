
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

            <a href="/dashboard" class="menu-link">
                <span>▦</span> Dashboard
            </a>

            <a href="/students/list" class="menu-link active">
                <span>♙</span> All Students
            </a>

            <a href="/add-students" class="menu-link">
                <span>＋</span> Add Student
            </a>
        </div>

        <div class="sidebar-footer">
            <a href="/dashboard" class="menu-link">
                ← Back to Dashboard
            </a>
        </div>

    </aside>

    <!-- Main Content -->
    <main class="main-area">

        <!-- Header -->
        <header class="dashboard-header">
            <div>
                <h4>All Students</h4>
                <p>Manage your registered students</p>
            </div>
        </header>

        <div class="dashboard-body">

            <!-- Page Heading -->
            <div class="welcome-section">
                <div>
                    <h2>Students List</h2>
                    <p>View and manage all student records.</p>
                </div>

                <a href="/add-students" class="primary-button">
                    + Add New Student
                </a>
            </div>

            <!-- Student List Card -->
            <div class="students-card">

            <div class="students-heading">

                <div>
                    <h5>Registered Students</h5>
                    <p>
                        Total {{ $students->count() }} students found
                    </p>
                </div>

                <form action="/students/list" method="Get">
                    
                    <input 
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search Here..."
                    >

                    <button type="submit">Search</button>



                </form>

            </div>


                <div class="table-responsive">

                    <table class="table students-table">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>STUDENT</th>
                                <th>EMAIL</th>
                                <th>PHONE</th>
                                <th>COURSE</th>
                                <th>BATCH</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($students as $student)

                                <tr>
                                    <td>{{ $student->id }}</td>

                                    <td>
                                        <div class="student-name">
                                            <div class="student-avatar">
                                                {{ strtoupper(substr($student->name, 0, 1)) }}
                                            </div>

                                            <strong>{{ $student->name }}</strong>
                                        </div>
                                    </td>

                                    <td>{{ $student->email }}</td>

                                    <td>{{ $student->phone }}</td>

                                    <td>{{ $student->course }}</td>

                                    <td>
                                        <span class="batch-label">
                                            {{ $student->batch }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="action-buttons">

                                            <a href="/students/{{ $student->id }}/edit"
                                               class="edit-button">
                                                Edit
                                            </a>

                                            <form action="/students/{{ $student->id }}/delete"
                                                  method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this student?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="delete-button">
                                                    Delete
                                                </button>

                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="empty-message">
                                        No students found.
                                        <a href="/add-students">Add your first student</a>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{ $students->links('pagination::bootstrap-5') }}

            </div>


        </div>

    </main>

</div>

@endsection