<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'غصن التنمية') — Ghosn Al Tanmiya</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Kufi+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    <div class="app">

        <x-layout.topbar>
            <x-slot:start>@yield('topbar-start')</x-slot:start>
            <x-slot:end>@yield('topbar-end')</x-slot:end>
        </x-layout.topbar>

        <div class="app__body">
            <div data-sidebar-backdrop class="sidebar-backdrop"></div>

            <x-layout.sidebar :active="$activeNav ?? ''" />

            <main class="app__main">
                @yield('content')
            </main>
        </div>

    </div>

    @stack('scripts')
</body>
</html>
