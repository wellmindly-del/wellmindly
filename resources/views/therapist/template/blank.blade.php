<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modal View</title>

    <!-- Tailwind / App CSS (same as your normal layout uses) -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <!-- If you use any JS -->
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>

<body class="bg-transparent">
    @yield('main')
</body>
</html>
