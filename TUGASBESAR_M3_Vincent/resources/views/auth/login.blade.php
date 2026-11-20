<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Modul Ekspedisi Kirim</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-slate-800 to-teal-700 min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-sm bg-white rounded-xl shadow-xl border-t-8 border-teal-600 p-8">
        <h1 class="text-2xl font-bold text-slate-800 text-center">Modul Ekspedisi Kirim</h1>
        <p class="text-center text-teal-700 mb-6">Silakan login</p>

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <label class="block text-sm font-semibold mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-teal-600">
            @error('email') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror

            <label class="block text-sm font-semibold mb-1 mt-4">Password</label>
            <input type="password" name="password"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-teal-600">

            <button type="submit" class="w-full mt-6 bg-teal-600 hover:bg-teal-700 text-white py-2 rounded-lg text-sm">
                Login
            </button>
        </form>
    </div>
</body>
</html>