@extends('layouts.app')
@section('title', 'Daily Report')
@section('page-title', 'Daily Report')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h5 class="fw-bold mb-0"><i class="bi bi-calendar-day-fill me-2 text-primary"></i>Daily Report — {{ $date->format('d M Y') }}</h5>
    <div class="d-flex gap-2 flex-wrap align-items-center">
        <form method="GET" class="d-flex gap-2">
            <input type="date" name="date" class="form-control form-control-sm" value="{{ $date->format('Y-m-d') }}">
            <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card kpi-card border-primary text-center py-3">
            <div class="card-body">
                <div class="fs-2 fw-bold text-primary">{{ $leadsCreated }}</div>
                <div class="text-muted small">Leads Created</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card kpi-card border-success text-center py-3">
            <div class="card-body">
                <div class="fs-2 fw-bold text-success">{{ $followUpsDone }}</div>
                <div class="text-muted small">Follow-Ups Done</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card kpi-card border-warning text-center py-3">
            <div class="card-body">
                <div class="fs-2 fw-bold text-warning">{{ $ordersConfirmed }}</div>
                <div class="text-muted small">Orders Confirmed</div>
            </div>
        </div>
    </div>
</div>

@if($userPerformance->count())
<div class="card">
    <div class="card-header"><i class="bi bi-person-badge me-2"></i>User Performance — {{ $date->format('d M Y') }}</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>User</th><th>Leads Created</th><th>Leads Updated</th></tr></thead>
            <tbody>
            @foreach($userPerformance as $u)
            <tr>
                <td>{{ $u->name }}</td>
                <td><span class="badge bg-primary">{{ $u->leads_created }}</span></td>
                <td><span class="badge bg-info text-dark">{{ $u->leads_updated }}</span></td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
