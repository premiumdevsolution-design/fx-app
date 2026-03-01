<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Course;

class ProgressController extends Controller
{
    public function index()
    {
        $totalCourses = Course::count();
        $totalLessons = \App\Models\Lesson::count();
        return view('web.progress', compact('totalCourses', 'totalLessons'));
    }
}
