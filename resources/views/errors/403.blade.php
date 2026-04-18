<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Forbidden</title>
    @vite(['resources/css/app.css'])
</head>
<body class="antialiased">
    <div class="min-h-screen flex flex-col items-center justify-center bg-gray-100">
        <div class="ef-legacy-card p-8 rounded-lg shadow-md text-center">
            <h1 class="text-6xl font-bold text-red-600 mb-4">403</h1>
            <p class="text-xl text-gray-700 mb-6">You are not authorized to access this page.</p>
            <a href="{{ url('/') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded">
                Return Home
            </a>
        </div>
    </div>
</body>
</html>
