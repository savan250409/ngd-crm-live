<?php

namespace App\Http\Controllers;

use App\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait ActivityLogger
{
    protected function logActivity($action, $subjectType = null, $subjectId = null, $description = null, $properties = null)
    {
        ActivityLog::create([
            'user_id'      => Auth::id(),
            'action'       => $action,
            'subject_type' => $subjectType,
            'subject_id'   => $subjectId,
            'description'  => $description,
            'properties'   => $properties,
            'ip_address'   => Request::ip(),
        ]);
    }
}
