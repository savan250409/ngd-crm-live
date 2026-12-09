<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LeadStatus extends Model
{
    protected $fillable = ['name', 'color', 'sort_order', 'is_active', 'is_terminal'];

    protected $casts = ['is_active' => 'boolean', 'is_terminal' => 'boolean'];

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
