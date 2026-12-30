<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function index()
    {
        $students = User::where('role', 'student')
            ->withCount('registrations')
            ->latest()
            ->paginate(10);

        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(StoreStudentRequest $request)
    {
        $data = $request->validated();

        $data['password'] = Hash::make($data['password']);
        $data['role'] = 'student';

        User::create($data);

        return redirect()
            ->route('students.index')
            ->with('success', 'Thêm học viên thành công.');
    }

    public function show(User $student)
    {
        abort_unless($student->role === 'student', 404);

        $student->load([
            'registrations.course',
            'registrations.courseClass',
        ]);

        return view('students.show', compact('student'));
    }

    public function edit(User $student)
    {
        abort_unless($student->role === 'student', 404);

        return view('students.edit', compact('student'));
    }

    public function update(
        UpdateStudentRequest $request,
        User $student
    ) {
        abort_unless($student->role === 'student', 404);

        $data = $request->validated();

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $student->update($data);

        return redirect()
            ->route('students.index')
            ->with('success', 'Cập nhật học viên thành công.');
    }

    public function destroy(User $student)
    {
        abort_unless($student->role === 'student', 404);

        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Xóa học viên thành công.');
    }
}