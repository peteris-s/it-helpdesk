<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'class_department',
        'category',
        'priority',
        'title',
        'description',
        'status',
        'assigned_to',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function attachments()
    {
        return $this->hasMany(TicketAttachment::class);
    }

    public function comments()
    {
        return $this->hasMany(TicketComment::class);
    }

    protected static function booted()
    {
        static::deleting(function ($ticket) {
            // delete attachments files and records
            foreach ($ticket->attachments as $att) {
                try {
                    \Storage::disk('public')->delete($att->path);
                } catch (\Throwable $e) {
                    // ignore
                }
                $att->delete();
            }
            // delete comments
            $ticket->comments()->delete();
        });
    }
}