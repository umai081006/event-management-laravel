<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'start_time',
        'end_time',
        'location',
        'quota',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time'   => 'datetime',
    ];

    /**
     * The organizer (user) who created this event.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The category this event belongs to.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Participants registered to this event.
     */
    public function participants()
    {
        return $this->hasMany(Participant::class);
    }
}
