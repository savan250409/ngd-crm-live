@extends('layouts.app')
@section('title', 'User Wise Report')
@section('page-title', 'User Wise Report')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0"><i class="bi bi-person-badge-fill me-2" style="color:#6f42c1"></i>User Wise Report</h5>
    <a href="{{ route('reports.export', 'user') }}" class="btn btn-sm btn-outline-success"><i class="bi bi-download me-1"></i>Export CSV</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr>
                <th>User</th><th>Role</th><th>Total Leads</th><th>Confirmed</th><th>Lost</th>
                <th>Follow-Ups Done</th><th>Total Follow-Ups</th><th>Conversion %</th>
            </tr></thead>
            <tbody>
            @forelse($users as $u)
            <tr>
                <td>
                    <div class="fw-semibold small">{{ $u->name }}</div>
                    <div class="text-muted" style="font-size:.72rem">{{ $u->email }}</div>
                </td>
                <td>
                    @foreach($u->roles as $r)
                    <span class="badge bg-primary" style="font-size:.65rem">{{ $r->name }}</span>
                    @endforeach
                </td>
                <td><span class="badge bg-info text-dark">{{ $u->total_assigned }}</span></td>
                <td><span class="badge bg-success">{{ $u->confirmed }}</span></td>
                <td><span class="badge bg-danger">{{ $u->lost }}</span></td>
                <td><span class="badge bg-warning text-dark">{{ $u->done_followups }}</span></td>
                <td><span class="badge bg-secondary">{{ $u->total_followups }}</span></td>
                <td>
                    @php
                        $conv = $u->total_assigned > 0 ? round(($u->confirmed / $u->total_assigned) * 100, 1) : 0;
                    @endphp
                    <div class="d-flex align-items-center gap-2">
                        <div class="progress flex-grow-1" style="height:6px">
                            <div class="progress-bar bg-success" style="width:{{ $conv }}%"></div>
                        </div>
                        <span class="small">{{ $conv }}%</span>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center py-5 text-muted">No data found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())<div class="card-footer">{{ $users->links() }}</div>@endif
</div>
@endsection
