<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'PointKita')</title>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="min-h-screen bg-surface-ivory">

    @include('components.toast')

    <main class="flex-1 flex items-center justify-center w-full px-6 py-space-xl">
        <div class="flex flex-col w-full items-center justify-center py-space-xl">
            @yield('content')
        </div>
    </main>

    <script src="{{ asset('js/toast.js') }}"></script>

    @stack('scripts')

</body>

</html>
