<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;

class TicketAdminController extends Controller
{
    // 📋 View ALL tickets
    public function index()
    {
        $query = Ticket::query();

        if ($id = request('id')) {
            $query->where('id', $id);
        }

        if ($status = request('status')) {
            $query->where('status', $status);
        }

        if ($category = request('category')) {
            $query->where('category', $category);
        }

        if ($priority = request('priority')) {
            $query->where('priority', $priority);
        }

        $tickets = $query->latest()->get();
        return view('admin.tickets.index', compact('tickets'));
    }

    // 🔍 View single ticket
    public function show(Ticket $ticket)
    {
        $users = User::where('role', 'it_staff')->get();
        $ticket->load(['attachments', 'comments.user']);
        return view('admin.tickets.show', compact('ticket', 'users'));
    }

    public function export(Request $request)
    {
        $month = $request->get('month', date('n'));
        $year = $request->get('year', date('Y'));

        $tickets = Ticket::whereYear('created_at', $year)->whereMonth('created_at', $month)->get();

        $filename = "tickets_{$year}_{$month}.csv";

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($tickets) {
            $FH = fopen('php://output', 'w');
            fputcsv($FH, ['id','title','name','class_department','category','priority','status','created_at']);
            foreach ($tickets as $t) {
                fputcsv($FH, [$t->id, $t->title, $t->name, $t->class_department, $t->category, $t->priority, $t->status, $t->created_at->format('Y-m-d H:i:s')]);
            }
            fclose($FH);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ✏️ Update ticket (status, assign)
    public function update(Request $request, Ticket $ticket)
    {
        $request->validate([
            'status' => 'required',
        ]);

        $ticket->update([
            'status' => $request->status,
            'assigned_to' => $request->assigned_to,
        ]);

        return back()->with('success', 'Ticket updated!');
    }

    // 🗑 Delete (spam etc.)
    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return redirect()->route('admin.tickets.index')->with('success', 'Deleted!');
    }
}