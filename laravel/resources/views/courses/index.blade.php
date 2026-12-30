
@extends('layouts.app')

@section('title', 'Quản lý khóa học')

@section('content')

<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">
            Quản lý khóa học
        </h1>
        <p class="mt-1 text-gray-500">
            Danh sách các khóa học tại Codestar Academy
        </p>
    </div>

    <a href="{{ route('courses.create') }}"
       class="rounded-lg bg-blue-600 px-5 py-3 font-medium text-white hover:bg-blue-700">
        + Thêm khóa học
    </a>
</div>

<div class="overflow-hidden rounded-xl bg-white shadow">

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-6 py-4">#</th>
                    <th class="px-6 py-4">Tên khóa học</th>
                    <th class="px-6 py-4">Học phí</th>
                    <th class="px-6 py-4">Thời lượng</th>
                    <th class="px-6 py-4">Lớp học</th>
                    <th class="px-6 py-4">Đăng ký</th>
                    <th class="px-6 py-4">Trạng thái</th>
                    <th class="px-6 py-4 text-center">Thao tác</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

                @forelse ($courses as $course)
                    <tr class="hover:bg-gray-50">

                        <td class="px-6 py-4">
                            {{ $courses->firstItem() + $loop->index }}
                        </td>

                        <td class="px-6 py-4 font-medium text-gray-900">
                            {{ $course->name }}
                        </td>

                        <td class="px-6 py-4">
                            {{ number_format($course->fee, 0, ',', '.') }} đ
                        </td>

                        <td class="px-6 py-4">
                            {{ $course->duration ?? 'Chưa cập nhật' }}
                            @if ($course->duration)
                                ngày
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            {{ $course->classes_count }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $course->registrations_count }}
                        </td>

                        <td class="px-6 py-4">
                            @if ($course->status === 'active')
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                    Hoạt động
                                </span>
                            @else
                                <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                                    Ngừng hoạt động
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-3">

                                <a href="{{ route('courses.show', $course) }}"
                                   class="text-blue-600 hover:underline">
                                    Xem
                                </a>

                                <a href="{{ route('courses.edit', $course) }}"
                                   class="text-amber-600 hover:underline">
                                    Sửa
                                </a>

                                <form action="{{ route('courses.destroy', $course) }}"
                                      method="POST"
                                      onsubmit="return confirm('Bạn có chắc muốn xóa khóa học này?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="text-red-600 hover:underline">
                                        Xóa
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-10 text-center text-gray-500">
                            Chưa có khóa học nào.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    <div class="border-t border-gray-100 px-6 py-4">
        {{ $courses->links() }}
    </div>

</div>

@endsection
