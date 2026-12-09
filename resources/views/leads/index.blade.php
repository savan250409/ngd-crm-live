@extends('layouts.app')
@section('title', 'Leads')
@section('page-title', 'Lead Management')

@section('styles')
<style>
#bulkBar {
    position: fixed; bottom: 0; left: 0; right: 0; z-index: 1055;
    background: #1e2a3a; color: #fff;
    padding: .75rem 1.25rem;
    display: none;
    align-items: center; gap: .75rem; flex-wrap: wrap;
    box-shadow: 0 -4px 16px rgba(0,0,0,.25);
}
#bulkBar.show { display: flex; }
</style>
@endsection

@section('content')
@can('assign leads')
<form id="bulkForm" action="{{ route('leads.bulk-assign') }}" method="POST">
    @csrf
    <div id="bulkBar">
        <span class="fw-semibold"><span id="selCount">0</span> lead(s) selected</span>
        <select name="assigned_to" id="bulkAssignUser" class="form-select form-select-sm" style="max-width:200px" required>
            <option value="">Assign To...</option>
            @foreach($users as $u)
            <option value="{{ $u->id }}">{{ $u->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-sm btn-warning fw-semibold">
            <i class="bi bi-person-check me-1"></i>Assign
        </button>
        <button type="button" class="btn btn-sm btn-outline-light ms-auto" onclick="clearSelection()">
            <i class="bi bi-x-lg me-1"></i>Clear
        </button>
    </div>
</form>
@endcan

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h5 class="mb-0 fw-bold"><i class="bi bi-people-fill me-2 text-primary"></i>All Leads <span class="badge bg-primary ms-1">{{ $leads->total() }}</span></h5>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('leads.index', ['overdue' => 1]) }}" class="btn btn-sm btn-danger {{ request('overdue') ? 'active' : '' }}">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>Overdue
        </a>
        @can('export leads')
        <a href="{{ route('leads.export') . '?' . http_build_query(request()->all()) }}" class="btn btn-sm btn-success">
            <i class="bi bi-download me-1"></i>Export
        </a>
        @endcan
        @can('import leads')
        <a href="{{ route('leads.import.view') }}" class="btn btn-sm btn-warning">
            <i class="bi bi-upload me-1"></i>Import
        </a>
        @endcan
        @can('add leads')
        <a href="{{ route('leads.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Add Lead
        </a>
        @endcan
    </div>
</div>

