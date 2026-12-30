```blade
@extends('layouts.app')

@section('title', 'Chỉnh sửa lớp học')

@section('content')
    <div class="mb-6">
        <a href="{{ route('classes.index') }}"
           class="text-sm font-medium text-blue-600 hover:underline">
            ← Quay lại danh sách lớp
        </a>

        <h1 class="mt-3 text-2xl font-bold text-gray-800">
            Chỉnh sửa lớp học
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            {{ $course_class->name }}
        </p>
    </div>

    <div class="max-w-3xl rounded-xl bg-white p-6 shadow">
        <form action="{{ route('classes.update', $course_class) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label for="course_id"
                       class="mb-2 block font-medium text-gray-700">
                    Khóa học <span class="text-red-500">*</span>
                </label>

                <select name="course_id" id="course_id" required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none">
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}"
                            @selected(old('course_id', $course_class->course_id) == $course->id)>
                            {{ $course->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-5">
                <label for="name"
                       class="mb-2 block font-medium text-gray-700">
                    Tên lớp <span class="text-red-500">*</span>
                </label>

                <input type="text" name="name" id="name"
                       value="{{ old('name', $course_class->name) }}"
                       required maxlength="255"
                       class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none">
            </div>

            <div class="mb-5 grid gap-5 md:grid-cols-2">
                <div>
                    <label for="start_date"
                           class="mb-2 block font-medium text-gray-700">
                        Ngày bắt đầu
                    </label>

                    <input type="date" name="start_date" id="start_date"
                           value="{{ old('start_date', $course_class->start_date?->format('Y-m-d')) }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none">
                </div>

                <div>
                    <label for="end_date"
                           class="mb-2 block font-medium text-gray-700">
                        Ngày kết thúc
                    </label>

                    <input type="date" name="end_date" id="end_date"
                           value="{{ old('end_date', $course_class->end_date?->format('Y-m-d')) }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none">
                </div>
            </div>

            <div class="mb-6">
                <label for="status"
                       class="mb-2 block font-medium text-gray-700">
                    Trạng thái
                </label>

                <select name="status" id="status" required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none">
                    <option value="active"
                        @selected(old('status', $course_class->status) === 'active')>
                        Hoạt động
                    </option>

                    <option value="inactive"
                        @selected(old('status', $course_class->status) === 'inactive')>
                        Ngừng hoạt động
                    </option>
                </select>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('classes.index') }}"
                   class="rounded-lg border border-gray-300 px-5 py-2.5 text-gray-700 hover:bg-gray-100">
                    Hủy
                </a>

                <button type="submit"
                        class="rounded-lg bg-blue-700 px-5 py-2.5 font-medium text-white hover:bg-blue-800">
                    Cập nhật lớp học
                </button>
            </div>
        </form>
    </div>
@endsection
```