@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<!-- KPI Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl">
        <div class="card kpi-card border-primary h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="kpi-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-people-fill"></i></div>
                <div>
                    <div class="fs-3 fw-bold">{{ $totalLeads }}</div>
                    <div class="text-muted small">Total Leads</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <div class="card kpi-card border-success h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="kpi-icon bg-success bg-opacity-10 text-success"><i class="bi bi-person-plus-fill"></i></div>
                <div>
                    <div class="fs-3 fw-bold">{{ $newLeadsToday }}</div>
                    <div class="text-muted small">New Today</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <a href="{{ route('leads.index', ['follow_up_date' => now()->format('Y-m-d')]) }}" class="text-decoration-none">
        <div class="card kpi-card border-warning h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="kpi-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-calendar-check-fill"></i></div>
                <div>
                    <div class="fs-3 fw-bold text-dark">{{ $todayFollowUpsCount }}</div>
                    <div class="text-muted small">Today's Follow-Ups</div>
                </div>
            </div>
        </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <a href="{{ route('leads.index', ['overdue' => 1]) }}" class="text-decoration-none">
        <div class="card kpi-card border-danger h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="kpi-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-exclamation-triangle-fill"></i></div>
                <div>
                    <div class="fs-3 fw-bold text-dark">{{ $overdueFollowUpsCount }}</div>
                    <div class="text-muted small">Overdue</div>
                </div>
            </div>
        </div>
        </a>
    </div>
</div>

