@extends('admin.layout')
@section('title','Lessons')
@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;">
        <h1>Lessons for: {{ $course->title }}</h1>
        <a class="btn" href="{{ route('admin.lessons.create',$course) }}">New Lesson</a>
    </div>
    <table>
        <thead>
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Order</th>
            <th>Free</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($lessons as $lesson)
            <tr>
                <td>{{ $lesson->id }}</td>
                <td>{{ $lesson->title }}</td>
                <td>{{ $lesson->order }}</td>
                <td>{{ $lesson->is_free ? 'Yes' : 'No' }}</td>
                <td>
                    <a class="btn" href="{{ route('admin.lessons.edit',[$course,$lesson]) }}">Edit</a>
                    <form method="POST" action="{{ route('admin.lessons.destroy',[$course,$lesson]) }}" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn danger" onclick="return confirm('Delete lesson?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div style="margin-top:12px;">{{ $lessons->links() }}</div>
@endsection
