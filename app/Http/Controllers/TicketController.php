<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketAttachment;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::where('user_id', auth()->id())->latest()->get();
        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('tickets.create');
    }

    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:191',
            'class_department' => 'required|string|max:191',
            'category' => 'required',
            'priority' => 'required',
            'title' => 'required|string',
            'description' => 'required|string',
            'attachments.*' => 'file|mimes:jpg,jpeg,png,gif,pdf,txt,log|max:5120',
        ]);

        $ticket = Ticket::create([
            'user_id' => auth()->id(),
            'name' => $request->get('name', auth()->user()?->name ?? 'Anonymous'),
            'class_department' => $request->get('class_department', ''),
            'category' => $request->category,
            'priority' => $request->priority,
            'title' => $request->title,
            'description' => $request->description,
        ]);

        // Handle attachments
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                if (! $file->isValid()) continue;

                $path = $file->store('tickets/' . $ticket->id, 'public');

                TicketAttachment::create([
                    'ticket_id' => $ticket->id,
                    'path' => $path,
                    'filename' => $file->getClientOriginalName(),
                    'mime' => $file->getClientMimeType(),
                    'size' => $file->getSize(),
                ]);
            }
        }

        return redirect()->route('tickets.index')->with('success', 'Ticket created!');

        return redirect()->route('tickets.index')->with('success', 'Ticket created!');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['attachments', 'comments.user']);
        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        $ticket->load('attachments');
        return view('tickets.edit', compact('ticket'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $ticket->update($request->all());
        return redirect()->route('tickets.index')->with('success', 'Updated!');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return redirect()->route('tickets.index')->with('success', 'Deleted!');
    }
}