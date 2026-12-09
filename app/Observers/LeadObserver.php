<?php

namespace App\Observers;

use App\Lead;
use App\FollowUp;
use App\LeadStatus;
use Illuminate\Support\Facades\DB;

class LeadObserver
{
    public function updated(Lead $lead)
    {
        if (!$lead->isDirty('lead_status_id')) {
            return;
        }

        $newStatus = LeadStatus::find($lead->lead_status_id);
        if (!$newStatus || !$newStatus->is_terminal) {
            return;
        }

        // Use raw query to avoid re-triggering this observer
        DB::table('leads')->where('id', $lead->id)->update([
            'follow_up_date' => null,
            'reminder_date'  => null,
        ]);

        // Mark all pending follow-ups for this lead as completed
        FollowUp::where('lead_id', $lead->id)
            ->where('is_done', false)
            ->update(['is_done' => true, 'updated_at' => now()]);
    }
}
