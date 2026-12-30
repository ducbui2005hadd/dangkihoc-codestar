
@extends('layouts.app')

@section('title', 'Thêm khóa học')

@section('content')

<div class="mb-6">
    <a href="{{ route('courses.index') }}"
       class="text-sm text-blue-600 hover:underline">
        ← Quay lại danh sách
    </a>

    <h1 class="mt-3 text-3xl font-bold text-gray-900">
        Thêm khóa học
    </h1>

    <p class="mt-1 text-gray-500">
        Nhập thông tin khóa học mới.
    </p>
</div>

<div class="max-w-3xl rounded-xl bg-white p-8 shadow">

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf

        <div class="mb-5">
            <label for="name" class="mb-2 block font-medium">
                Tên khóa học <span class="text-red-500">*</span>
            </label>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                required
                class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:outline-none"
                placeholder="Ví dụ: PHP Web Development"
            >

            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-5">
            <label for="description" class="mb-2 block font-medium">
                Mô tả
            </label>

            <textarea
                id="description"
                name="description"
                rows="4"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:outline-none"
                placeholder="Mô tả nội dung khóa học..."
            >{{ old('description') }}</textarea>

            @error('description')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-5 grid gap-5 md:grid-cols-2">
            <div>
                <label for="fee" class="mb-2 block font-medium">
                    Học phí (VNĐ) <span class="text-red-500">*</span>
                </label>

                <input
                    type="number"
                    id="fee"
                    name="fee"
                    value="{{ old('fee', 0) }}"
                    min="0"
                    step="1000"
                    required
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:outline-none"
                >

                @error('fee')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="duration" class="mb-2 block font-medium">
                    Thời lượng (ngày)
                </label>

                <input
                    type="number"
                    id="duration"
                    name="duration"
                    value="{{ old('duration') }}"
                    min="1"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:outline-none"
                    placeholder="Ví dụ: 90"
                >

                @error('duration')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mb-8">
            <label for="status" class="mb-2 block font-medium">
                Trạng thái
            </label>

            <select
                id="status"
                name="status"
                required
                class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:outline-none"
            >
                <option value="active" @selected(old('status', 'active') === 'active')>
                    Hoạt động
                </option>

                <option value="inactive" @selected(old('status') === 'inactive')>
                    Ngừng hoạt động
                </option>
            </select>

            @error('status')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('courses.index') }}"
               class="rounded-lg border border-gray-300 px-5 py-3 hover:bg-gray-50">
                Hủy
            </a>

            <button
                type="submit"
                class="rounded-lg bg-blue-600 px-5 py-3 font-medium text-white hover:bg-blue-700"
            >
                Lưu khóa học
            </button>
        </div>

    </form>

</div>

@endsection
