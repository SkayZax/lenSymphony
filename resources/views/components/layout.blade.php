@props(['title' => 'LenSymphony'])

    <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <title>{{ $title }} - LenSymphony</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-gray-100 font-sans antialiased flex flex-col min-h-screen">

<x-header />

{{-- ALERT BOX --}}
@if(session('status'))
    <div class="max-w-3xl mx-auto mt-4 px-6 py-4 rounded-lg shadow-sm border-l-4
        @switch(session('status_type', 'success'))
            @case('success') bg-green-50 text-green-800 border-green-400 @break
            @case('error') bg-red-50 text-red-800 border-red-400 @break
            @case('warning') bg-yellow-50 text-yellow-800 border-yellow-400 @break
            @default bg-green-50 text-green-800 border-green-400
        @endswitch">
        {{ session('status') }}
    </div>
@endif

<main class="flex-grow w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{ $slot }}
</main>

<x-footer />

</body>
</html>
