@extends('layouts.master')

@section('title', 'Add New Student')

@section('content')
    <a href="index.php?page=students" class="back-link">← Back to Students</a>

    <h1 class="form-title">Add New Student</h1>

    @if (!empty($_SESSION['error']))
        <div class="alert alert-error">
            {{ $_SESSION['error'] }}
        </div>
        @php unset($_SESSION['error']); @endphp
    @endif

    <form method="POST" action="index.php?page=store">
        <div class="form-group">
            <label for="name">Student Name *</label>
            <input type="text" id="name" name="name" required placeholder="Enter student's full name">
        </div>

        <div class="form-group">
            <label for="email">Email Address *</label>
            <input type="email" id="email" name="email" required placeholder="Enter student's email address">
        </div>

        <div class="form-group">
            <label for="course">Course *</label>
            <select id="course" name="course" required>
                <option value="">-- Select a Course --</option>
                <option value="Computer Science">Computer Science</option>
                <option value="Business Administration">Business Administration</option>
                <option value="Engineering">Engineering</option>
                <option value="Biology">Biology</option>
                <option value="Psychology">Psychology</option>
                <option value="Art & Design">Art & Design</option>
                <option value="Education">Education</option>
                <option value="Other">Other</option>
            </select>
        </div>

        <div class="form-group">
            <input type="submit" value="Add Student" class="btn btn-success">
        </div>
    </form>
@endsection