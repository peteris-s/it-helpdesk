@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto py-8">
        <h2 class="text-2xl font-semibold mb-4">All Tickets</h2>

        <form method="GET" class="mb-4 grid grid-cols-1 md:grid-cols-6 gap-3">
            <input type="text" name="id" placeholder="ID" value="{{ request('id') }}" class="rounded-md" />
            <select name="status" class="rounded-md text-black">
                <option value="">Status</option>
                <option value="open" {{ request('status')=='open'?'selected':'' }}>Open</option>
                <option value="in_progress" {{ request('status')=='in_progress'?'selected':'' }}>In Progress</option>
                <option value="closed" {{ request('status')=='closed'?'selected':'' }}>Closed</option>
            </select>
            <select name="category" class="rounded-md text-black">
                <option value="">Category</option>
                <option value="hardware" {{ request('category')=='hardware'?'selected':'' }}>Hardware</option>
                <option value="software" {{ request('category')=='software'?'selected':'' }}>Software</option>
                <option value="network" {{ request('category')=='network'?'selected':'' }}>Network</option>
            </select>
            <select name="priority" class="rounded-md text-black">
                <option value="">Priority</option>
                <option value="low" {{ request('priority')=='low'?'selected':'' }}>Low</option>
                <option value="medium" {{ request('priority')=='medium'?'selected':'' }}>Medium</option>
                <option value="high" {{ request('priority')=='high'?'selected':'' }}>High</option>
            </select>
            <select name="month" class="rounded-md text-black">
                <option value="">Month</option>
                @for($m=1;$m<=12;$m++)
                    <option value="{{ $m }}" {{ request('month')==$m?'selected':'' }}>{{ DateTime::createFromFormat('!m',$m)->format('F') }}</option>
                @endfor
            </select>

            <div class="flex">
                <button class="px-3 py-1 bg-blue-600 text-white rounded">Filter</button>
            </div>
        </form>

        <div class="mb-4">
            <form method="GET" action="{{ route('admin.tickets.index') }}">
                <input type="hidden" name="month" value="{{ request('month', date('n')) }}" />
                <input type="hidden" name="year" value="{{ request('year', date('Y')) }}" />
                <button formaction="{{ route('admin.tickets.export') }}" class="px-3 py-1 bg-green-600 text-white rounded">Export Monthly CSV</button>
            </form>
        </div>

        <div class="space-y-3">
            @foreach($tickets as $ticket)
                <div class="p-4 rounded border bg-white dark:bg-gray-800">
                    <div class="flex justify-between items-start">
                        <div>
                            <a href="{{ route('admin.tickets.show', $ticket->id) }}" class="font-medium text-blue-600 dark:text-blue-400">#{{ $ticket->id }} — {{ $ticket->title }}</a>
                            <div class="text-sm text-gray-600">{{ ucfirst($ticket->category) }} • {{ ucfirst($ticket->priority) }}</div>
                        </div>
                        <div class="text-sm text-gray-600">{{ $ticket->status }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection