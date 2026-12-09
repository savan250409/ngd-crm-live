@extends('layouts.app')
@section('title', 'Monthly Report')
@section('page-title', 'Monthly Report')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h5 class="fw-bold mb-0"><i class="bi bi-calendar-month-fill me-2 text-success"></i>Monthly Report — {{ $month->format('F Y') }}</h5>
    <form method="GET" class="d-flex gap-2">
        <input type="month" name="month" class="form-control form-control-sm" value="{{ $month->format('Y-m') }}">
        <button type="submit" class="btn btn-sm btn-success"><i class="bi bi-search"></i></button>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card kpi-card border-primary text-center py-3"><div class="card-body">
            <div class="fs-2 fw-bold text-primary">{{ $leadsThisMonth }}</div>
            <div class="text-muted small">Leads This Month</div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card kpi-card border-success text-center py-3"><div class="card-body">
            <div class="fs-2 fw-bold text-success">{{ $ordersConfirmed }}</div>
            <div class="text-muted small">Orders Confirmed</div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card kpi-card border-warning text-center py-3"><div class="card-body">
            <div class="fs-2 fw-bold text-warning">{{ $conversionRate }}%</div>
            <div class="text-muted small">Conversion Rate</div>
        </div></div>
    </div>
</div>

<!-- 6-Month Trend -->
<div class="card mb-4">
    <div class="card-header"><i class="bi bi-graph-up me-2 text-primary"></i>6-Month Trend</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Month</th><th>Leads Created</th><th>Orders Confirmed</th><th>Conversion %</th></tr></thead>
            <tbody>
            @foreach($monthlyTrend as $t)
            <tr>
                <td class="fw-semibold small">{{ $t['month'] }}</td>
                <td><span class="badge bg-primary">{{ $t['leads'] }}</span></td>
                <td><span class="badge bg-success">{{ $t['orders'] }}</span></td>
                <td>{{ $t['leads'] > 0 ? round(($t['orders'] / $t['leads']) * 100, 1) : 0 }}%</td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- User Performance -->
@if($userPerformance->count())
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-person-badge me-2"></i>User Performance</span>
        <a href="{{ route('reports.export', 'user') }}" class="btn btn-sm btn-outline-success"><i class="bi bi-download me-1"></i>Export</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>User</th><th>Total Leads</th><th>This Month</th></tr></thead>
            <tbody>
            @foreach($userPerformance as $u)
            <tr>
                <td>{{ $u->name }}</td>
                <td><span class="badge bg-primary">{{ $u->leads_assigned }}</span></td>
                <td><span class="badge bg-success">{{ $u->month_leads }}</span></td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
