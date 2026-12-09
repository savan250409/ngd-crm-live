@extends('layouts.app')
@section('title', 'Source Wise Report')
@section('page-title', 'Source Wise Report')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0"><i class="bi bi-funnel-fill me-2 text-warning"></i>Source Wise Report</h5>
    <a href="{{ route('reports.export', 'source') }}" class="btn btn-sm btn-outline-success"><i class="bi bi-download me-1"></i>Export CSV</a>
</div>
<div class="row g-3">
@php $maxLeads = $sourceStats->max('leads_count'); @endphp
@foreach($sourceStats as $s)
<div class="col-md-6 col-lg-4">
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-2">
                <h6 class="fw-semibold mb-0">{{ $s->name }}</h6>
                <span class="badge bg-primary">{{ $s->leads_count }}</span>
            </div>
            <div class="d-flex justify-content-between small text-muted mb-2">
                <span><i class="bi bi-check-circle text-success me-1"></i>{{ $s->confirmed_leads }} confirmed</span>
                <span>{{ $s->leads_count > 0 ? round(($s->confirmed_leads / $s->leads_count) * 100, 1) : 0 }}% conversion</span>
            </div>
            <div class="progress" style="height:8px">
                <div class="progress-bar bg-warning" style="width:{{ $maxLeads > 0 ? ($s->leads_count / $maxLeads) * 100 : 0 }}%"></div>
            </div>
        </div>
    </div>
</div>
@endforeach
</div>
@endsection
