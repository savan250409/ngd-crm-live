@extends('layouts.app')
@section('title', 'Lead Statuses')
@section('page-title', 'Master Data — Lead Statuses')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0"><i class="bi bi-tag-fill me-2 text-warning"></i>Lead Statuses</h5>
    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addModal"><i class="bi bi-plus-lg me-1"></i>Add Status</button>
</div>

<div class="alert alert-info py-2 px-3 mb-3 small">
    <i class="bi bi-info-circle me-1"></i>
    <strong>Terminal statuses</strong> (e.g. Closed, Lost, Order Confirmed) automatically remove leads from pending tasks and close all open follow-ups when a lead reaches that status.
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Color</th>
                    <th>Order</th>
                    <th>Leads</th>
                    <th>Terminal</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($statuses as $s)
            <tr>
                <td><span class="badge" style="background:{{ $s->color }}">{{ $s->name }}</span></td>
                <td><span class="badge" style="background:{{ $s->color }}">{{ $s->color }}</span></td>
                <td>{{ $s->sort_order }}</td>
                <td><span class="badge bg-primary">{{ $s->leads->count() }}</span></td>
                <td>
                    @if($s->is_terminal)
                        <span class="badge bg-danger"><i class="bi bi-lock-fill me-1"></i>Terminal</span>
                    @else
                        <span class="badge bg-light text-secondary border">Active</span>
                    @endif
                </td>
                <td>
                    @if($s->is_active)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-danger">Inactive</span>
                    @endif
                </td>
                <td>
                    <button class="btn btn-xs btn-outline-warning" style="padding:.2rem .5rem;font-size:.75rem"
                        onclick="openEdit({{ $s->id }}, '{{ addslashes($s->name ?? '') }}', '{{ $s->color ?? '' }}', {{ $s->sort_order ?? 99 }}, {{ $s->is_active ? 1 : 0 }}, {{ $s->is_terminal ? 1 : 0 }})">
                        <i class="bi bi-pencil"></i>
                    </button>
                    @if($s->leads->count() == 0)
                    <form action="{{ route('masters.lead-statuses.destroy', $s) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-xs btn-outline-danger" style="padding:.2rem .5rem;font-size:.75rem"><i class="bi bi-trash"></i></button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center py-5 text-muted">No statuses found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($statuses->hasPages())<div class="card-footer">{{ $statuses->links() }}</div>@endif
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header"><h6 class="modal-title fw-bold">Add Lead Status</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <form action="{{ route('masters.lead-statuses.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Status Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Color</label>
                    <input type="color" name="color" class="form-control form-control-color" value="#0d6efd">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="99">
                </div>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="is_terminal" id="addTerminal">
                    <label class="form-check-label fw-semibold" for="addTerminal">Terminal Status <span class="badge bg-danger ms-1">Closes Lead</span></label>
                    <div class="form-text">When a lead reaches this status, all pending follow-ups are closed and follow-up dates are cleared.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Add</button>
            </div>
        </form>
    </div></div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header"><h6 class="modal-title fw-bold">Edit Lead Status</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <form id="editForm" method="POST">
            @csrf @method('PUT')
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Name</label>
                    <input type="text" name="name" id="editName" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Color</label>
                    <input type="color" name="color" id="editColor" class="form-control form-control-color">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Sort Order</label>
                    <input type="number" name="sort_order" id="editOrder" class="form-control">
                </div>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="is_terminal" id="editTerminal">
                    <label class="form-check-label fw-semibold" for="editTerminal">Terminal Status <span class="badge bg-danger ms-1">Closes Lead</span></label>
                    <div class="form-text">When a lead reaches this status, all pending follow-ups are closed and follow-up dates are cleared.</div>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="editActive">
                    <label class="form-check-label" for="editActive">Active</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-warning">Update</button>
            </div>
        </form>
    </div></div>
</div>
@endsection

@section('scripts')
<script>
function openEdit(id, name, color, order, isActive, isTerminal) {
    document.getElementById('editName').value = name;
    document.getElementById('editColor').value = color;
    document.getElementById('editOrder').value = order;
    document.getElementById('editActive').checked = isActive == 1;
    document.getElementById('editTerminal').checked = isTerminal == 1;
    document.getElementById('editForm').action = '{{ url("masters/lead-statuses") }}/' + id;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
@endsection
