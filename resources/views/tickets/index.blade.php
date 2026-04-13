@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto py-10">
        <h2 class="text-2xl font-semibold mb-4">My Tickets</h2>

        <a href="{{ route('tickets.create') }}" class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded">Create Ticket</a>

        @if($tickets->count())
            <ul class="space-y-3">
                @foreach($tickets as $t)
                    <li class="p-4 bg-white dark:bg-gray-800 rounded border">
                        <a href="{{ route('tickets.show', $t->id) }}" class="font-medium text-blue-600 dark:text-blue-400">{{ $t->title }}</a>
                        <div class="text-sm text-gray-600 dark:text-gray-400">{{ ucfirst($t->category) }} • {{ ucfirst($t->priority) }} • {{ $t->status }}</div>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="text-gray-600">You have not created any tickets yet.</div>
        @endif
    </div>
@endsection
