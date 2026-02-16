<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Education Center System</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-100 font-sans">

<div class="flex h-screen overflow-hidden">

    <!-- Sidebar -->
    @include('partials.sidebar')

    <!-- Main Content -->
    <div class="flex flex-col flex-1">

        <!-- Navbar -->
        @include('partials.navbar')

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto p-6">
            <div class="max-w-7xl mx-auto">
                @yield('content')
            </div>
        </main>

    </div>
</div>

</body>
</html>