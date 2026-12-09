@extends('layouts.app')
@section('title', 'Order Statuses')
@section('page-title', 'Master Data — Order Statuses')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0"><i class="bi bi-box-fill me-2 text-warning"></i>Order Statuses</h5>
    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addModal"><i class="bi bi-plus-lg me-1"></i>Add Status</button>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Name</th><th>Color</th><th>Leads</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse($statuses as $s)
            <tr>
                <td><span class="badge" style="background:{{ $s->color }}">{{ $s->name }}</span></td>
                <td><span class="badge" style="background:{{ $s->color }}">{{ $s->color }}</span></td>
                <td><span class="badge bg-primary">{{ $s->leads->count() }}</span></td>
                <td>@if($s->is_active)<span class="badge bg-success">Active</span>@else<span class="badge bg-danger">Inactive</span>@endif</td>
                <td>
                    <button class="btn btn-xs btn-outline-warning" style="padding:.2rem .5rem;font-size:.75rem"
                        onclick="openEdit({{ $s->id }}, '{{ addslashes($s->name ?? '') }}', '{{ $s->color ?? '' }}', {{ $s->is_active ? 1 : 0 }})"><i class="bi bi-pencil"></i></button>
                    @if($s->leads->count() == 0)
                    <form action="{{ route('masters.order-statuses.destroy', $s) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-xs btn-outline-danger" style="padding:.2rem .5rem;font-size:.75rem"><i class="bi bi-trash"></i></button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty<tr><td colspan="5" class="text-center py-5 text-muted">No order statuses found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($statuses->hasPages())<div class="card-footer">{{ $statuses->links() }}</div>@endif
</div>

<div class="modal fade" id="addModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h6 class="modal-title fw-bold">Add Order Status</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <form action="{{ route('masters.order-statuses.store') }}" method="POST">
        @csrf
        <div class="modal-body">
            <div class="mb-3"><label class="form-label fw-semibold">Name <span class="text-danger">*</span></label><input type="text" name="name" class="form-control" required></div>
            <div class="mb-3"><label class="form-label fw-semibold">Color</label><input type="color" name="color" class="form-control form-control-color" value="#6c757d"></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Add</button></div>
    </form>
</div></div></div>

<div class="modal fade" id="editModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h6 class="modal-title fw-bold">Edit Order Status</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <form id="editForm" method="POST">
        @csrf @method('PUT')
        <div class="modal-body">
            <div class="mb-3"><label class="form-label fw-semibold">Name</label><input type="text" name="name" id="editName" class="form-control" required></div>
            <div class="mb-3"><label class="form-label fw-semibold">Color</label><input type="color" name="color" id="editColor" class="form-control form-control-color"></div>
            <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" id="editActive"><label class="form-check-label">Active</label></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-warning">Update</button></div>
    </form>
</div></div></div>
@endsection
@section('scripts')
<script>
function openEdit(id, name, color, isActive) {
    document.getElementById('editName').value = name;
    document.getElementById('editColor').value = color;
    document.getElementById('editActive').checked = isActive;
    document.getElementById('editForm').action = '{{ url("masters/order-statuses") }}/' + id;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
@endsection
