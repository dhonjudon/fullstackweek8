@extends('layouts.master')

@section('title', 'Student List')

@section('content')
    <h1>📚 Student List Management</h1>
    <p class="subtitle">MVC Architecture with Blade Template Engine</p>

    @if (!empty($_SESSION['success']))
        <div class="alert alert-success">
            {{ $_SESSION['success'] }}
        </div>
        @php unset($_SESSION['success']); @endphp
    @endif

    @if (!empty($_SESSION['error']))
        <div class="alert alert-error">
            {{ $_SESSION['error'] }}
        </div>
        @php unset($_SESSION['error']); @endphp
    @endif

    <div class="header-actions">
        <h2>All Students ({{ count($students) }})</h2>
        <a href="index.php?page=create" class="btn btn-primary">+ Add New Student</a>
    </div>

    @if (count($students) > 0)
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($students as $student)
                    <tr>
                        <td>{{ $student['id'] }}</td>
                        <td>{{ $student['name'] }}</td>
                        <td>{{ $student['email'] }}</td>
                        <td>{{ $student['course'] }}</td>
                        <td>
                            <div class="actions">
                                <a href="index.php?page=edit&id={{ $student['id'] }}" class="btn btn-warning btn-sm">Edit</a>
                                <a href="index.php?page=delete&id={{ $student['id'] }}" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty-state">
            <p>📚</p>
            <h3>No students found</h3>
            <p>Click "Add New Student" to get started!</p>
        </div>
    @endif
@endsection