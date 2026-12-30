@extends('layouts.app')

@section('title', 'Thêm học viên')

@section('content')
    <div class="mb-6">
        <a href="{{ route('students.index') }}"
           class="text-sm font-medium text-blue-600 hover:underline">
            ← Quay lại danh sách học viên
        </a>

        <h1 class="mt-3 text-2xl font-bold text-gray-800">
            Thêm học viên mới
        </h1>
    </div>

    <div class="max-w-3xl rounded-xl bg-white p-6 shadow">
        <form action="{{ route('students.store') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label for="name"
                       class="mb-2 block font-medium text-gray-700">
                    Họ và tên <span class="text-red-500">*</span>
                </label>

                <input type="text" name="name" id="name"
                       value="{{ old('name') }}"
                       required maxlength="255"
                       placeholder="Nhập họ và tên học viên"
                       class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none">
            </div>

            <div class="mb-5">
                <label for="email"
                       class="mb-2 block font-medium text-gray-700">
                    Email <span class="text-red-500">*</span>
                </label>

                <input type="email" name="email" id="email"
                       value="{{ old('email') }}"
                       required maxlength="255"
                       placeholder="example@email.com"
                       class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none">
            </div>

            <div class="mb-5">
                <label for="password"
                       class="mb-2 block font-medium text-gray-700">
                    Mật khẩu <span class="text-red-500">*</span>
                </label>

                <input type="password" name="password" id="password"
                       required minlength="8"
                       class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none">
            </div>

            <div class="mb-5">
                <label for="password_confirmation"
                       class="mb-2 block font-medium text-gray-700">
                    Xác nhận mật khẩu <span class="text-red-500">*</span>
                </label>

                <input type="password" name="password_confirmation"
                       id="password_confirmation" required minlength="8"
                       class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none">
            </div>

            <div class="mb-6">
                <label for="status"
                       class="mb-2 block font-medium text-gray-700">
                    Trạng thái
                </label>

                <select name="status" id="status" required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none">
                    <option value="active"
                        @selected(old('status', 'active') === 'active')>
                        Hoạt động
                    </option>

                    <option value="inactive"
                        @selected(old('status') === 'inactive')>
                        Ngừng hoạt động
                    </option>
                </select>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('students.index') }}"
                   class="rounded-lg border border-gray-300 px-5 py-2.5 text-gray-700 hover:bg-gray-100">
                    Hủy
                </a>

                <button type="submit"
                        class="rounded-lg bg-blue-700 px-5 py-2.5 font-medium text-white hover:bg-blue-800">
                    Lưu học viên
                </button>
            </div>
        </form>
    </div>
@endsection
