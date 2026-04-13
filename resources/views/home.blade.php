@extends('layouts.app')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gray-900 text-white">
        <div class="container mx-auto px-6">
            <div class="bg-white/5 backdrop-blur rounded-lg shadow-lg p-8 md:flex md:items-center md:justify-between">
                <div class="md:w-1/2 text-left">
                    <h1 class="text-4xl font-extrabold text-white mb-3">IT Help-Desk</h1>
                    <p class="text-gray-300 mb-6">Submit and track IT support tickets — fast, simple, and responsive.</p>

                    <div class="flex flex-wrap gap-3">
                        @auth
                            <a href="{{ route('tickets.create') }}" class="inline-block px-5 py-2 bg-blue-600 text-white rounded-md">Submit Ticket</a>
                            <a href="{{ route('tickets.index') }}" class="inline-block px-5 py-2 border border-gray-700 text-gray-100 rounded-md">My Tickets</a>

                            @if(auth()->user()->can('viewAny', App\Models\Ticket::class) || (method_exists(auth()->user(), 'isAdmin') && auth()->user()->isAdmin()))
                                <a href="{{ route('admin.tickets.index') }}" class="inline-block px-5 py-2 bg-gray-800 text-white rounded-md">Admin Tickets</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="inline-block px-5 py-2 bg-blue-600 text-white rounded-md">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-block px-5 py-2 border border-gray-700 text-gray-100 rounded-md">Register</a>
                            @endif
                        @endauth
                    </div>

                    <div class="mt-6 text-sm text-gray-400">Need help? Create a ticket or contact IT for urgent issues.</div>
                </div>

                <div class="md:w-1/2 mt-6 md:mt-0 flex justify-center">
                    <x-application-logo class="h-40 w-40 text-white/80" />
                </div>
            </div>
        </div>
    </div>
@endsection
