<!-- auth/login.blade.php -->
@extends('layout.app')
@section('title','Register')
@section('content')
<div class="max-w-md mx-auto mt-12 bg-white p-6 rounded shadow-lg">
    <h2 class="text-2xl font-bold mb-6 text-center">Registrasi</h2>
    <form action="{{ route('register.store') }}" method="POST" class="flex flex-col gap-4">
        @csrf
        <input type="email" name="email" placeholder="Email" class="border p-2 rounded">
        <input type="password" name="password" placeholder="Password" class="border p-2 rounded">
        <button type="submit" class="bg-blue-500 text-white p-2 rounded hover:bg-blue-600 transition">Register</button>
    </form>
    <p class="mt-4 text-center">sudah punya akun? <a href="{{ route('login.form') }}" class="text-blue-500 hover:underline">login</a></p>
</div>
@endsection
