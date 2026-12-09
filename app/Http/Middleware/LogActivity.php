<?php

namespace App\Http\Middleware;

use Closure;
use App\ActivityLog;
use Illuminate\Support\Facades\Auth;

class LogActivity
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        if (Auth::check() && $request->isMethod('post') || $request->isMethod('put') || $request->isMethod('delete')) {
            ActivityLog::create([
                'user_id'     => Auth::id(),
                'action'      => $request->method(),
                'subject_type' => null,
                'subject_id'  => null,
                'description' => $request->method() . ' ' . $request->path(),
                'ip_address'  => $request->ip(),
            ]);
        }

        return $response;
    }
}
