@extends('layouts.app')

@section('title', 'Quản lý đăng ký')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Quản lý đăng ký
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Danh sách đăng ký khóa học của học viên
            </p>
        </div>

        <a href="{{ route('registrations.create') }}"
           class="rounded-lg bg-blue-700 px-4 py-2 font-medium text-white hover:bg-blue-800">
            + Thêm đăng ký
        </a>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="px-5 py-4">STT</th>
                        <th class="px-5 py-4">Học viên</th>
                        <th class="px-5 py-4">Khóa học</th>
                        <th class="px-5 py-4">Lớp học</th>
                        <th class="px-5 py-4">Số điện thoại</th>
                        <th class="px-5 py-4">Ngày đăng ký</th>
                        <th class="px-5 py-4 text-center">Thao tác</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($registrations as $registration)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4">
                                {{ $registrations->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4 font-medium text-gray-800">
                                {{ $registration->fullname }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $registration->course->name }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $registration->courseClass?->name ?? 'Chưa xếp lớp' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $registration->phone ?? '—' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $registration->created_at?->format('d/m/Y') }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-3">
                                    <a href="{{ route('registrations.show', $registration) }}"
                                       class="font-medium text-blue-600 hover:underline">
                                        Xem
                                    </a>

                                    <a href="{{ route('registrations.edit', $registration) }}"
                                       class="font-medium text-amber-600 hover:underline">
                                        Sửa
                                    </a>

                                    <form action="{{ route('registrations.destroy', $registration) }}"
                                          method="POST"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa đăng ký này?')">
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
                            <td colspan="7"
                                class="px-5 py-10 text-center text-gray-500">
                                Chưa có đăng ký nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-100 px-5 py-4">
            {{ $registrations->links() }}
        </div>
    </div>
@endsection
