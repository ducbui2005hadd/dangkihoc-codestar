@extends('layouts.app')

@section('title', 'Chỉnh sửa đăng ký')

@section('content')
    <div class="mb-6">
        <a href="{{ route('registrations.index') }}"
           class="text-sm font-medium text-blue-600 hover:underline">
            ← Quay lại danh sách đăng ký
        </a>

        <h1 class="mt-3 text-2xl font-bold text-gray-800">
            Chỉnh sửa đăng ký
        </h1>
    </div>

    <div class="max-w-2xl rounded-xl bg-white p-6 shadow">
        <form action="{{ route('registrations.update', $registration) }}"
              method="POST"
              class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="user_id"
                       class="mb-2 block text-sm font-medium text-gray-700">
                    Học viên
                </label>

                <select id="user_id"
                        name="user_id"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2">
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}"
                            @selected(old('user_id', $registration->user_id) == $student->id)>
                            {{ $student->name }} ({{ $student->email }})
                        </option>
                    @endforeach
                </select>

                @error('user_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="course_id"
                       class="mb-2 block text-sm font-medium text-gray-700">
                    Khóa học
                </label>

                <select id="course_id"
                        name="course_id"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2">
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}"
                            @selected(old('course_id', $registration->course_id) == $course->id)>
                            {{ $course->name }}
                        </option>
                    @endforeach
                </select>

                @error('course_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="class_id"
                       class="mb-2 block text-sm font-medium text-gray-700">
                    Lớp học
                </label>

                <select id="class_id"
                        name="class_id"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2">
                    <option value="">-- Chưa xếp lớp --</option>

                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}"
                            @selected(old('class_id', $registration->class_id) == $class->id)>
                            {{ $class->course->name }} - {{ $class->name }}
                        </option>
                    @endforeach
                </select>

                @error('class_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="fullname"
                       class="mb-2 block text-sm font-medium text-gray-700">
                    Họ và tên đăng ký
                </label>

                <input type="text"
                       id="fullname"
                       name="fullname"
                       value="{{ old('fullname', $registration->fullname) }}"
                       required
                       class="w-full rounded-lg border border-gray-300 px-4 py-2">

                @error('fullname')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone"
                       class="mb-2 block text-sm font-medium text-gray-700">
                    Số điện thoại
                </label>

                <input type="text"
                       id="phone"
                       name="phone"
                       value="{{ old('phone', $registration->phone) }}"
                       class="w-full rounded-lg border border-gray-300 px-4 py-2">

                @error('phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="image"
                       class="mb-2 block text-sm font-medium text-gray-700">
                    Đường dẫn ảnh
                </label>

                <input type="text"
                       id="image"
                       name="image"
                       value="{{ old('image', $registration->image) }}"
                       class="w-full rounded-lg border border-gray-300 px-4 py-2">

                @error('image')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3 border-t border-gray-100 pt-5">
                <a href="{{ route('registrations.index') }}"
                   class="rounded-lg border border-gray-300 px-5 py-2 font-medium text-gray-700 hover:bg-gray-50">
                    Hủy
                </a>

                <button type="submit"
                        class="rounded-lg bg-blue-700 px-5 py-2 font-medium text-white hover:bg-blue-800">
                    Cập nhật đăng ký
                </button>
            </div>
        </form>
    </div>
@endsection
