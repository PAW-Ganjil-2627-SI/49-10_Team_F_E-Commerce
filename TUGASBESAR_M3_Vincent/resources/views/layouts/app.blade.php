<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Modul Ekspedisi Kirim</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-slate-800 to-teal-700 min-h-screen py-10 px-4">
    <div class="max-w-5xl mx-auto bg-white rounded-xl shadow-xl border-t-8 border-teal-600 p-8">
        <h1 class="text-2xl font-bold text-slate-800 text-center">Modul Ekspedisi Kirim</h1>
        <p class="text-center text-teal-700 mb-6">@yield('subjudul')</p>

        @if (session('success'))
            <div class="mb-4 rounded-lg bg-green-100 text-green-800 px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
