
@extends('layout.app')

@section('content')

<div class="dashboard-wrapper">

    <!-- Sidebar -->
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-logo">S</div>
            <span>Student<span class="brand-light">Hub</span></span>
        </div>

        <div class="sidebar-menu">
            <span class="menu-heading">MAIN MENU</span>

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
            <div class="profile">
                <div class="profile-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>

                <div class="profile-info">
                    <strong>{{ Auth::user()->name }}</strong>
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
                <h4>Edit Student</h4>
                <p>Update student information</p>
            </div>
        </header>


        <div class="dashboard-body">

            <div class="welcome-section">
                <div>
                    <h2>Edit Student</h2>
                    <p>Update the student's information below.</p>
                </div>

                <a href="/students/list" class="back-button">
                    ← Back to Students
                </a>
            </div>


            <div class="form-card">

                <div class="form-card-heading">
                    <div>
                        <h5>Student Information</h5>
                        <p>Update the student's details below.</p>
                    </div>

                    <div class="form-icon">✎</div>
                </div>


                <form action="/students/{{ $student->id }}/update" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="student-form-grid">

                        <!-- Name -->
                        <div class="form-group">
                            <label for="name">Full Name</label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name', $student->name) }}"
                                placeholder="Enter student name"
                                class="@error('name') is-invalid @enderror"
                            >

                            @error('name')
                                <small class="error-message">{{ $message }}</small>
                            @enderror
                        </div>


                        <!-- Email -->
                        <div class="form-group">
                            <label for="email">Email Address</label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email', $student->email) }}"
                                placeholder="Enter email address"
                                class="@error('email') is-invalid @enderror"
                            >

                            @error('email')
                                <small class="error-message">{{ $message }}</small>
                            @enderror
                        </div>


                        <!-- Phone -->
                        <div class="form-group">
                            <label for="phone">Phone Number</label>

                            <input
                                type="text"
                                id="phone"
                                name="phone"
                                value="{{ old('phone', $student->phone) }}"
                                placeholder="Enter phone number"
                                class="@error('phone') is-invalid @enderror"
                            >

                            @error('phone')
                                <small class="error-message">{{ $message }}</small>
                            @enderror
                        </div>


                        <!-- Course -->
                        <div class="form-group">
                            <label for="course">Course</label>

                            <input
                                type="text"
                                id="course"
                                name="course"
                                value="{{ old('course', $student->course) }}"
                                placeholder="e.g. Laravel, MERN"
                                class="@error('course') is-invalid @enderror"
                            >

                            @error('course')
                                <small class="error-message">{{ $message }}</small>
                            @enderror
                        </div>


                        <!-- Batch -->
                        <div class="form-group">
                            <label for="batch">Batch</label>

                            <input
                                type="text"
                                id="batch"
                                name="batch"
                                value="{{ old('batch', $student->batch) }}"
                                placeholder="e.g. Batch 2026"
                                class="@error('batch') is-invalid @enderror"
                            >

                            @error('batch')
                                <small class="error-message">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>


                    <div class="form-actions">

                        <a href="/students/list" class="cancel-button">
                            Cancel
                        </a>

                        <button type="submit" class="submit-button">
                            ✓ Update Student
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </main>

</div>

@endsection
