<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Employee App')</title>
    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
<script src="https://cdn.tailwindcss.com"></script>

    
</head>
<body class="min-h-screen bg-[linear-gradient(135deg,#6366f1,#ec4899_55%,#f59e0b)] bg-fixed p-4 text-gray-800 antialiased">
    @yield('content')
</body>
</html>