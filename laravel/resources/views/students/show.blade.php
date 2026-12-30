@extends('layouts.app')

@section('title', 'Chi tiết học viên')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <a href="{{ route('students.index') }}"
               class="text-sm font-medium text-blue-600 hover:underline">
                ← Quay lại danh sách học viên
            </a>

            <h1 class="mt-3 text-2xl font-bold text-gray-800">
                {{ $student->name }}
            </h1>
        </div>

        <a href="{{ route('students.edit', $student) }}"
           class="rounded-lg bg-amber-500 px-4 py-2 font-medium text-white hover:bg-amber-600">
            Chỉnh sửa
        </a>
    </div>

    <div class="mb-8 grid gap-5 md:grid-cols-2">
        <div class="rounded-xl bg-white p-6 shadow">
            <h2 class="mb-4 text-lg font-semibold text-gray-800">
                Thông tin học viên
            </h2>

            <dl class="space-y-4">
                <div>
                    <dt class="text-sm text-gray-500">Họ và tên</dt>
                    <dd class="mt-1 font-medium">
                        {{ $student->name }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Email</dt>
                    <dd class="mt-1 font-medium">
                        {{ $student->email }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Trạng thái</dt>
                    <dd class="mt-1">
                        @if ($student->status === 'active')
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

                <div>
                    <dt class="text-sm text-gray-500">Ngày tạo tài khoản</dt>
                    <dd class="mt-1 font-medium">
                        {{ $student->created_at?->format('d/m/Y H:i') ?? 'Không có dữ liệu' }}
                    </dd>
                </div>
            </dl>
        </div>

        <div class="rounded-xl bg-white p-6 shadow">
            <h2 class="mb-4 text-lg font-semibold text-gray-800">
                Thống kê đăng ký
            </h2>

            <p class="text-sm text-gray-500">
                Tổng số đăng ký khóa học
            </p>

            <p class="mt-2 text-4xl font-bold text-blue-700">
                {{ $student->registrations->count() }}
            </p>
        </div>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow">
        <div class="border-b border-gray-100 px-6 py-4">
            <h2 class="text-lg font-semibold text-gray-800">
                Lịch sử đăng ký khóa học
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="px-6 py-4">STT</th>
                        <th class="px-6 py-4">Khóa học</th>
                        <th class="px-6 py-4">Lớp học</th>
                        <th class="px-6 py-4">Ngày đăng ký</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($student->registrations as $index => $registration)
                        <tr>
                            <td class="px-6 py-4">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-6 py-4 font-medium">
                                {{ $registration->course->name }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $registration->courseClass?->name ?? 'Chưa xếp lớp' }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $registration->created_at?->format('d/m/Y') ?? 'Không có dữ liệu' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4"
                                class="px-6 py-8 text-center text-gray-500">
                                Học viên chưa đăng ký khóa học nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
