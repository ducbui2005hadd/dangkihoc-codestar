@extends('layouts.app')

@section('title', 'Chi tiết đăng ký')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <a href="{{ route('registrations.index') }}"
               class="text-sm font-medium text-blue-600 hover:underline">
                ← Quay lại danh sách đăng ký
            </a>

            <h1 class="mt-3 text-2xl font-bold text-gray-800">
                Chi tiết đăng ký
            </h1>
        </div>

        <a href="{{ route('registrations.edit', $registration) }}"
           class="rounded-lg bg-amber-500 px-4 py-2 font-medium text-white hover:bg-amber-600">
            Chỉnh sửa
        </a>
    </div>

    <div class="rounded-xl bg-white p-6 shadow">
        <h2 class="mb-5 text-lg font-semibold text-gray-800">
            Thông tin đăng ký
        </h2>

        <dl class="grid gap-6 md:grid-cols-2">
            <div>
                <dt class="text-sm text-gray-500">Học viên</dt>
                <dd class="mt-1 font-medium text-gray-800">
                    {{ $registration->fullname }}
                </dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">Email tài khoản</dt>
                <dd class="mt-1 font-medium text-gray-800">
                    {{ $registration->user->email }}
                </dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">Khóa học</dt>
                <dd class="mt-1 font-medium text-gray-800">
                    {{ $registration->course->name }}
                </dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">Lớp học</dt>
                <dd class="mt-1 font-medium text-gray-800">
                    {{ $registration->courseClass?->name ?? 'Chưa xếp lớp' }}
                </dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">Số điện thoại</dt>
                <dd class="mt-1 font-medium text-gray-800">
                    {{ $registration->phone ?? 'Chưa cập nhật' }}
                </dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">Ngày đăng ký</dt>
                <dd class="mt-1 font-medium text-gray-800">
                    {{ $registration->created_at?->format('d/m/Y H:i') ?? 'Không có dữ liệu' }}
                </dd>
            </div>
        </dl>

        @if ($registration->image)
            <div class="mt-6">
                <p class="mb-2 text-sm text-gray-500">Ảnh học viên</p>

                <img src="{{ asset('storage/' . $registration->image) }}"
                     alt="Ảnh học viên"
                     class="h-40 w-40 rounded-lg object-cover">
            </div>
        @endif
    </div>
@endsection
