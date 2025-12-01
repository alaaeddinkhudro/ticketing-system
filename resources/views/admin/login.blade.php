@extends('layout.master')

@section('content')
    <div class="bg-white rounded-lg p-8 shadow-lg max-w-md mx-auto">
        <h1 class="text-2xl font-semibold mb-6 text-center">Admin Login</h1>
        
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-md">
                {{ session('success') }}
            </div>
        @endif
        
        <form action="{{ route('login.submit') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium mb-2">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" autofocus
                    class="w-full px-4 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="block text-sm font-medium mb-2">Password</label>
                <input type="password" id="password" name="password"
                    class="w-full px-4 py-2 rounded-md border border-[#e3e3e0] bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 @error('password') border-red-500 @enderror">
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                    <span class="ml-2 text-sm text-gray-600">Remember me</span>
                </label>
            </div>
            
            <button type="submit" 
                class="w-full bg-black text-white px-6 py-3 rounded-md hover:bg-gray-800 transition-colors">
                Login
            </button>
        </form>
    </div>
@endsection