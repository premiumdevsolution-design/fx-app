<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function index(Course $course)
    {
        $lessons = $course->lessons()->orderBy('order')->paginate(20);
        return view('admin.lessons.index', compact('course', 'lessons'));
    }

    public function create(Course $course)
    {
        return view('admin.lessons.form', ['course' => $course, 'lesson' => new Lesson()]);
    }

    public function store(Request $request, Course $course)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'order' => ['nullable', 'integer', 'min:0'],
            'is_free' => ['sometimes', 'boolean'],
            'content' => ['nullable', 'string'],
        ]);
        $data['order'] = $data['order'] ?? 0;
        $data['is_free'] = $request->boolean('is_free');
        $course->lessons()->create($data);
        return redirect()->route('admin.lessons.index', $course)->with('status', 'Lesson created');
    }

    public function edit(Course $course, Lesson $lesson)
    {
        return view('admin.lessons.form', compact('course', 'lesson'));
    }

    public function update(Request $request, Course $course, Lesson $lesson)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'order' => ['nullable', 'integer', 'min:0'],
            'is_free' => ['sometimes', 'boolean'],
            'content' => ['nullable', 'string'],
        ]);
        $data['order'] = $data['order'] ?? 0;
        $data['is_free'] = $request->boolean('is_free');
        $lesson->update($data);
        return redirect()->route('admin.lessons.index', $course)->with('status', 'Lesson updated');
    }

    public function destroy(Course $course, Lesson $lesson)
    {
        $lesson->delete();
        return back()->with('status', 'Lesson deleted');
    }
}
