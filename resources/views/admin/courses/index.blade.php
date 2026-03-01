@extends('admin.layout')
@section('title','Courses')
@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;">
        <h1>Courses</h1>
        <a class="btn" href="{{ route('admin.courses.create') }}">New Course</a>
    </div>
    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Level</th>
            <th>Published</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($courses as $course)
            <tr>
                <td>{{ $course->id }}</td>
                <td>{{ $course->title }}</td>
                <td>{{ ucfirst($course->level) }}</td>
                <td>{{ $course->published ? 'Yes' : 'No' }}</td>
                <td>
                    <a class="btn secondary" href="{{ route('admin.lessons.index',$course) }}">Lessons</a>
                    <a class="btn" href="{{ route('admin.courses.edit',$course) }}">Edit</a>
                    <form action="{{ route('admin.courses.destroy',$course) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn danger" onclick="return confirm('Delete course?')" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div style="margin-top:12px;">
        {{ $courses->links() }}
    </div>
@endsection
