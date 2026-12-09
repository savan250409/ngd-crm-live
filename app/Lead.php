<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lead extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_name', 'country_id', 'contact_person', 'whatsapp', 'whatsapp_extra', 'email', 'email_extra',
        'is_verified_importer', 'lead_source_id', 'lead_status_id',
        'order_status_id', 'follow_up_date',
        'notes', 'attachment', 'assigned_to', 'created_by',
    ];

    protected $casts = [
        'is_verified_importer' => 'boolean',
        'follow_up_date'       => 'date',
        'whatsapp_extra'       => 'array',
        'email_extra'          => 'array',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function leadSource()
    {
        return $this->belongsTo(LeadSource::class);
    }

    public function leadStatus()
    {
        return $this->belongsTo(LeadStatus::class);
    }

    public function productCategories()
    {
        return $this->belongsToMany(ProductCategory::class, 'lead_product_category');
    }

    public function orderStatus()
    {
        return $this->belongsTo(OrderStatus::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function histories()
    {
        return $this->hasMany(LeadHistory::class)->orderByDesc('created_at');
    }

    public function followUps()
    {
        return $this->hasMany(FollowUp::class)->orderByDesc('follow_up_date');
    }
}
