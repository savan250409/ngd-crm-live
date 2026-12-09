<?php

namespace App\Http\Controllers;

use App\Lead;
use App\FollowUp;
use App\User;
use App\LeadStatus;
use App\LeadSource;
use App\Country;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'active']);
    }

    public function index()
    {
        $user = Auth::user();
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        $leadsQuery = Lead::query();
        if (!$user->hasRole('Super Admin') && !$user->hasRole('Sales Manager')) {
            $leadsQuery->where('assigned_to', $user->id);
        }

        $totalLeads    = (clone $leadsQuery)->count();
        $newLeadsToday = (clone $leadsQuery)->whereDate('created_at', $today)->count();
        $leadsThisMonth = (clone $leadsQuery)->where('created_at', '>=', $thisMonth)->count();

        // Follow-up counts
        $todayFollowUpsCount = (clone $leadsQuery)
            ->whereNotNull('follow_up_date')
            ->whereDate('follow_up_date', $today)
            ->whereHas('leadStatus', function ($q) { $q->where('is_terminal', false); })
            ->count();

        $overdueFollowUpsCount = (clone $leadsQuery)
            ->whereNotNull('follow_up_date')
            ->whereDate('follow_up_date', '<', $today)
            ->whereHas('leadStatus', function ($q) { $q->where('is_terminal', false); })
            ->count();

        $totalPendingCount = $todayFollowUpsCount + $overdueFollowUpsCount;

        // Follow-up lists for dashboard panels (max 8 each)
        $todayFollowUpsList = (clone $leadsQuery)
            ->with(['country', 'leadStatus', 'assignedUser'])
            ->whereNotNull('follow_up_date')
            ->whereDate('follow_up_date', $today)
            ->whereHas('leadStatus', function ($q) { $q->where('is_terminal', false); })
            ->orderBy('follow_up_date')
            ->take(8)->get();

        $overdueFollowUpsList = (clone $leadsQuery)
            ->with(['country', 'leadStatus', 'assignedUser'])
            ->whereNotNull('follow_up_date')
            ->whereDate('follow_up_date', '<', $today)
            ->whereHas('leadStatus', function ($q) { $q->where('is_terminal', false); })
            ->orderBy('follow_up_date')
            ->take(8)->get();

        $userId = $user->id;
        $isLimitedUser = !$user->hasRole('Super Admin') && !$user->hasRole('Sales Manager');

        $statusWise = LeadStatus::withCount(['leads' => function ($q) use ($userId, $isLimitedUser) {
            if ($isLimitedUser) {
                $q->where('assigned_to', $userId);
            }
        }])->active()->get();

        $sourceWise = LeadSource::withCount(['leads' => function ($q) use ($userId, $isLimitedUser) {
            if ($isLimitedUser) {
                $q->where('assigned_to', $userId);
            }
        }])->active()->orderByDesc('leads_count')->take(8)->get();

        $recentLeads = (clone $leadsQuery)->with(['country', 'leadStatus', 'assignedUser'])
                        ->orderByDesc('created_at')->take(10)->get();

        $upcomingFollowUps = (clone $leadsQuery)->with(['country', 'leadStatus'])
                        ->whereDate('follow_up_date', '>=', $today)
                        ->orderBy('follow_up_date')
                        ->take(5)->get();

        // Personal daily target stats
        $myTarget      = (int) $user->daily_lead_target;
        $myTodayLeads  = (clone $leadsQuery)->whereDate('created_at', $today)->count();
        $myRemaining   = $myTarget > 0 ? max(0, $myTarget - $myTodayLeads) : 0;
        $myTargetPct   = $myTarget > 0 ? min(100, (int) round(($myTodayLeads / $myTarget) * 100)) : 0;

        // Personal monthly target stats
        $myMonthTarget    = (int) $user->monthly_lead_target;
        $myMonthLeads     = (clone $leadsQuery)->where('created_at', '>=', $thisMonth)->count();
        $myMonthRemaining = $myMonthTarget > 0 ? max(0, $myMonthTarget - $myMonthLeads) : 0;
        $myMonthPct       = $myMonthTarget > 0 ? min(100, (int) round(($myMonthLeads / $myMonthTarget) * 100)) : 0;

        // Team target performance (managers/admins)
        $teamTargets = [];
        $userPerformance = [];
        $inactiveLeadUsers = collect();
        if ($user->hasRole('Super Admin') || $user->hasRole('Sales Manager')) {
            $teamTargets = User::where('is_active', true)
                ->whereDoesntHave('roles', function ($q) { $q->where('name', 'Super Admin'); })
                ->withCount([
                    'leads as today_leads' => function ($q) use ($today) {
                        $q->whereDate('created_at', $today);
                    },
                    'leads as total_leads',
                    'leads as month_leads' => function ($q) use ($thisMonth) {
                        $q->where('created_at', '>=', $thisMonth);
                    },
                ])
                ->with('roles')
                ->orderBy('name')
                ->get();

            $userPerformance = $teamTargets;

            // Staff who haven't added a lead in 2+ days
            $inactiveLeadUsers = User::permission('add leads')
                ->where('is_active', true)
                ->whereDoesntHave('roles', function ($q) { $q->whereIn('name', ['Super Admin', 'Sales Manager']); })
                ->whereDoesntHave('createdLeads', function ($q) {
                    $q->where('created_at', '>=', now()->subDays(2));
                })
                ->with('roles')
                ->select('users.*')
                ->selectSub(
                    Lead::select('created_at')
                        ->whereColumn('created_by', 'users.id')
                        ->latest()
                        ->limit(1),
                    'last_lead_at'
                )
                ->orderBy('name')
                ->get();
        }

        return view('dashboard.index', compact(
            'totalLeads', 'newLeadsToday', 'leadsThisMonth',
            'todayFollowUpsCount', 'overdueFollowUpsCount', 'totalPendingCount',
            'todayFollowUpsList', 'overdueFollowUpsList',
            'statusWise', 'sourceWise',
            'recentLeads', 'upcomingFollowUps', 'userPerformance',
            'myTarget', 'myTodayLeads', 'myRemaining', 'myTargetPct',
            'myMonthTarget', 'myMonthLeads', 'myMonthRemaining', 'myMonthPct',
            'teamTargets', 'inactiveLeadUsers'
        ));
    }
}