<!-- Filter Card -->
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('leads.index') }}">
            <div class="row g-2">
                <div class="col-12 col-md-3">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Search company, contact, email..." value="{{ request('search') }}">
                </div>
                <div class="col-6 col-md-2">
                    <select name="country_id" class="form-select form-select-sm select2">
                        <option value="">All Countries</option>
                        @foreach($countries as $c)
                        <option value="{{ $c->id }}" {{ request('country_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <select name="lead_status_id" class="form-select form-select-sm select2">
                        <option value="">All Statuses</option>
                        @foreach($statuses as $s)
                        <option value="{{ $s->id }}" {{ request('lead_status_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <select name="lead_source_id" class="form-select form-select-sm select2">
                        <option value="">All Sources</option>
                        @foreach($sources as $s)
                        <option value="{{ $s->id }}" {{ request('lead_source_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                @if($canSeeAllUsers)
                <div class="col-6 col-md-2">
                    <select name="assigned_to" class="form-select form-select-sm select2">
                        <option value="">All Users</option>
                        @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ request('assigned_to') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                <div class="col-12 col-md-1 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary w-100"><i class="bi bi-search"></i></button>
                    <a href="{{ route('leads.index') }}" class="btn btn-sm btn-outline-secondary w-100"><i class="bi bi-x"></i></a>
                </div>
            </div>
            <div class="row g-2 mt-1">
                <div class="col-6 col-md-2">
                    <select name="product_category_id" class="form-select form-select-sm select2">
                        <option value="">All Categories</option>
                        @foreach($productCategories as $c)
                        <option value="{{ $c->id }}" {{ request('product_category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <select name="order_status_id" class="form-select form-select-sm select2">
                        <option value="">All Order Status</option>
                        @foreach($orderStatuses as $o)
                        <option value="{{ $o->id }}" {{ request('order_status_id') == $o->id ? 'selected' : '' }}>{{ $o->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <select name="is_verified_importer" class="form-select form-select-sm">
                        <option value="">Verified Importer?</option>
                        <option value="1" {{ request('is_verified_importer') === '1' ? 'selected' : '' }}>Yes</option>
                        <option value="0" {{ request('is_verified_importer') === '0' ? 'selected' : '' }}>No</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
                </div>
                <div class="col-6 col-md-2">
                    <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
                </div>
                <div class="col-6 col-md-2">
                    <input type="date" name="follow_up_date" class="form-control form-control-sm" value="{{ request('follow_up_date') }}">
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Mobile Card View (xs / sm only) -->
<div class="d-md-none">
    @can('assign leads')
    <div class="d-flex align-items-center gap-2 mb-2 px-1">
        <input type="checkbox" id="selectAllMobile" class="form-check-input" onclick="toggleSelectAll(this)">
        <label for="selectAllMobile" class="form-check-label small fw-semibold">Select All</label>
    </div>
    @endcan
    @forelse($leads as $lead)
    @php $isOverdue = $lead->follow_up_date && $lead->follow_up_date->isPast() && !optional($lead->leadStatus)->is_terminal; @endphp
    <div class="card mb-2 mobile-lead-card {{ $isOverdue ? 'overdue' : '' }}">
        <div class="card-body p-3">
            <div class="d-flex justify-content-between align-items-start mb-1">
                <div class="d-flex align-items-start gap-2 flex-grow-1 me-2">
                    @can('assign leads')
                    <input type="checkbox" name="lead_ids[]" value="{{ $lead->id }}" form="bulkForm"
                           class="form-check-input lead-checkbox mt-1 flex-shrink-0" onchange="updateBulkBar()">
                    @endcan
                    <div>
                        <a href="{{ route('leads.show', $lead) }}" class="fw-bold text-decoration-none">{{ $lead->company_name }}</a>
                        <div class="text-muted small">{{ $lead->contact_person }}</div>
                    </div>
                </div>
                <div class="d-flex gap-1 flex-shrink-0">
                    <a href="{{ route('leads.show', $lead) }}" class="btn btn-xs btn-outline-primary" style="padding:.2rem .5rem;font-size:.75rem"><i class="bi bi-eye"></i></a>
                    @can('edit leads')
                    <a href="{{ route('leads.edit', $lead) }}" class="btn btn-xs btn-outline-warning" style="padding:.2rem .5rem;font-size:.75rem"><i class="bi bi-pencil"></i></a>
                    @endcan
                    @can('delete leads')
                    <form action="{{ route('leads.destroy', $lead) }}" method="POST" onsubmit="return confirm('Delete this lead?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-xs btn-outline-danger" style="padding:.2rem .5rem;font-size:.75rem"><i class="bi bi-trash"></i></button>
                    </form>
                    @endcan
                </div>
            </div>
            <div class="d-flex flex-wrap gap-1 mb-1">
                @if($lead->leadStatus)
                <span class="badge badge-status" style="background:{{ $lead->leadStatus->color }}">{{ $lead->leadStatus->name }}</span>
                @endif
                @if($lead->orderStatus)
                <span class="badge badge-status" style="background:{{ $lead->orderStatus->color }}">{{ $lead->orderStatus->name }}</span>
                @endif
                @if($lead->is_verified_importer)
                <span class="badge bg-info" style="font-size:.65rem">Verified</span>
                @endif
            </div>
            <div class="row g-1" style="font-size:.78rem">
                @if($lead->country)
                <div class="col-6 text-muted"><i class="bi bi-globe me-1"></i>{{ $lead->country->name }}</div>
                @endif
                @if($lead->assignedUser)
                <div class="col-6 text-muted"><i class="bi bi-person me-1"></i>{{ $lead->assignedUser->name }}</div>
                @endif
                @if($lead->follow_up_date)
                <div class="col-12 {{ $isOverdue ? 'text-danger fw-semibold' : 'text-success' }}">
                    <i class="bi bi-calendar2-event me-1"></i>{{ $lead->follow_up_date->format('d M Y') }}
                    @if($isOverdue) <span class="badge bg-danger ms-1" style="font-size:.6rem">Overdue</span> @endif
                </div>
                @endif
                @if($lead->whatsapp)
                <div class="col-12">
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $lead->whatsapp) }}" target="_blank" class="text-success" style="font-size:.78rem">
                        <i class="bi bi-whatsapp me-1"></i>{{ $lead->whatsapp }}
                    </a>
                    @if($lead->whatsapp_extra && count($lead->whatsapp_extra))
                    <span class="badge bg-success ms-1" style="font-size:.65rem">+{{ count($lead->whatsapp_extra) }} more</span>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="card">
        <div class="card-body text-center text-muted py-5">
            <i class="bi bi-inbox fs-1 d-block mb-2"></i>No leads found.
            @can('add leads') <a href="{{ route('leads.create') }}">Add the first lead</a>@endcan
        </div>
    </div>
    @endforelse
</div>

<!-- Desktop Table (md+) -->
<div class="card d-none d-md-block">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    @can('assign leads')
                    <th style="width:36px"><input type="checkbox" class="form-check-input" id="selectAllDesktop" onclick="toggleSelectAll(this)"></th>
                    @endcan
                    <th>#</th>
                    <th>Company / Contact</th>
                    <th>Country</th>
                    <th>Source</th>
                    <th>Lead Status</th>
                    <th>Order Status</th>
                    <th>Category</th>
                    <th>Follow-Up</th>
                    <th>Assigned</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($leads as $lead)
            <tr class="{{ $lead->follow_up_date && $lead->follow_up_date->isPast() && !optional($lead->leadStatus)->is_terminal ? 'table-danger' : '' }}">
                @can('assign leads')
                <td><input type="checkbox" name="lead_ids[]" value="{{ $lead->id }}" form="bulkForm"
                           class="form-check-input lead-checkbox" onchange="updateBulkBar()"></td>
                @endcan
                <td class="text-muted small">{{ $lead->id }}</td>
                <td>
                    <a href="{{ route('leads.show', $lead) }}" class="fw-semibold text-decoration-none">{{ $lead->company_name }}</a>
                    <div class="text-muted small">{{ $lead->contact_person }}</div>
                    @if($lead->is_verified_importer)
                        <span class="badge bg-info" style="font-size:.65rem">Verified Importer</span>
                    @endif
                    @if($lead->whatsapp)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $lead->whatsapp) }}" target="_blank" class="text-success ms-1" style="font-size:.75rem" title="WhatsApp">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                    @endif
                </td>
                <td><span class="small">{{ optional($lead->country)->name ?? '—' }}</span></td>
                <td><span class="small">{{ optional($lead->leadSource)->name ?? '—' }}</span></td>
                <td>
                    @if($lead->leadStatus)
                    <span class="badge badge-status" style="background:{{ $lead->leadStatus->color }}">{{ $lead->leadStatus->name }}</span>
                    @else <span class="text-muted small">—</span>
                    @endif
                </td>
                <td>
                    @if($lead->orderStatus)
                    <span class="badge badge-status" style="background:{{ $lead->orderStatus->color }}">{{ $lead->orderStatus->name }}</span>
                    @else <span class="text-muted small">—</span>
                    @endif
                </td>
                <td><span class="small">{{ $lead->productCategories->pluck('name')->join(', ') ?: '—' }}</span></td>
                <td>
                    @if($lead->follow_up_date)
                        @php $isOverdue = $lead->follow_up_date->isPast() && !optional($lead->leadStatus)->is_terminal; @endphp
                        <span class="small {{ $isOverdue ? 'text-danger fw-semibold' : 'text-success' }}">
                            <i class="bi bi-calendar2-event me-1"></i>{{ $lead->follow_up_date->format('d M Y') }}
                        </span>
                        @if($isOverdue)
                        <br><span class="badge bg-danger" style="font-size:.62rem"><i class="bi bi-exclamation-triangle-fill me-1"></i>Overdue</span>
                        @endif
                    @else <span class="text-muted small">—</span>
                    @endif
                </td>
                <td><span class="small">{{ optional($lead->assignedUser)->name ?? '—' }}</span></td>
                <td><span class="small text-muted">{{ $lead->created_at->format('d M Y') }}</span></td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="{{ route('leads.show', $lead) }}" class="btn btn-xs btn-outline-primary" style="padding:.2rem .5rem;font-size:.75rem" title="View">
                            <i class="bi bi-eye"></i>
                        </a>
                        @can('edit leads')
                        <a href="{{ route('leads.edit', $lead) }}" class="btn btn-xs btn-outline-warning" style="padding:.2rem .5rem;font-size:.75rem" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        @endcan
                        @can('delete leads')
                        <form action="{{ route('leads.destroy', $lead) }}" method="POST" onsubmit="return confirm('Delete this lead?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-xs btn-outline-danger" style="padding:.2rem .5rem;font-size:.75rem" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                        @endcan
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="12" class="text-center text-muted py-5">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>No leads found.
                @can('add leads') <a href="{{ route('leads.create') }}">Add the first lead</a>@endcan
            </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination (shared) -->
@if($leads->hasPages())
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-2 px-1">
    <div class="text-muted small">Showing {{ $leads->firstItem() }}–{{ $leads->lastItem() }} of {{ $leads->total() }}</div>
    {{ $leads->links() }}
</div>
@endif
@endsection

@section('scripts')
<script>
function updateBulkBar() {
    var checked = document.querySelectorAll('.lead-checkbox:checked');
    var bar     = document.getElementById('bulkBar');
    var count   = document.getElementById('selCount');
    if (!bar) return;
    if (checked.length > 0) {
        bar.classList.add('show');
        count.textContent = checked.length;
    } else {
        bar.classList.remove('show');
    }
}

function toggleSelectAll(source) {
    document.querySelectorAll('.lead-checkbox').forEach(function(cb) {
        cb.checked = source.checked;
    });
    // Sync both select-all checkboxes
    var all = document.querySelectorAll('#selectAllDesktop, #selectAllMobile');
    all.forEach(function(el) { el.checked = source.checked; });
    updateBulkBar();
}

function clearSelection() {
    document.querySelectorAll('.lead-checkbox').forEach(function(cb) { cb.checked = false; });
    var all = document.querySelectorAll('#selectAllDesktop, #selectAllMobile');
    all.forEach(function(el) { el.checked = false; });
    updateBulkBar();
}
</script>
@endsection
