<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Modul Ekspedisi Kirim</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
    
    body {
        background-color: #F5F0EB !important;
        background-image: none !important;
        color: #2B180D !important;
    }
    .bg-slate-800 {
        background-color: #3D2314 !important;
    } 
     .bg-slate-800:hover {
        background-color: #52301C !important;
    }
    .text-slate-800 {
        color: #3D2314 !important;
    }
    .text-teal-700 {
        color: #6F4E37 !important;
    }
    .border-t-8 {
        border-color: #3D2314 !important;
    }
    table {
        background-color: #FFFFFF !important;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
    }
</style>  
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