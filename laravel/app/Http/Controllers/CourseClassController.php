<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseClass;
use App\Http\Requests\StoreCourseClassRequest;
use App\Http\Requests\UpdateCourseClassRequest;

class CourseClassController extends Controller
{
    public function index()
    {
        $classes = CourseClass::with('course')
            ->withCount('registrations')
            ->latest()
            ->paginate(10);

        return view('classes.index', compact('classes'));
    }

    public function create()
    {
        $courses = Course::orderBy('name')->get();

        return view('classes.create', compact('courses'));
    }

    public function store(StoreCourseClassRequest $request)
    {
        CourseClass::create($request->validated());

        return redirect()
            ->route('classes.index')
            ->with('success', 'Thêm lớp học thành công.');
    }

    public function show(CourseClass $course_class)
    {
        $course_class->load([
            'course',
            'registrations.user',
        ]);

        return view('classes.show', compact('course_class'));
    }

    public function edit(CourseClass $course_class)
    {
        $courses = Course::orderBy('name')->get();

        return view('classes.edit', compact('course_class', 'courses'));
    }

    public function update(
        UpdateCourseClassRequest $request,
        CourseClass $course_class
    ) {
        $course_class->update($request->validated());

        return redirect()
            ->route('classes.index')
            ->with('success', 'Cập nhật lớp học thành công.');
    }

    public function destroy(CourseClass $course_class)
    {
        if ($course_class->registrations()->exists()) {
            return redirect()
                ->route('classes.index')
                ->with('error', 'Không thể xóa lớp học đã có học viên đăng ký.');
        }

        $course_class->delete();

        return redirect()
            ->route('classes.index')
            ->with('success', 'Xóa lớp học thành công.');
    }
}
