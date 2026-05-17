<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'event_id',
    ];

    /**
     * The user who registered as participant.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The event this participant is registered to.
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
