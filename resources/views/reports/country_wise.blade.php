@extends('layouts.app')
@section('title', 'Country Wise Report')
@section('page-title', 'Country Wise Report')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0"><i class="bi bi-globe2 me-2 text-info"></i>Country Wise Report</h5>
    <a href="{{ route('reports.export', 'country') }}" class="btn btn-sm btn-outline-success"><i class="bi bi-download me-1"></i>Export CSV</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Country</th><th>Total Leads</th><th>Confirmed Orders</th><th>Conversion %</th><th>Progress</th></tr></thead>
            <tbody>
            @php $maxLeads = $countryStats->max('leads_count'); @endphp
            @forelse($countryStats as $c)
            <tr>
                <td class="fw-semibold small">{{ $c->name }}</td>
                <td><span class="badge bg-info text-dark">{{ $c->leads_count }}</span></td>
                <td><span class="badge bg-success">{{ $c->confirmed_leads }}</span></td>
                <td>{{ $c->leads_count > 0 ? round(($c->confirmed_leads / $c->leads_count) * 100, 1) : 0 }}%</td>
                <td style="min-width:120px">
                    <div class="progress" style="height:6px">
                        <div class="progress-bar bg-info" style="width:{{ $maxLeads > 0 ? ($c->leads_count / $maxLeads) * 100 : 0 }}%"></div>
                    </div>
                </td>
            </tr>
            @empty<tr><td colspan="5" class="text-center text-muted py-5">No data found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($countryStats->hasPages())<div class="card-footer">{{ $countryStats->links() }}</div>@endif
</div>
@endsection
