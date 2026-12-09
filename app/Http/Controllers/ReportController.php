<?php

namespace App\Http\Controllers;

use App\Lead;
use App\User;
use App\LeadStatus;
use App\LeadSource;
use App\Country;
use App\FollowUp;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'active', 'permission:view reports']);
    }

    public function index()
    {
        return view('reports.index');
    }

    public function daily(Request $request)
    {
        $date = $request->filled('date') ? Carbon::parse($request->date) : Carbon::today();

        $leadsCreated  = Lead::whereDate('created_at', $date)->count();
        $followUpsDone = FollowUp::where('is_done', true)->whereDate('updated_at', $date)->count();
        $ordersConfirmed = Lead::whereHas('leadStatus', function ($q) {
            $q->where('name', 'Order Confirmed');
        })->whereDate('updated_at', $date)->count();

        $userPerformance = User::where('is_active', true)
            ->whereDoesntHave('roles', function ($q) { $q->where('name', 'Super Admin'); })
            ->withCount([
                'leads as leads_created' => function ($q) use ($date) { $q->whereDate('created_at', $date); },
                'leads as leads_updated' => function ($q) use ($date) { $q->whereDate('updated_at', $date); },
            ])
            ->having('leads_created', '>', 0)
            ->orderByDesc('leads_created')
            ->get();

        return view('reports.daily', compact('date', 'leadsCreated', 'followUpsDone', 'ordersConfirmed', 'userPerformance'));
    }

    public function monthly(Request $request)
    {
        $month = $request->filled('month') ? Carbon::parse($request->month . '-01') : Carbon::now()->startOfMonth();

        $start = $month->copy()->startOfMonth();
        $end   = $month->copy()->endOfMonth();

        $leadsThisMonth = Lead::whereBetween('created_at', [$start, $end])->count();
        $ordersConfirmed = Lead::whereHas('leadStatus', function ($q) {
            $q->where('name', 'Order Confirmed');
        })->whereBetween('updated_at', [$start, $end])->count();

        $conversionRate = $leadsThisMonth > 0 ? round(($ordersConfirmed / $leadsThisMonth) * 100, 1) : 0;

        $monthlyTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $m    = Carbon::now()->subMonths($i);
            $mStart = $m->copy()->startOfMonth();
            $mEnd   = $m->copy()->endOfMonth();
            $mLeads  = Lead::whereBetween('created_at', [$mStart, $mEnd])->count();
            $mOrders = Lead::whereHas('leadStatus', function ($q) {
                $q->where('name', 'Order Confirmed');
            })->whereBetween('updated_at', [$mStart, $mEnd])->count();
            $monthlyTrend[] = [
                'month'  => $m->format('M Y'),
                'leads'  => $mLeads,
                'orders' => $mOrders,
            ];
        }

        $userPerformance = User::where('is_active', true)
            ->whereDoesntHave('roles', function ($q) { $q->where('name', 'Super Admin'); })
            ->withCount([
                'leads as leads_assigned',
                'leads as month_leads' => function ($q) use ($start, $end) {
                    $q->whereBetween('created_at', [$start, $end]);
                },
            ])
            ->orderByDesc('leads_assigned')->get();

        return view('reports.monthly', compact('month', 'leadsThisMonth', 'ordersConfirmed', 'conversionRate', 'monthlyTrend', 'userPerformance'));
    }

    public function countryWise(Request $request)
    {
        $countryStats = Country::withCount([
            'leads',
            'leads as confirmed_leads' => function ($q) {
                $q->whereHas('leadStatus', function ($q2) { $q2->where('name', 'Order Confirmed'); });
            }
        ])->having('leads_count', '>', 0)->orderByDesc('leads_count')->paginate(20);

        return view('reports.country_wise', compact('countryStats'));
    }

    public function sourceWise(Request $request)
    {
        $sourceStats = LeadSource::withCount([
            'leads',
            'leads as confirmed_leads' => function ($q) {
                $q->whereHas('leadStatus', function ($q2) { $q2->where('name', 'Order Confirmed'); });
            }
        ])->orderByDesc('leads_count')->get();

        return view('reports.source_wise', compact('sourceStats'));
    }

    public function statusWise(Request $request)
    {
        $statusStats = LeadStatus::withCount('leads')->orderBy('sort_order')->get();
        return view('reports.status_wise', compact('statusStats'));
    }

    public function userWise(Request $request)
    {
        $users = User::where('is_active', true)
            ->whereDoesntHave('roles', function ($q) { $q->where('name', 'Super Admin'); })
            ->withCount([
                'leads as total_assigned',
                'leads as confirmed' => function ($q) {
                    $q->whereHas('leadStatus', function ($q2) { $q2->where('name', 'Order Confirmed'); });
                },
                'leads as lost' => function ($q) {
                    $q->whereHas('leadStatus', function ($q2) { $q2->where('name', 'Lost'); });
                },
                'followUps as total_followups',
                'followUps as done_followups' => function ($q) { $q->where('is_done', true); },
            ])
            ->with('roles')
            ->orderByDesc('total_assigned')->paginate(20);

        return view('reports.user_wise', compact('users'));
    }

    public function exportReport(Request $request, $type)
    {
        $data = [];
        $headers_row = [];
        $filename = 'report_' . $type . '_' . date('Ymd_His') . '.csv';

        if ($type === 'source') {
            $headers_row = ['Source', 'Total Leads', 'Confirmed Orders', 'Conversion %'];
            $rows = LeadSource::withCount([
                'leads',
                'leads as confirmed_leads' => function ($q) {
                    $q->whereHas('leadStatus', function ($q2) { $q2->where('name', 'Order Confirmed'); });
                }
            ])->orderByDesc('leads_count')->get();
            foreach ($rows as $r) {
                $conversion = $r->leads_count > 0 ? round(($r->confirmed_leads / $r->leads_count) * 100, 1) : 0;
                $data[] = [$r->name, $r->leads_count, $r->confirmed_leads, $conversion . '%'];
            }
        } elseif ($type === 'country') {
            $headers_row = ['Country', 'Total Leads', 'Confirmed Orders', 'Conversion %'];
            $rows = Country::withCount([
                'leads',
                'leads as confirmed_leads' => function ($q) {
                    $q->whereHas('leadStatus', function ($q2) { $q2->where('name', 'Order Confirmed'); });
                }
            ])->having('leads_count', '>', 0)->orderByDesc('leads_count')->get();
            foreach ($rows as $r) {
                $conversion = $r->leads_count > 0 ? round(($r->confirmed_leads / $r->leads_count) * 100, 1) : 0;
                $data[] = [$r->name, $r->leads_count, $r->confirmed_leads, $conversion . '%'];
            }
        } elseif ($type === 'status') {
            $headers_row = ['Status', 'Total Leads'];
            $rows = LeadStatus::withCount('leads')->orderBy('sort_order')->get();
            foreach ($rows as $r) {
                $data[] = [$r->name, $r->leads_count];
            }
        } elseif ($type === 'user') {
            $headers_row = ['User', 'Role', 'Total Leads', 'Confirmed', 'Lost', 'Follow-Ups Done'];
            $rows = User::where('is_active', true)
                ->withCount([
                    'leads as total_assigned',
                    'leads as confirmed' => function ($q) {
                        $q->whereHas('leadStatus', function ($q2) { $q2->where('name', 'Order Confirmed'); });
                    },
                    'leads as lost' => function ($q) {
                        $q->whereHas('leadStatus', function ($q2) { $q2->where('name', 'Lost'); });
                    },
                    'followUps as done_followups' => function ($q) { $q->where('is_done', true); },
                ])->with('roles')->orderByDesc('total_assigned')->get();
            foreach ($rows as $r) {
                $data[] = [$r->name, $r->roles->pluck('name')->implode(', '), $r->total_assigned, $r->confirmed, $r->lost, $r->done_followups];
            }
        }

        $callback = function () use ($headers_row, $data) {
            $f = fopen('php://output', 'w');
            fputcsv($f, $headers_row);
            foreach ($data as $row) fputcsv($f, $row);
            fclose($f);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}
