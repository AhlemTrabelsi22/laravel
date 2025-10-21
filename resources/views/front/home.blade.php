@extends('front.layouts.app')

@section('title', 'Home')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-3xl font-bold mb-4">Welcome to Waste2Product</h1>
                <p class="text-gray-600 mb-6">
                    Your sustainable marketplace for waste management and recycling solutions.
                </p>

                @guest
                    <div class="flex gap-4">
                        <a href="{{ route('front.login') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Login
                        </a>
                    </div>
                @else
                    <p class="text-lg">
                        Hello, <strong>{{ Auth::user()->name }}</strong>! Welcome back.
                    </p>
                @endguest
            </div>
        </div>
    </div>
</div>
@endsection
