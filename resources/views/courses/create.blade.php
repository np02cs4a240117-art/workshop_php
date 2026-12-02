@extends('layouts.app')
@section('title', 'Create Course')
@section('content')
<div class="card">
    <h1>Create Course</h1>
    @if ($errors->any())
        <div class="errors"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <form action="{{ route('courses.store') }}" method="POST">
        @csrf
        @include('courses.form')
        <button type="submit">Create Course</button>
    </form>
    <p><a href="{{ route('courses.index') }}">Back to Courses</a></p>
</div>
@endsection
