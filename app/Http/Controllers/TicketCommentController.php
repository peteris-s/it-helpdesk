<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketComment;
use Illuminate\Http\Request;

class TicketCommentController extends Controller
{
    protected function authorizeTicket(Ticket $ticket)
    {
        $user = auth()->user();

        if ($user->role !== 'it_staff' && $ticket->user_id !== $user->id) {
            abort(403);
        }
    }

    public function index(Ticket $ticket)
    {
        $this->authorizeTicket($ticket);

        $ticket->load(['comments' => function ($query) {
            $query->with('user')->orderBy('created_at');
        }]);

        $comments = $ticket->comments->map(function ($comment) {
            return [
                'id' => $comment->id,
                'user' => $comment->user?->name ?? 'Anonymous',
                'message' => $comment->message,
                'created_at' => $comment->created_at->diffForHumans(),
                'is_admin' => $comment->user?->role === 'it_staff',
            ];
        });

        return response()->json(['comments' => $comments]);
    }

    public function store(Request $request, Ticket $ticket)
    {
        $this->authorizeTicket($ticket);

        $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $comment = TicketComment::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'message' => $request->message,
        ]);

        $comment->load('user');

        if ($request->wantsJson()) {
            return response()->json([
                'id' => $comment->id,
                'user' => $comment->user?->name ?? 'Anonymous',
                'message' => $comment->message,
                'created_at' => $comment->created_at->diffForHumans(),
                'is_admin' => $comment->user?->role === 'it_staff',
            ], 201);
        }

        return back()->with('success', 'Message sent');
    }
}
