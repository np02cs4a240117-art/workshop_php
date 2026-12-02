@extends('layouts.app')
@section('title', 'Edit Course')
@section('content')
<div class="card">
    <h1>Edit Course</h1>
    @if ($errors->any())
        <div class="errors"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <form action="{{ route('courses.update', $course) }}" method="POST">
        @csrf
        @method('PUT')
        @include('courses.form')
        <button type="submit">Update Course</button>
    </form>
    <p><a href="{{ route('courses.index') }}">Back to Courses</a></p>
</div>
@endsection
