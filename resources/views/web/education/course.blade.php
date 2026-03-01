@extends('web.layout')
@section('title', $course->title)
@section('content')
    <div class="badge">Lesson Plan</div>
    <div class="hero" style="margin-top:10px;">
        <h1>{{ $course->title }}</h1>
        <p style="opacity:.85;">{{ $course->description }}</p>
    </div>
    <div class="card" style="margin-top:16px;">
        <h3 style="margin-top:0;">Lessons</h3>
        <div>
            @foreach($lessons as $lesson)
                <div style="display:flex;justify-content:space-between;align-items:center;border-top:1px solid #1e293b;padding:10px 0;">
                    <div>
                        <strong>{{ $lesson->order }}. {{ $lesson->title }}</strong>
                        <span class="tag" style="margin-left:8px;">{{ $lesson->is_free ? 'Free' : 'Locked' }}</span>
                    </div>
                    <a class="btn" href="#lesson-{{ $lesson->id }}">Open</a>
                </div>
            @endforeach
        </div>
    </div>
@endsection
