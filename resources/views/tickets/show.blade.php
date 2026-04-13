@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto py-10">
        <h2 class="text-2xl font-semibold mb-2">{{ $ticket->title }}</h2>
        <div class="text-sm text-gray-600 mb-4">{{ ucfirst($ticket->category) }} • {{ ucfirst($ticket->priority) }} • {{ $ticket->status }}</div>

        <div class="bg-white dark:bg-gray-800 p-4 rounded mb-4">
            <p>{!! nl2br(e($ticket->description)) !!}</p>
        </div>

        @if($ticket->attachments && $ticket->attachments->count())
            <div class="mb-4">
                <h4 class="font-semibold">Attachments</h4>
                <ul>
                    @foreach($ticket->attachments as $att)
                        <li><a href="{{ asset('storage/' . $att->path) }}" target="_blank">{{ $att->filename }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Comments / Chat -->
        <div class="mb-4">
            <h3 class="font-semibold mb-2">Messages</h3>
            <div id="ticket-comments" class="space-y-2 mb-3">
                @foreach($ticket->comments as $c)
                    <div class="p-3 rounded border bg-white dark:bg-gray-800">
                        <div class="text-sm text-gray-700 dark:text-gray-200 font-medium">{{ $c->user?->name ?? 'Anonymous' }} <span class="text-xs text-gray-500">• {{ $c->created_at->diffForHumans() }}</span></div>
                        <div class="text-sm {{ $c->user && $c->user->role === 'it_staff' ? 'text-black dark:text-white font-semibold' : 'text-gray-700 dark:text-gray-200' }}">{{ $c->message }}</div>
                    </div>
                @endforeach
            </div>

            <form id="ticket-comment-form" method="POST" action="{{ route('tickets.comments.store', $ticket->id) }}">
                @csrf
                <textarea name="message" rows="3" class="block w-full rounded-md mb-2 bg-white text-black border border-gray-300 placeholder:text-gray-500 dark:bg-gray-800 dark:text-white dark:border-gray-700" placeholder="Write a message..."></textarea>
                <div class="flex justify-end">
                    <button type="submit" class="px-3 py-1 bg-blue-600 text-white rounded">Send</button>
                </div>
            </form>
        </div>

        <script>
            (function() {
                const ticketId = '{{ $ticket->id }}';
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
                        const messageClass = comment.is_admin ? 'text-sm text-black dark:text-white font-semibold' : 'text-sm text-gray-700 dark:text-gray-200';
                        return `
                            <div class="${wrapperClass}">
                                <div class="text-sm text-gray-700 dark:text-gray-200 font-medium">${escapeHtml(comment.user)} <span class="text-xs text-gray-500">• ${escapeHtml(comment.created_at)}</span></div>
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

        <div class="flex space-x-2">
            <a href="{{ route('tickets.edit', $ticket->id) }}" class="px-3 py-1 border rounded">Edit</a>
            <form method="POST" action="{{ route('tickets.destroy', $ticket->id) }}" onsubmit="return confirm('Delete ticket?');">
                @csrf
                @method('DELETE')
                <button class="px-3 py-1 bg-red-600 text-white rounded">Delete</button>
            </form>
        </div>
    </div>
@endsection
