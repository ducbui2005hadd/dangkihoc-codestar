@extends('layouts.app')

@section('title', 'Chỉnh sửa học viên')

@section('content')
    <div class="mb-6">
        <a href="{{ route('students.index') }}"
           class="text-sm font-medium text-blue-600 hover:underline">
            ← Quay lại danh sách học viên
        </a>

        <h1 class="mt-3 text-2xl font-bold text-gray-800">
            Chỉnh sửa học viên
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Cập nhật thông tin {{ $student->name }}
        </p>
    </div>

    <div class="max-w-2xl rounded-xl bg-white p-6 shadow">
        <form action="{{ route('students.update', $student) }}"
              method="POST"
              class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name"
                       class="mb-2 block text-sm font-medium text-gray-700">
                    Họ và tên
                </label>

                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $student->name) }}"
                       required
                       class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none">

                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email"
                       class="mb-2 block text-sm font-medium text-gray-700">
                    Email
                </label>

                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email', $student->email) }}"
                       required
                       class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none">

                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password"
                       class="mb-2 block text-sm font-medium text-gray-700">
                    Mật khẩu mới
                </label>

                <input type="password"
                       id="password"
                       name="password"
                       minlength="8"
                       placeholder="Để trống nếu không muốn đổi mật khẩu"
                       class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none">

                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation"
                       class="mb-2 block text-sm font-medium text-gray-700">
                    Xác nhận mật khẩu mới
                </label>

                <input type="password"
                       id="password_confirmation"
                       name="password_confirmation"
                       minlength="8"
                       placeholder="Nhập lại mật khẩu mới"
                       class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none">
            </div>

            <div>
                <label for="status"
                       class="mb-2 block text-sm font-medium text-gray-700">
                    Trạng thái
                </label>

                <select id="status"
                        name="status"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none">
                    <option value="active"
                        @selected(old('status', $student->status) === 'active')>
                        Hoạt động
                    </option>

                    <option value="inactive"
                        @selected(old('status', $student->status) === 'inactive')>
                        Ngừng hoạt động
                    </option>
                </select>

                @error('status')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3 border-t border-gray-100 pt-5">
                <a href="{{ route('students.index') }}"
                   class="rounded-lg border border-gray-300 px-5 py-2 font-medium text-gray-700 hover:bg-gray-50">
                    Hủy
                </a>

                <button type="submit"
                        class="rounded-lg bg-blue-700 px-5 py-2 font-medium text-white hover:bg-blue-800">
                    Cập nhật học viên
                </button>
            </div>
        </form>
    </div>
@endsection
