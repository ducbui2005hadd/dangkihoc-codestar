@extends('layouts.app')

@section('title', 'Quản lý học viên')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Quản lý học viên
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Danh sách tài khoản học viên Codestar Academy
            </p>
        </div>

        <a href="{{ route('students.create') }}"
           class="rounded-lg bg-blue-700 px-4 py-2 font-medium text-white hover:bg-blue-800">
            + Thêm học viên
        </a>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="px-5 py-4">STT</th>
                        <th class="px-5 py-4">Họ và tên</th>
                        <th class="px-5 py-4">Email</th>
                        <th class="px-5 py-4">Số đăng ký</th>
                        <th class="px-5 py-4">Trạng thái</th>
                        <th class="px-5 py-4 text-center">Thao tác</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($students as $student)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4">
                                {{ $students->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4 font-medium text-gray-800">
                                {{ $student->name }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $student->email }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $student->registrations_count }}
                            </td>

                            <td class="px-5 py-4">
                                @if ($student->status === 'active')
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
                                    <a href="{{ route('students.show', $student) }}"
                                       class="font-medium text-blue-600 hover:underline">
                                        Xem
                                    </a>

                                    <a href="{{ route('students.edit', $student) }}"
                                       class="font-medium text-amber-600 hover:underline">
                                        Sửa
                                    </a>

                                    <form action="{{ route('students.destroy', $student) }}"
                                          method="POST"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa học viên này?')">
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
                            <td colspan="6"
                                class="px-5 py-10 text-center text-gray-500">
                                Chưa có học viên nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-100 px-5 py-4">
            {{ $students->links() }}
        </div>
    </div>
@endsection
