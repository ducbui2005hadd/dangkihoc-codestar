
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Codestar Academy')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 text-gray-800">

    <header class="bg-blue-800 text-white shadow">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
            <a href="{{ url('/') }}" class="text-xl font-bold">
                Codestar Academy
            </a>

            <nav class="flex flex-wrap items-center gap-6">
            <a href="{{ route('courses.index') }}" class="hover:text-blue-200">
                Khóa học
            </a>

            <a href="{{ route('classes.index') }}" class="hover:text-blue-200">
                Lớp học
            </a>

            <a href="{{ route('students.index') }}" class="hover:text-blue-200">
                Học viên
            </a>

            <a href="{{ route('registrations.index') }}" class="hover:text-blue-200">
                Đăng ký
            </a>
        </nav>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-6 py-8">

        @if (session('success'))
            <div class="mb-6 rounded-lg bg-green-100 px-4 py-3 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-lg bg-red-100 px-4 py-3 text-red-800">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

</body>
</html>
