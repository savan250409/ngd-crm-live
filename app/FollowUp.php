<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FollowUp extends Model
{
    protected $fillable = [
        'lead_id', 'user_id', 'follow_up_date', 'reminder_date', 'notes', 'is_done',
    ];

    protected $casts = [
        'is_done' => 'boolean',
        'follow_up_date' => 'date',
        'reminder_date' => 'date',
    ];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