<!-- Inactive Staff Alert (Super Admin / Sales Manager only) -->
@if($inactiveLeadUsers->count() > 0)
<div class="alert alert-warning border-warning shadow-sm mb-4 p-0 overflow-hidden" role="alert">
    <div class="d-flex align-items-center px-3 py-3 border-bottom border-warning flex-wrap gap-2" style="background:rgba(255,193,7,.12)">
        <i class="bi bi-exclamation-triangle-fill text-warning fs-5"></i>
        <div class="fw-bold">Staff Not Adding Leads <span class="badge bg-warning text-dark ms-1">{{ $inactiveLeadUsers->count() }}</span></div>
        <span class="small text-muted">No lead added in last 2 days</span>
    </div>
    {{-- Mobile: card list --}}
    <div class="d-md-none p-2">
        @foreach($inactiveLeadUsers as $inactive)
        <div class="d-flex justify-content-between align-items-center py-2 px-1 border-bottom">
            <div>
                <div class="fw-semibold small">{{ $inactive->name }}</div>
                <span class="badge bg-secondary" style="font-size:.65rem">{{ $inactive->roles->pluck('name')->first() ?? '—' }}</span>
            </div>
            <div class="text-end">
                @if($inactive->last_lead_at)
                    <span class="badge bg-danger">{{ \Carbon\Carbon::parse($inactive->last_lead_at)->diffForHumans() }}</span>
                @else
                    <span class="badge bg-dark">No leads yet</span>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    {{-- Desktop: table --}}
    <div class="d-none d-md-block table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Staff Name</th>
                    <th>Role</th>
                    <th>Last Lead Added</th>
                    <th>Idle Since</th>
                </tr>
            </thead>
            <tbody>
            @foreach($inactiveLeadUsers as $inactive)
            <tr>
                <td class="ps-4 fw-semibold">{{ $inactive->name }}</td>
                <td><span class="badge bg-secondary">{{ $inactive->roles->pluck('name')->first() ?? '—' }}</span></td>
                <td>
                    @if($inactive->last_lead_at)
                        {{ \Carbon\Carbon::parse($inactive->last_lead_at)->format('d M Y, h:i A') }}
                    @else
                        <span class="text-danger">Never added a lead</span>
                    @endif
                </td>
                <td>
                    @if($inactive->last_lead_at)
                        <span class="badge bg-danger">{{ \Carbon\Carbon::parse($inactive->last_lead_at)->diffForHumans() }}</span>
                    @else
                        <span class="badge bg-dark">No leads yet</span>
                    @endif
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<!-- Target Section -->
@if($myTarget > 0 || $myMonthTarget > 0 || count($teamTargets) > 0)
<div class="row g-3 mb-4">
    {{-- Personal target cards --}}
    @if($myTarget > 0 || $myMonthTarget > 0)
    <div class="{{ count($teamTargets) > 0 ? 'col-md-4' : 'col-12' }}">
        <div class="row g-3 h-100">
            @if($myTarget > 0)
            <div class="{{ $myMonthTarget > 0 ? 'col-12' : 'col-12' }}">
            <div class="card h-100" style="border-top: 3px solid #0d6efd !important">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-bullseye me-2 text-primary"></i>My Daily Target</span>
                    <span class="badge bg-primary">{{ now()->format('d M') }}</span>
                </div>
                <div class="card-body">
                    <div class="row g-2 text-center mb-3">
                        <div class="col-4">
                            <div class="fs-2 fw-bold text-primary">{{ $myTodayLeads }}</div>
                            <div class="text-muted small">Today</div>
                        </div>
                        <div class="col-4">
                            <div class="fs-2 fw-bold text-secondary">{{ $myTarget }}</div>
                            <div class="text-muted small">Target</div>
                        </div>
                        <div class="col-4">
                            @if($myTodayLeads >= $myTarget)
                            <div class="fs-2 fw-bold text-success"><i class="bi bi-check-circle-fill"></i></div>
                            <div class="text-success small fw-semibold">Done!</div>
                            @else
                            <div class="fs-2 fw-bold text-danger">{{ $myRemaining }}</div>
                            <div class="text-muted small">Left</div>
                            @endif
                        </div>
                    </div>
                    <div class="mb-1 d-flex justify-content-between small">
                        <span class="text-muted">Progress</span>
                        <span class="fw-semibold {{ $myTargetPct >= 100 ? 'text-success' : ($myTargetPct >= 50 ? 'text-warning' : 'text-danger') }}">{{ $myTargetPct }}%</span>
                    </div>
                    <div class="progress" style="height:10px;border-radius:5px">
                        <div class="progress-bar {{ $myTargetPct >= 100 ? 'bg-success' : ($myTargetPct >= 50 ? 'bg-warning' : 'bg-danger') }}"
                            style="width:{{ $myTargetPct }}%;transition:width .6s ease"></div>
                    </div>
                    @if($myTodayLeads < $myTarget)
                    <div class="mt-3 text-center">
                        <a href="{{ route('leads.create') }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-plus-lg me-1"></i>Add Lead Now
                        </a>
                    </div>
                    @endif
                </div>
            </div>
            </div>
            @endif

            @if($myMonthTarget > 0)
            <div class="col-12">
            <div class="card h-100" style="border-top: 3px solid #198754 !important">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-calendar-check me-2 text-success"></i>My Monthly Target</span>
                    <span class="badge bg-success">{{ now()->format('M Y') }}</span>
                </div>
                <div class="card-body">
                    <div class="row g-2 text-center mb-3">
                        <div class="col-4">
                            <div class="fs-2 fw-bold text-success">{{ $myMonthLeads }}</div>
                            <div class="text-muted small">This Month</div>
                        </div>
                        <div class="col-4">
                            <div class="fs-2 fw-bold text-secondary">{{ $myMonthTarget }}</div>
                            <div class="text-muted small">Target</div>
                        </div>
                        <div class="col-4">
                            @if($myMonthLeads >= $myMonthTarget)
                            <div class="fs-2 fw-bold text-success"><i class="bi bi-check-circle-fill"></i></div>
                            <div class="text-success small fw-semibold">Done!</div>
                            @else
                            <div class="fs-2 fw-bold text-danger">{{ $myMonthRemaining }}</div>
                            <div class="text-muted small">Left</div>
                            @endif
                        </div>
                    </div>
                    <div class="mb-1 d-flex justify-content-between small">
                        <span class="text-muted">Progress</span>
                        <span class="fw-semibold {{ $myMonthPct >= 100 ? 'text-success' : ($myMonthPct >= 50 ? 'text-warning' : 'text-danger') }}">{{ $myMonthPct }}%</span>
                    </div>
                    <div class="progress" style="height:10px;border-radius:5px">
                        <div class="progress-bar {{ $myMonthPct >= 100 ? 'bg-success' : ($myMonthPct >= 50 ? 'bg-warning' : 'bg-danger') }}"
                            style="width:{{ $myMonthPct }}%;transition:width .6s ease"></div>
                    </div>
                </div>
            </div>
            </div>
            @endif
        </div>
    </div>
    @endif

    @if(count($teamTargets) > 0)
    <div class="{{ ($myTarget > 0 || $myMonthTarget > 0) ? 'col-md-8' : 'col-12' }}">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-people-fill me-2 text-success"></i>Team Target Performance — {{ now()->format('d M Y') }}</span>
                <span class="badge bg-secondary">{{ count($teamTargets) }} users</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 small">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th class="text-center">Daily<br><span class="fw-normal text-muted" style="font-size:.7rem">Target / Today</span></th>
                            <th style="min-width:90px">Daily %</th>
                            <th class="text-center">Monthly<br><span class="fw-normal text-muted" style="font-size:.7rem">Target / Month</span></th>
                            <th style="min-width:90px">Monthly %</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($teamTargets as $u)
                    @php
                        $uDTarget   = (int) $u->daily_lead_target;
                        $uToday     = (int) $u->today_leads;
                        $uDPct      = $uDTarget > 0 ? min(100, (int) round(($uToday / $uDTarget) * 100)) : 0;
                        $uDBar      = $uDPct >= 100 ? 'bg-success' : ($uDPct >= 50 ? 'bg-warning' : 'bg-danger');

                        $uMTarget   = (int) $u->monthly_lead_target;
                        $uMonth     = (int) $u->month_leads;
                        $uMPct      = $uMTarget > 0 ? min(100, (int) round(($uMonth / $uMTarget) * 100)) : 0;
                        $uMBar      = $uMPct >= 100 ? 'bg-success' : ($uMPct >= 50 ? 'bg-warning' : 'bg-danger');
                    @endphp
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $u->name }}</div>
                            <span class="badge bg-secondary" style="font-size:.65rem">{{ $u->roles->first()->name ?? '—' }}</span>
                        </td>
                        <td class="text-center">
                            @if($uDTarget > 0)
                            <span class="badge bg-primary">{{ $uDTarget }}</span> /
                            <span class="fw-bold {{ $uToday >= $uDTarget ? 'text-success' : '' }}">{{ $uToday }}</span>
                            @else
                            <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            @if($uDTarget > 0)
                            <div class="progress" style="height:6px;border-radius:4px">
                                <div class="progress-bar {{ $uDBar }}" style="width:{{ $uDPct }}%"></div>
                            </div>
                            <div class="text-muted" style="font-size:.68rem">{{ $uDPct }}%</div>
                            @else
                            <span class="text-muted" style="font-size:.75rem">No target</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($uMTarget > 0)
                            <span class="badge bg-success">{{ $uMTarget }}</span> /
                            <span class="fw-bold {{ $uMonth >= $uMTarget ? 'text-success' : '' }}">{{ $uMonth }}</span>
                            @else
                            <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            @if($uMTarget > 0)
                            <div class="progress" style="height:6px;border-radius:4px">
                                <div class="progress-bar {{ $uMBar }}" style="width:{{ $uMPct }}%"></div>
                            </div>
                            <div class="text-muted" style="font-size:.68rem">{{ $uMPct }}%</div>
                            @else
                            <span class="text-muted" style="font-size:.75rem">No target</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>
