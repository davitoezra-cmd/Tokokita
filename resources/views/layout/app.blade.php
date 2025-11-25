<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Toko Kita')</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.2/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">

<header class="bg-gray-800 text-white p-4 flex justify-between items-center">
    <a href="{{ route('products.index') }}" class="font-bold text-xl">Toko Kita</a>
    <nav>
        @auth
            <span class="mr-4">Hi, {{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="bg-red-500 px-3 py-1 rounded hover:bg-red-600">Logout</button>
            </form>
        @else
            <a href="{{ route('login.form') }}" class="mr-2 hover:underline">Login</a>
            <a href="{{ route('register.form') }}" class="hover:underline">Register</a>
        @endauth
    </nav>
</header>

<main class="container mx-auto mt-6">
    @yield('content')
</main>

<footer class="bg-gray-800 text-white text-center p-4 mt-10">
    &copy; {{ date('Y') }} Toko Kita
</footer>

</body>
</html>
