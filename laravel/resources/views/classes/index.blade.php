@extends('layouts.app')

@section('title', 'Quản lý lớp học')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Quản lý lớp học
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Danh sách các lớp học tại Codestar Academy
            </p>
        </div>

        <a href="{{ route('classes.create') }}"
           class="rounded-lg bg-blue-700 px-4 py-2 font-medium text-white hover:bg-blue-800">
            + Thêm lớp học
        </a>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="px-5 py-4">STT</th>
                        <th class="px-5 py-4">Tên lớp</th>
                        <th class="px-5 py-4">Khóa học</th>
                        <th class="px-5 py-4">Ngày bắt đầu</th>
                        <th class="px-5 py-4">Ngày kết thúc</th>
                        <th class="px-5 py-4">Học viên</th>
                        <th class="px-5 py-4">Trạng thái</th>
                        <th class="px-5 py-4 text-center">Thao tác</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($classes as $class)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4">
                                {{ $classes->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4 font-medium text-gray-800">
                                {{ $class->name }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $class->course->name }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $class->start_date?->format('d/m/Y') ?? 'Chưa có' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $class->end_date?->format('d/m/Y') ?? 'Chưa có' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $class->registrations_count }}
                            </td>

                            <td class="px-5 py-4">
                                @if ($class->status === 'active')
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                        Hoạt động
                                    </span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                        Ngừng hoạt động
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-3">
                                    <a href="{{ route('classes.show', $class) }}"
                                       class="font-medium text-blue-600 hover:underline">
                                        Xem
                                    </a>

                                    <a href="{{ route('classes.edit', $class) }}"
                                       class="font-medium text-amber-600 hover:underline">
                                        Sửa
                                    </a>

                                    <form action="{{ route('classes.destroy', $class) }}"
                                          method="POST"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa lớp học này?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="font-medium text-red-600 hover:underline">
                                            Xóa
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8"
                                class="px-5 py-10 text-center text-gray-500">
                                Chưa có lớp học nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-100 px-5 py-4">
            {{ $classes->links() }}
        </div>
    </div>
@endsection
