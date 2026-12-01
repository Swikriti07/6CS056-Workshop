@props(['title' => 'Training Institute'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    {{-- add the CSS link your Workshop 2 pages used --}}
</head>
<body>
    <x-navbar />

    <main>
        @if (session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        {{ $slot }}
    </main>
</body>
</html>