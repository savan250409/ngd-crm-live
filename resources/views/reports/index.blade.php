@extends('layouts.app')
@section('title', 'Reports')
@section('page-title', 'Reports Overview')

@section('content')
<h5 class="fw-bold mb-4"><i class="bi bi-bar-chart-fill me-2 text-primary"></i>Reports</h5>
<div class="row g-3">
    <div class="col-md-4">
        <a href="{{ route('reports.daily') }}" class="text-decoration-none">
            <div class="card card-hover text-center py-4 h-100">
                <div class="card-body">
                    <div class="fs-1 text-primary mb-2"><i class="bi bi-calendar-day-fill"></i></div>
                    <h6 class="fw-bold">Daily Report</h6>
                    <p class="text-muted small mb-0">Leads created, follow-ups done, orders closed today</p>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('reports.monthly') }}" class="text-decoration-none">
            <div class="card text-center py-4 h-100">
                <div class="card-body">
                    <div class="fs-1 text-success mb-2"><i class="bi bi-calendar-month-fill"></i></div>
                    <h6 class="fw-bold">Monthly Report</h6>
                    <p class="text-muted small mb-0">Monthly summary, conversion ratio, trend analysis</p>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('reports.country-wise') }}" class="text-decoration-none">
            <div class="card text-center py-4 h-100">
                <div class="card-body">
                    <div class="fs-1 text-info mb-2"><i class="bi bi-globe2"></i></div>
                    <h6 class="fw-bold">Country Wise</h6>
                    <p class="text-muted small mb-0">Leads and conversions by country</p>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('reports.source-wise') }}" class="text-decoration-none">
            <div class="card text-center py-4 h-100">
                <div class="card-body">
                    <div class="fs-1 text-warning mb-2"><i class="bi bi-funnel-fill"></i></div>
                    <h6 class="fw-bold">Source Wise</h6>
                    <p class="text-muted small mb-0">TradeIndia, IndiaMART, Facebook, Google Ads...</p>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('reports.status-wise') }}" class="text-decoration-none">
            <div class="card text-center py-4 h-100">
                <div class="card-body">
                    <div class="fs-1 text-danger mb-2"><i class="bi bi-tags-fill"></i></div>
                    <h6 class="fw-bold">Status Wise</h6>
                    <p class="text-muted small mb-0">New, Qualified, Won, Lost breakdown</p>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('reports.user-wise') }}" class="text-decoration-none">
            <div class="card text-center py-4 h-100">
                <div class="card-body">
                    <div class="fs-1 text-purple mb-2" style="color:#6f42c1"><i class="bi bi-person-badge-fill"></i></div>
                    <h6 class="fw-bold">User Wise</h6>
                    <p class="text-muted small mb-0">Leads assigned, converted, follow-ups per user</p>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection
