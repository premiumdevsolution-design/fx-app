@extends('admin.layout')
@section('title','Dashboard')
@section('content')
    <h1>Dashboard</h1>
    <p>Yahan se aap courses aur lessons manage kar sakte hain.</p>
    <ul>
        <li><a class="btn" href="{{ route('admin.courses.index') }}">Manage Courses</a></li>
    </ul>
@endsection
