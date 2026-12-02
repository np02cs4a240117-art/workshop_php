@extends('layouts.app')
@section('title', 'Create Student')
@section('content')
<div class="card">
    <h1>Create Student</h1>
    @if ($errors->any())
        <div class="errors"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        @include('students.form')
        <button type="submit">Create Student</button>
    </form>
    <p><a href="{{ route('students.index') }}">Back to Students</a></p>
</div>
@endsection
