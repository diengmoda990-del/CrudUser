<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-100">

<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    @include('layouts.nav-admin')

    <!-- CONTENT -->
    <main class="flex-1 p-6">
        @isset($header)
            <header class="mb-6">
                {{ $header }}
            </header>
        @endisset

        {{ $slot }}
    </main>

</div>

</body>
</html>