<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Tokokita</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-blue-100 to-blue-300 min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-xl">
        
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">
            Selamat Datang 👋
        </h2>
        <p class="text-center text-gray-600 mb-6">
            Silakan login untuk melanjutkan
        </p>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="/login" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block mb-1 text-gray-700 font-medium">Email</label>
                <input 
                    type="email" 
                    name="email"
                    class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-400 outline-none"
                    placeholder="example@gmail.com"
                >
            </div>

            <div>
                <label class="block mb-1 text-gray-700 font-medium">Password</label>
                <input 
                    type="password" 
                    name="password"
                    class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-400 outline-none"
                    placeholder="••••••••"
                >
            </div>

            <button 
                type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-xl font-semibold transition duration-200"
            >
                Login
            </button>
        </form>

        <p class="text-sm text-center text-gray-600 mt-6">
            Belum punya akun?
            <a href="/register" class="text-blue-600 hover:underline">Daftar sekarang</a>
        </p>

    </div>

</body>
</html>
