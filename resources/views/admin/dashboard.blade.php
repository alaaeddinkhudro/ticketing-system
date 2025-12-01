@extends('layout.master')

@section('content')
    <div class="bg-white rounded-lg p-8 shadow-lg">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold">Admin Dashboard</h1>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition-colors">
                    Logout
                </button>
            </form>
        </div>
        
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-md">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-6">
            <p class="text-lg">Welcome, <strong>{{ Auth::user()->name }}</strong>!</p>
            <p class="text-gray-600">{{ Auth::user()->email }}</p>
        </div>

        <div class="">
        </div>
    </div>
@endsection