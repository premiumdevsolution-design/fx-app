@extends('admin.layout')
@section('title', $course->exists ? 'Edit Course' : 'New Course')
@section('content')
    <h1>{{ $course->exists ? 'Edit Course' : 'New Course' }}</h1>
    <form method="POST" action="{{ $course->exists ? route('admin.courses.update',$course) : route('admin.courses.store') }}">
        @csrf
        @if($course->exists) @method('PUT') @endif
        <label>Title</label>
        <input name="title" value="{{ old('title',$course->title) }}" required>
        <label>Slug</label>
        <input name="slug" value="{{ old('slug',$course->slug) }}">
        <div class="row">
            <div>
                <label>Level</label>
                <select name="level">
                    @foreach(['beginner','intermediate','advanced'] as $lvl)
                        <option value="{{ $lvl }}" @selected(old('level',$course->level??'beginner')===$lvl)>{{ ucfirst($lvl) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display:flex;align-items:center;gap:8px;margin-top:34px;">
                    <input type="checkbox" name="published" value="1" @checked(old('published',$course->published))> Published
                </label>
            </div>
        </div>
        <label>Description</label>
        <textarea rows="6" name="description">{{ old('description',$course->description) }}</textarea>
        <div style="margin-top:12px;">
            <button class="btn" type="submit">Save</button>
            <a class="btn secondary" href="{{ route('admin.courses.index') }}">Cancel</a>
        </div>
    </form>
@endsection
