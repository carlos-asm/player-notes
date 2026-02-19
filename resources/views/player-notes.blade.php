<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Player Notes - {{ $player->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen p-6">
    <div class="max-w-3xl mx-auto">
        <div class="mb-6">
            <a href="{{ url('/players') }}" class="text-indigo-600 hover:underline text-sm">&larr; Back</a>
            <h1 class="text-2xl font-bold mt-2">Notes for {{ $player->name }}</h1>
            <p class="text-gray-500 text-sm">{{ $player->email }}</p>
        </div>

        @auth
            @livewire('player-notes-list', ['player' => $player])
        @else
            <p class="text-gray-500">
                @if(Route::has('login'))
                    Please <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">log in</a> to view and add notes.
                @else
                    Please log in to view and add notes. (Install Laravel Breeze for authentication.)
                @endif
            </p>
        @endauth
    </div>
    @livewireScripts
</body>
</html>
