@extends('layouts.master')

@section('title', 'Edit Student')

@section('content')
    <a href="index.php?page=students" class="back-link">← Back to Students</a>

    <h1 class="form-title">Edit Student</h1>

    @if (!empty($_SESSION['error']))
        <div class="alert alert-error">
            {{ $_SESSION['error'] }}
        </div>
        @php unset($_SESSION['error']); @endphp
    @endif

    <form method="POST" action="index.php?page=update&id={{ $student['id'] }}">
        <div class="form-group">
            <label for="name">Student Name *</label>
            <input type="text" id="name" name="name" value="{{ $student['name'] }}" required
                placeholder="Enter student's full name">
        </div>

        <div class="form-group">
            <label for="email">Email Address *</label>
            <input type="email" id="email" name="email" value="{{ $student['email'] }}" required
                placeholder="Enter student's email address">
        </div>

        <div class="form-group">
            <label for="course">Course *</label>
            <select id="course" name="course" required>
                <option value="">-- Select a Course --</option>
                <option value="Computer Science" {{ $student['course'] === 'Computer Science' ? 'selected' : '' }}>Computer
                    Science</option>
                <option value="Business Administration" {{ $student['course'] === 'Business Administration' ? 'selected' : '' }}>Business Administration</option>
                <option value="Engineering" {{ $student['course'] === 'Engineering' ? 'selected' : '' }}>Engineering</option>
                <option value="Biology" {{ $student['course'] === 'Biology' ? 'selected' : '' }}>Biology</option>
                <option value="Psychology" {{ $student['course'] === 'Psychology' ? 'selected' : '' }}>Psychology</option>
                <option value="Art & Design" {{ $student['course'] === 'Art & Design' ? 'selected' : '' }}>Art & Design
                </option>
                <option value="Education" {{ $student['course'] === 'Education' ? 'selected' : '' }}>Education</option>
                <option value="Other" {{ $student['course'] === 'Other' ? 'selected' : '' }}>Other</option>
            </select>
        </div>

        <div class="form-group">
            <input type="submit" value="Update Student" class="btn btn-success">
        </div>
    </form>
@endsection