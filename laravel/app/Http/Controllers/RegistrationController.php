<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseClass;
use App\Models\Registration;
use App\Models\User;
use App\Http\Requests\StoreRegistrationRequest;
use App\Http\Requests\UpdateRegistrationRequest;

class RegistrationController extends Controller
{
    public function index()
    {
        $registrations = Registration::with([
            'user',
            'course',
            'courseClass',
        ])
            ->latest()
            ->paginate(10);

        return view('registrations.index', compact('registrations'));
    }

    public function create()
    {
        $students = User::where('role', 'student')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        $courses = Course::where('status', 'active')
            ->orderBy('name')
            ->get();

        $classes = CourseClass::where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('registrations.create', compact(
            'students',
            'courses',
            'classes'
        ));
    }

    public function store(StoreRegistrationRequest $request)
    {
        Registration::create($request->validated());

        return redirect()
            ->route('registrations.index')
            ->with('success', 'Thêm đăng ký thành công.');
    }

    public function show(Registration $registration)
    {
        $registration->load([
            'user',
            'course',
            'courseClass',
        ]);

        return view('registrations.show', compact('registration'));
    }

    public function edit(Registration $registration)
    {
        $students = User::where('role', 'student')
            ->orderBy('name')
            ->get();

        $courses = Course::orderBy('name')->get();

        $classes = CourseClass::orderBy('name')->get();

        return view('registrations.edit', compact(
            'registration',
            'students',
            'courses',
            'classes'
        ));
    }

    public function update(
        UpdateRegistrationRequest $request,
        Registration $registration
    ) {
        $registration->update($request->validated());

        return redirect()
            ->route('registrations.index')
            ->with('success', 'Cập nhật đăng ký thành công.');
    }

    public function destroy(Registration $registration)
    {
        $registration->delete();

        return redirect()
            ->route('registrations.index')
            ->with('success', 'Xóa đăng ký thành công.');
    }
}
