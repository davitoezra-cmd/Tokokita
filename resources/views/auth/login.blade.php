extends('layout.app')
@section('title','Login')

@section('content')
<div class="flex justify-center items-center min-h-screen bg-gray-100">
    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
        <h2 class="text-3xl font-bold text-center mb-6">Login</h2>
        <form action="{{ route('login') }}" method="POST" class="flex flex-col gap-4">
            @csrf
            <input type="email" name="email" placeholder="Email"
                class="border border-gray-300 p-3 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            <input type="password" name="password" placeholder="Password"
                class="border border-gray-300 p-3 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button type="submit"
                class="bg-blue-500 text-white py-3 rounded hover:bg-blue-600 transition">Login</button>
        </form>
        <p class="mt-4 text-center text-gray-600">
            Belum punya akun? 
            <a href="{{ route('register.form') }}" class="text-blue-500 hover:underline">Register</a>
        </p>
    </div>
</div>
@endsection