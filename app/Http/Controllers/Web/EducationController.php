<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Course;

class EducationController extends Controller
{
    public function index()
    {
        $courses = Course::where('published', true)->latest()->get();
        return view('web.education.index', compact('courses'));
    }

    public function show(string $slug)
    {
        $course = Course::where('slug', $slug)->firstOrFail();
        $lessons = $course->lessons()->orderBy('order')->get();
        return view('web.education.course', compact('course', 'lessons'));
    }
}
