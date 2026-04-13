@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto py-10">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold">{{ $ticket->title }}</h1>
                <div class="text-sm text-gray-600">Submitted by {{ $ticket->name }} • {{ $ticket->created_at->diffForHumans() }}</div>
            </div>

            <div class="flex items-center space-x-2">
                <a href="{{ route('admin.tickets.index') }}" class="px-3 py-2 bg-gray-200 dark:bg-gray-700 rounded">Back to Tickets</a>
                <a href="{{ route('tickets.show', $ticket->id) }}" class="px-3 py-2 border rounded">View as User</a>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <div class="md:col-span-2 bg-white dark:bg-gray-800 p-6 rounded shadow">
                <h2 class="font-semibold mb-2">Description</h2>
                <p class="text-gray-800 dark:text-gray-200">{!! nl2br(e($ticket->description)) !!}</p>

                @if($ticket->attachments && $ticket->attachments->count())
                    <div class="mt-4">
                        <h3 class="font-semibold mb-2">Attachments</h3>
                        <ul class="space-y-2">
                            @foreach($ticket->attachments as $att)
                                <li>
                                    <a href="{{ asset('storage/' . $att->path) }}" target="_blank" class="text-blue-600 dark:text-blue-400">{{ $att->filename }}</a>
                                    <span class="text-sm text-gray-500"> — {{ number_format($att->size / 1024, 1) }} KB</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <aside class="bg-white dark:bg-gray-800 p-6 rounded shadow">
                <div class="mb-4">
                    <div class="text-sm text-gray-500">Status</div>
                    <div class="font-medium text-lg">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</div>
                </div>

                <form method="POST" action="{{ route('admin.tickets.update', $ticket->id) }}">
                    @csrf
                    @method('PUT')

                    <label class="block text-sm font-medium mb-1">Change Status</label>
                    <select name="status" class="w-full mb-3 rounded border-gray-300 text-black">
                        <option value="open" {{ $ticket->status === 'open' ? 'selected' : '' }}>Open</option>
                        <option value="in_progress" {{ $ticket->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="closed" {{ $ticket->status === 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>

                    <label class="block text-sm font-medium mb-1">Assign IT Staff</label>
                    <select name="assigned_to" class="w-full mb-4 rounded border-gray-300 text-black">
                        <option value="">-- None --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ ($ticket->assigned_to && $ticket->assigned_to == $user->id) ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>

                    <div class="flex space-x-2">
                        <button type="submit" class="px-3 py-2 bg-blue-600 text-white rounded">Update</button>
                    </div>
                </form>

                <form method="POST" action="{{ route('admin.tickets.destroy', $ticket->id) }}" class="mt-4" onsubmit="return confirm('Delete ticket?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-3 py-2 bg-red-600 text-white rounded">Delete Ticket</button>
                </form>
            </aside>
        </div>
    </div>
    <div class="max-w-4xl mx-auto mt-6">
        <div class="bg-white dark:bg-gray-800 p-6 rounded shadow">
            <h3 class="font-semibold mb-3">Messages</h3>

            <div id="ticket-comments" class="space-y-3 mb-4">
                @foreach($ticket->comments as $c)
                    <div class="p-3 rounded border bg-white dark:bg-gray-900">
                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $c->user?->name ?? 'Anonymous' }} <span class="text-xs text-gray-500">• {{ $c->created_at->diffForHumans() }}</span></div>
                        <div class="text-sm {{ $c->user && $c->user->role === 'it_staff' ? 'text-black dark:text-white font-semibold' : 'text-gray-900 dark:text-gray-100' }}">{{ $c->message }}</div>
                    </div>
                @endforeach
            </div>

            <form id="ticket-comment-form" method="POST" action="{{ route('tickets.comments.store', $ticket->id) }}">
                @csrf
                <textarea name="message" rows="3" class="block w-full rounded-md mb-2 bg-white text-black border border-gray-300 placeholder:text-gray-500 dark:bg-gray-800 dark:text-white dark:border-gray-700" placeholder="Write a message as admin..."></textarea>
                <div class="flex justify-end">
                    <button type="submit" class="px-3 py-1 bg-blue-600 text-white rounded">Send</button>
                </div>
            </form>

            <script>
                (function() {
                    const commentsContainer = document.getElementById('ticket-comments');
                    const form = document.getElementById('ticket-comment-form');
                    const textarea = form.querySelector('[name="message"]');
                    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
                    const listUrl = '{{ route('tickets.comments.index', $ticket->id) }}';
                    const postUrl = form.action;

                    function escapeHtml(value) {
                        return value
                            .replace(/&/g, '&amp;')
                            .replace(/</g, '&lt;')
                            .replace(/>/g, '&gt;')
                            .replace(/"/g, '&quot;')
                            .replace(/'/g, '&#039;');
                    }

                    function renderComments(comments) {
                        commentsContainer.innerHTML = comments.map(comment => {
                            const wrapperClass = 'p-3 rounded border ' + (comment.is_admin ? 'bg-white dark:bg-gray-900' : 'bg-white dark:bg-gray-800');
                            const messageClass = comment.is_admin ? 'text-sm text-black dark:text-white font-semibold' : 'text-sm text-gray-900 dark:text-gray-100';
                            return `
                                <div class="${wrapperClass}">
                                    <div class="text-sm text-gray-900 dark:text-gray-100 font-medium">${escapeHtml(comment.user)} <span class="text-xs text-gray-500">• ${escapeHtml(comment.created_at)}</span></div>
                                    <div class="${messageClass}">${escapeHtml(comment.message)}</div>
                                </div>
                            `;
                        }).join('');
                    }

                    async function fetchComments() {
                        try {
                            const response = await fetch(listUrl, { headers: { 'Accept': 'application/json' } });
                            if (!response.ok) return;
                            const data = await response.json();
                            renderComments(data.comments);
                        } catch (error) {
                            console.error('Failed to refresh comments', error);
                        }
                    }

                    form.addEventListener('submit', async function(event) {
                        event.preventDefault();
                        const message = textarea.value.trim();
                        if (!message) {
                            return;
                        }

                        try {
                            const response = await fetch(postUrl, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken,
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({ message })
                            });

                            if (response.ok) {
                                textarea.value = '';
                                await fetchComments();
                            }
                        } catch (error) {
                            console.error('Failed to send message', error);
                        }
                    });

                    fetchComments();
                    setInterval(fetchComments, 10000);
                })();
            </script>
        </div>
    </div>

@endsection