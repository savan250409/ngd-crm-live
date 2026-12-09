@extends('layouts.app')
@section('title', 'Status Wise Report')
@section('page-title', 'Status Wise Report')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0"><i class="bi bi-tags-fill me-2 text-danger"></i>Status Wise Report</h5>
    <a href="{{ route('reports.export', 'status') }}" class="btn btn-sm btn-outline-success"><i class="bi bi-download me-1"></i>Export CSV</a>
</div>
@php $total = $statusStats->sum('leads_count'); @endphp
<div class="row g-3">
@foreach($statusStats as $s)
<div class="col-md-6 col-lg-4">
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge fs-6" style="background:{{ $s->color }}">{{ $s->name }}</span>
                <span class="fs-4 fw-bold">{{ $s->leads_count }}</span>
            </div>
            <div class="text-muted small mb-2">{{ $total > 0 ? round(($s->leads_count / $total) * 100, 1) : 0 }}% of total</div>
            <div class="progress" style="height:8px">
                <div class="progress-bar" style="width:{{ $total > 0 ? ($s->leads_count / $total) * 100 : 0 }}%;background:{{ $s->color }}"></div>
            </div>
        </div>
    </div>
</div>
@endforeach
</div>
@endsection
