@extends('web.layout')
@section('title','Progress')
@section('content')
    <div class="badge">Your personal progress</div>
    <div class="hero" style="margin-top:10px;">
        <h1>Progress</h1>
        <p>Complete tasks and receive bonuses when you reach a new level!</p>
    </div>
    <div class="card" style="margin-top:16px;">
        <div style="display:flex;gap:12px;align-items:center;">
            <div class="tag">Courses: {{ $totalCourses }}</div>
            <div class="tag">Lessons: {{ $totalLessons }}</div>
        </div>
        <div style="margin-top:10px;">
            <a class="btn" href="{{ route('education.index') }}">Continue Learning</a>
        </div>
    </div>
@endsection
