```blade
@extends('layouts.app')

@section('title', 'Chi tiết lớp học')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <a href="{{ route('classes.index') }}"
               class="text-sm font-medium text-blue-600 hover:underline">
                ← Quay lại danh sách lớp
            </a>

            <h1 class="mt-3 text-2xl font-bold text-gray-800">
                {{ $course_class->name }}
            </h1>
        </div>

        <a href="{{ route('classes.edit', $course_class) }}"
           class="rounded-lg bg-amber-500 px-4 py-2 font-medium text-white hover:bg-amber-600">
            Chỉnh sửa
        </a>
    </div>

    <div class="mb-8 grid gap-5 md:grid-cols-2">
        <div class="rounded-xl bg-white p-6 shadow">
            <h2 class="mb-4 text-lg font-semibold text-gray-800">
                Thông tin lớp học
            </h2>

            <dl class="space-y-4">
                <div>
                    <dt class="text-sm text-gray-500">Tên lớp</dt>
                    <dd class="mt-1 font-medium">
                        {{ $course_class->name }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Khóa học</dt>
                    <dd class="mt-1 font-medium">
                        {{ $course_class->course->name }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Ngày bắt đầu</dt>
                    <dd class="mt-1 font-medium">
                        {{ $course_class->start_date?->format('d/m/Y') ?? 'Chưa có' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Ngày kết thúc</dt>
                    <dd class="mt-1 font-medium">
                        {{ $course_class->end_date?->format('d/m/Y') ?? 'Chưa có' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Trạng thái</dt>
                    <dd class="mt-1">
                        @if ($course_class->status === 'active')
                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                Hoạt động
                            </span>
                        @else
                            <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                Ngừng hoạt động
                            </span>
                        @endif
                    </dd>
                </div>
            </dl>
        </div>

        <div class="rounded-xl bg-white p-6 shadow">
            <h2 class="mb-4 text-lg font-semibold text-gray-800">
                Thống kê học viên
            </h2>

            <p class="text-sm text-gray-500">
                Số học viên đã đăng ký
            </p>

            <p class="mt-2 text-4xl font-bold text-blue-700">
                {{ $course_class->registrations->count() }}
            </p>
        </div>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow">
        <div class="border-b border-gray-100 px-6 py-4">
            <h2 class="text-lg font-semibold text-gray-800">
                Danh sách học viên
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="px-6 py-4">STT</th>
                        <th class="px-6 py-4">Họ và tên</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Số điện thoại</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($course_class->registrations as $index => $registration)
                        <tr>
                            <td class="px-6 py-4">{{ $index + 1 }}</td>

                            <td class="px-6 py-4 font-medium">
                                {{ $registration->fullname }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $registration->user->email }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $registration->phone ?? 'Chưa có' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4"
                                class="px-6 py-8 text-center text-gray-500">
                                Lớp học chưa có học viên đăng ký.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
```