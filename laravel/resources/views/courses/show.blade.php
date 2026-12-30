
@extends('layouts.app')

@section('title', 'Chi tiết khóa học')

@section('content')

<div class="mb-6 flex items-center justify-between">
    <div>
        <a href="{{ route('courses.index') }}"
           class="text-sm text-blue-600 hover:underline">
            ← Quay lại danh sách
        </a>

        <h1 class="mt-3 text-3xl font-bold text-gray-900">
            {{ $course->name }}
        </h1>

        <p class="mt-1 text-gray-500">
            Thông tin chi tiết khóa học
        </p>
    </div>

    <a href="{{ route('courses.edit', $course) }}"
       class="rounded-lg bg-amber-500 px-5 py-3 font-medium text-white hover:bg-amber-600">
        Chỉnh sửa
    </a>
</div>

<div class="grid gap-6 md:grid-cols-2">

    <div class="rounded-xl bg-white p-6 shadow">
        <h2 class="mb-5 text-lg font-bold text-gray-900">
            Thông tin khóa học
        </h2>

        <div class="space-y-4">

            <div>
                <p class="text-sm text-gray-500">Tên khóa học</p>
                <p class="font-medium">{{ $course->name }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Mô tả</p>
                <p>{{ $course->description ?: 'Chưa có mô tả' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Học phí</p>
                <p class="font-medium">
                    {{ number_format($course->fee, 0, ',', '.') }} đ
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Thời lượng</p>
                <p class="font-medium">
                    {{ $course->duration ? $course->duration . ' ngày' : 'Chưa cập nhật' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Trạng thái</p>

                @if ($course->status === 'active')
                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                        Hoạt động
                    </span>
                @else
                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                        Ngừng hoạt động
                    </span>
                @endif
            </div>

            <div>
                <p class="text-sm text-gray-500">Ngày tạo</p>
                <p>{{ $course->created_at->format('d/m/Y H:i') }}</p>
            </div>

        </div>
    </div>

    <div class="rounded-xl bg-white p-6 shadow">
        <h2 class="mb-5 text-lg font-bold text-gray-900">
            Thống kê
        </h2>

        <div class="grid grid-cols-2 gap-4">

            <div class="rounded-lg bg-blue-50 p-5">
                <p class="text-sm text-blue-700">Tổng số lớp</p>
                <p class="mt-2 text-3xl font-bold text-blue-800">
                    {{ $course->classes->count() }}
                </p>
            </div>

            <div class="rounded-lg bg-green-50 p-5">
                <p class="text-sm text-green-700">Tổng đăng ký</p>
                <p class="mt-2 text-3xl font-bold text-green-800">
                    {{ $course->registrations->count() }}
                </p>
            </div>

        </div>
    </div>

</div>

<div class="mt-6 rounded-xl bg-white p-6 shadow">
    <h2 class="mb-4 text-lg font-bold text-gray-900">
        Danh sách lớp học
    </h2>

    @forelse ($course->classes as $class)
        <div class="flex items-center justify-between border-b border-gray-100 py-3 last:border-0">
            <div>
                <p class="font-medium">{{ $class->name }}</p>
                <p class="text-sm text-gray-500">
                    {{ $class->start_date ? $class->start_date->format('d/m/Y') : 'Chưa có ngày bắt đầu' }}
                    -
                    {{ $class->end_date ? $class->end_date->format('d/m/Y') : 'Chưa có ngày kết thúc' }}
                </p>
            </div>

            <span class="text-sm text-gray-600">
                {{ $class->status === 'active' ? 'Hoạt động' : 'Ngừng hoạt động' }}
            </span>
        </div>
    @empty
        <p class="py-4 text-center text-gray-500">
            Khóa học chưa có lớp nào.
        </p>
    @endforelse
</div>

@endsection