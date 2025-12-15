<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LenSymphony') - LenSymphony</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-gray-100 font-sans antialiased flex flex-col min-h-screen">
<header class="bg-gray-800 border-b border-gray-700 shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col md:flex-row justify-between items-center gap-4">
        <a href="/" class="flex items-center gap-2 font-bold text-xl text-white hover:text-indigo-400 transition">
            <svg viewBox="0 0 24 24" fill="currentColor" class="w-8 h-8 text-indigo-500">
                <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
            </svg>
            LenSymphony
        </a>

        <x-navigation />
    </div>
</header>

{{-- ALERT BOX --}}
@if(session('status'))
    @php
        $type = session('status_type', 'success');
        $styles = [
            'success' => 'bg-green-50 text-green-800 border-green-400',
            'error'   => 'bg-red-50 text-red-800 border-red-400',
            'warning' => 'bg-yellow-50 text-yellow-800 border-yellow-400',
        ];
    @endphp
    <div class="max-w-3xl mx-auto mt-4 px-6 py-4 rounded-lg shadow-sm border-l-4 {{ $styles[$type] ?? $styles['success'] }}">
        {{ session('status') }}
    </div>
@endif

<main class="flex-grow w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @yield('content')
</main>

<x-footer />

</body>
</html>