@endif

<!-- Follow-Up Panels -->
<div class="row g-3 mb-4">
    <!-- Today's Follow-Ups -->
    <div class="col-md-6">
        <div class="card h-100 border-warning" style="border-top: 3px solid #ffc107 !important">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar-check-fill me-2 text-warning"></i>Today's Follow-Ups</span>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-warning text-dark">{{ $todayFollowUpsCount }}</span>
                    <a href="{{ route('leads.index', ['follow_up_date' => now()->format('Y-m-d')]) }}" class="btn btn-xs btn-outline-warning" style="font-size:.75rem;padding:.2rem .6rem">View All</a>
                </div>
            </div>
            @if($todayFollowUpsList->isEmpty())
            <div class="card-body text-center text-muted py-4">
                <i class="bi bi-check-circle fs-3 text-success d-block mb-2"></i>
                <div class="small">No follow-ups scheduled for today</div>
            </div>
            @else
            <div class="list-group list-group-flush">
                @foreach($todayFollowUpsList as $lead)
                <a href="{{ route('leads.show', $lead) }}" class="list-group-item list-group-item-action border-0 py-2 px-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1 me-2">
                            <div class="fw-semibold small">{{ $lead->company_name }}</div>
                            <div class="text-muted" style="font-size:.75rem">{{ $lead->contact_person }}</div>
                        </div>
                        <div class="text-end flex-shrink-0">
                            @if($lead->leadStatus)
                            <span class="badge" style="background:{{ $lead->leadStatus->color }};font-size:.65rem">{{ $lead->leadStatus->name }}</span>
                            @endif
                            <div class="text-muted mt-1" style="font-size:.7rem">{{ optional($lead->assignedUser)->name }}</div>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
            @if($todayFollowUpsCount > 8)
            <div class="card-footer text-center py-2">
                <a href="{{ route('leads.index', ['follow_up_date' => now()->format('Y-m-d')]) }}" class="small text-warning">+{{ $todayFollowUpsCount - 8 }} more &rarr;</a>
            </div>
            @endif
            @endif
        </div>
    </div>

    <!-- Overdue Follow-Ups -->
    <div class="col-md-6">
        <div class="card h-100 border-danger" style="border-top: 3px solid #dc3545 !important">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-exclamation-triangle-fill me-2 text-danger"></i>Overdue Follow-Ups</span>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-danger">{{ $overdueFollowUpsCount }}</span>
                    <a href="{{ route('leads.index', ['overdue' => 1]) }}" class="btn btn-xs btn-outline-danger" style="font-size:.75rem;padding:.2rem .6rem">View All</a>
                </div>
            </div>
            @if($overdueFollowUpsList->isEmpty())
            <div class="card-body text-center text-muted py-4">
                <i class="bi bi-check-circle fs-3 text-success d-block mb-2"></i>
                <div class="small">No overdue follow-ups — great work!</div>
            </div>
            @else
            <div class="list-group list-group-flush">
                @foreach($overdueFollowUpsList as $lead)
                <a href="{{ route('leads.show', $lead) }}" class="list-group-item list-group-item-action border-0 py-2 px-3 list-group-item-danger">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1 me-2">
                            <div class="fw-semibold small">{{ $lead->company_name }}</div>
                            <div class="text-muted" style="font-size:.75rem">{{ $lead->contact_person }}</div>
                        </div>
                        <div class="text-end flex-shrink-0">
                            <div class="text-danger fw-semibold" style="font-size:.72rem">
                                <i class="bi bi-calendar-x me-1"></i>{{ $lead->follow_up_date->format('d M Y') }}
                            </div>
                            @if($lead->leadStatus)
                            <span class="badge mt-1" style="background:{{ $lead->leadStatus->color }};font-size:.65rem">{{ $lead->leadStatus->name }}</span>
                            @endif
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
            @if($overdueFollowUpsCount > 8)
            <div class="card-footer text-center py-2">
                <a href="{{ route('leads.index', ['overdue' => 1]) }}" class="small text-danger">+{{ $overdueFollowUpsCount - 8 }} more &rarr;</a>
            </div>
            @endif
            @endif
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-pie-chart-fill me-2 text-primary"></i>Leads by Status</span>
            </div>
            <div class="card-body">
                @foreach($statusWise as $status)
                @if($status->leads_count > 0)
                <div class="mb-2">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>
                            <span class="badge me-1" style="background:{{ $status->color }}">{{ $status->leads_count }}</span>
                            {{ $status->name }}
                        </span>
                        <span class="text-muted">{{ $totalLeads > 0 ? round(($status->leads_count / $totalLeads) * 100, 1) : 0 }}%</span>
                    </div>
                    <div class="progress" style="height:6px">
                        <div class="progress-bar" style="width:{{ $totalLeads > 0 ? ($status->leads_count / $totalLeads) * 100 : 0 }}%;background:{{ $status->color }}"></div>
                    </div>
                </div>
                @endif
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-bar-chart-fill me-2 text-success"></i>Top Lead Sources
            </div>
            <div class="card-body">
                @foreach($sourceWise as $source)
                @if($source->leads_count > 0)
                <div class="mb-2">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>{{ $source->name }}</span>
                        <span class="badge bg-success">{{ $source->leads_count }}</span>
                    </div>
                    <div class="progress" style="height:6px">
                        <div class="progress-bar bg-success" style="width:{{ $sourceWise->max('leads_count') > 0 ? ($source->leads_count / $sourceWise->max('leads_count')) * 100 : 0 }}%"></div>
                    </div>
                </div>
                @endif
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Recent Leads + Team Performance -->
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-2 text-primary"></i>Recent Leads</span>
                <a href="{{ route('leads.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr>
                        <th>Company</th><th>Country</th><th>Status</th><th>Assigned</th><th>Date</th>
                    </tr></thead>
                    <tbody>
                    @forelse($recentLeads as $lead)
                    <tr>
                        <td>
                            <a href="{{ route('leads.show', $lead) }}" class="fw-semibold text-decoration-none">{{ $lead->company_name }}</a>
                            <div class="text-muted small">{{ $lead->contact_person }}</div>
                        </td>
                        <td><span class="small">{{ optional($lead->country)->name ?? '—' }}</span></td>
                        <td>
                            @if($lead->leadStatus)
                                <span class="badge" style="background:{{ $lead->leadStatus->color }}">{{ $lead->leadStatus->name }}</span>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td><span class="small">{{ optional($lead->assignedUser)->name ?? '—' }}</span></td>
                        <td><span class="small text-muted">{{ $lead->created_at->format('d M Y') }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No leads yet</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <!-- Upcoming (future) follow-ups -->
        <div class="card mb-3">
            <div class="card-header">
                <i class="bi bi-calendar2-check me-2 text-info"></i>Scheduled Follow-Ups
                <span class="text-muted small ms-1">(future)</span>
            </div>
            <div class="list-group list-group-flush">
                @forelse($upcomingFollowUps as $lead)
                <a href="{{ route('leads.show', $lead) }}" class="list-group-item list-group-item-action border-0 py-3">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="fw-semibold small">{{ $lead->company_name }}</div>
                            <div class="text-muted" style="font-size:.75rem">{{ $lead->contact_person }}</div>
                        </div>
                        <div class="text-end">
                            <div class="badge bg-info text-dark small">{{ $lead->follow_up_date ? $lead->follow_up_date->format('d M') : '' }}</div>
                            @if($lead->leadStatus)
                            <div class="mt-1"><span class="badge" style="background:{{ $lead->leadStatus->color }};font-size:.65rem">{{ $lead->leadStatus->name }}</span></div>
                            @endif
                        </div>
                    </div>
                </a>
                @empty
                <div class="p-4 text-center text-muted small">No upcoming follow-ups scheduled</div>
                @endforelse
            </div>
        </div>

        @if(count($userPerformance) > 0)
        <div class="card">
            <div class="card-header"><i class="bi bi-trophy-fill me-2 text-warning"></i>Team Performance</div>
            <div class="list-group list-group-flush">
                @foreach($userPerformance->take(5) as $u)
                <div class="list-group-item border-0 d-flex justify-content-between align-items-center py-2">
                    <div>
                        <div class="fw-semibold small">{{ $u->name }}</div>
                        <div class="text-muted" style="font-size:.72rem">{{ $u->roles->pluck('name')->first() }}</div>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-primary">{{ $u->total_leads }} total</span>
                        <span class="badge bg-success ms-1">{{ $u->month_leads }} this month</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
