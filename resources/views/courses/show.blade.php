@extends('layouts.app')
@section('title', 'Course Details')
@section('content')
<div class="card">
    <h1>Course Details</h1>
    <p><strong>ID:</strong> {{ $course->id }}</p>
    <p><strong>Name:</strong> {{ $course->name }}</p>
    <p><strong>Description:</strong> {{ $course->description ?: 'Not provided' }}</p>
    <p><strong>Duration:</strong> {{ $course->duration }} weeks</p>
    <p><strong>Fee:</strong> {{ number_format((float) $course->fee, 2) }}</p>
    <p><strong>Difficulty:</strong> {{ $course->difficulty }}</p>
    <p><strong>Active:</strong> {{ $course->is_active ? 'Yes' : 'No' }}</p>
    <p><a class="button" href="{{ route('courses.edit', $course) }}">Edit Course</a></p>
    <p><a href="{{ route('courses.index') }}">Back to Courses</a></p>
</div>
@endsection
