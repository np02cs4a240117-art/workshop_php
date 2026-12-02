@extends('layouts.app')
@section('title', 'Edit Student')
@section('content')
<div class="card">
    <h1>Edit Student</h1>
    @if ($errors->any())
        <div class="errors"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')
        @include('students.form')
        <button type="submit">Update Student</button>
    </form>
    <p><a href="{{ route('students.index') }}">Back to Students</a></p>
</div>
@endsection
