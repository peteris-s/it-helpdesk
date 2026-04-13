<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\Admin\TicketAdminController;
use App\Http\Controllers\TicketCommentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
});

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    $recentTickets = collect();
    if (auth()->check()) {
        $recentTickets = \App\Models\Ticket::where('user_id', auth()->id())->latest()->take(5)->get();
    }

    return view('dashboard', compact('recentTickets'));
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 🎫 USER TICKETS (CRUD)
    Route::resource('tickets', TicketController::class);

    // Ticket comments (chat-like)
    Route::get('tickets/{ticket}/comments', [TicketCommentController::class, 'index'])->name('tickets.comments.index');
    Route::post('tickets/{ticket}/comments', [TicketCommentController::class, 'store'])->name('tickets.comments.store');
});

/*
|--------------------------------------------------------------------------
| IT STAFF (ADMIN) ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', \App\Http\Middleware\IsAdmin::class])->prefix('admin')->group(function () {

    // View all tickets
    Route::get('/tickets', [TicketAdminController::class, 'index'])->name('admin.tickets.index');

    // Export monthly CSV
    Route::get('/tickets/export', [TicketAdminController::class, 'export'])->name('admin.tickets.export');

    // View single ticket
    Route::get('/tickets/{ticket}', [TicketAdminController::class, 'show'])->name('admin.tickets.show');

    // Update ticket (status, assign, etc.)
    Route::put('/tickets/{ticket}', [TicketAdminController::class, 'update'])->name('admin.tickets.update');

    // Delete ticket
    Route::delete('/tickets/{ticket}', [TicketAdminController::class, 'destroy'])->name('admin.tickets.destroy');
});

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';