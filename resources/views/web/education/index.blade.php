@extends('web.layout')
@section('title','Education')
@section('content')
    <div class="badge">FX Academy • Premium</div>
    <h1 style="margin:12px 0;">Quick Start with our step‑by‑step learning</h1>
    <div class="tabs">
        <div class="tab">Onboarding</div>
        <div class="tab">Fundamentals</div>
        <div class="tab">Strategy</div>
    </div>
    <div class="row" style="margin-top:12px;">
        @forelse($courses as $course)
            <div class="card">
                <strong>{{ $course->title }}</strong>
                <div style="margin:6px 0;" class="tag">{{ ucfirst($course->level) }}</div>
                <p style="opacity:.8;">{{ \Illuminate\Support\Str::limit($course->description, 80) }}</p>
                <a class="btn" href="{{ route('education.course', $course->slug) }}">Open</a>
            </div>
        @empty
            <div class="card">Abhi koi published courses nahi mile.</div>
        @endforelse
    </div>
@endsection
