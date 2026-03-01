@extends('admin.layout')
@section('title', $lesson->exists ? 'Edit Lesson' : 'New Lesson')
@section('content')
    <h1>{{ $lesson->exists ? 'Edit Lesson' : 'New Lesson' }}</h1>
    <form method="POST" action="{{ $lesson->exists ? route('admin.lessons.update',[$course,$lesson]) : route('admin.lessons.store',$course) }}">
        @csrf
        @if($lesson->exists) @method('PUT') @endif
        <label>Title</label>
        <input name="title" value="{{ old('title',$lesson->title) }}" required>
        <div class="row">
            <div>
                <label>Order</label>
                <input type="number" name="order" value="{{ old('order',$lesson->order ?? 0) }}">
            </div>
            <div>
                <label style="display:flex;align-items:center;gap:8px;margin-top:34px;">
                    <input type="checkbox" name="is_free" value="1" @checked(old('is_free',$lesson->is_free))> Is Free
                </label>
            </div>
        </div>
        <label>Content</label>
        <textarea rows="10" name="content">{{ old('content',$lesson->content) }}</textarea>
        <div style="margin-top:12px;">
            <button class="btn" type="submit">Save</button>
            <a class="btn secondary" href="{{ route('admin.lessons.index',$course) }}">Cancel</a>
        </div>
    </form>
@endsection
