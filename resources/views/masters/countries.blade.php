@extends('layouts.app')
@section('title', 'Countries')
@section('page-title', 'Master Data — Countries')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0"><i class="bi bi-globe me-2 text-primary"></i>Countries</h5>
    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addModal"><i class="bi bi-plus-lg me-1"></i>Add Country</button>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search..." value="{{ request('search') }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button>
                <a href="{{ route('masters.countries') }}" class="btn btn-sm btn-outline-secondary ms-1">Clear</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Name</th><th>Code</th><th>Phone Code</th><th>Leads</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse($countries as $c)
            <tr>
                <td class="fw-semibold small">{{ $c->name }}</td>
                <td><span class="badge bg-light text-dark border">{{ $c->code ?? '—' }}</span></td>
                <td><span class="badge bg-success">{{ $c->phone_code ?? '—' }}</span></td>
                <td><span class="badge bg-primary">{{ $c->leads->count() }}</span></td>
                <td>
                    @if($c->is_active) <span class="badge bg-success">Active</span>
                    @else <span class="badge bg-danger">Inactive</span>
                    @endif
                </td>
                <td>
                    <button class="btn btn-xs btn-outline-warning" style="padding:.2rem .5rem;font-size:.75rem"
                        onclick="openEdit({{ $c->id }}, '{{ addslashes($c->name ?? '') }}', '{{ $c->code ?? '' }}', '{{ $c->phone_code ?? '' }}', {{ $c->is_active ? 1 : 0 }})"
                        title="Edit"><i class="bi bi-pencil"></i></button>
                    @if($c->leads->count() == 0)
                    <form action="{{ route('masters.countries.destroy', $c) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-xs btn-outline-danger" style="padding:.2rem .5rem;font-size:.75rem"><i class="bi bi-trash"></i></button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted py-5">No countries found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($countries->hasPages())
    <div class="card-footer">{{ $countries->links() }}</div>
    @endif
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header"><h6 class="modal-title fw-bold">Add Country</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <form action="{{ route('masters.countries.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Country Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" required value="{{ old('name') }}">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label fw-semibold">Country Code</label>
                        <input type="text" name="code" class="form-control" maxlength="5" placeholder="e.g. IN" value="{{ old('code') }}">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold">Phone Code</label>
                        <input type="text" name="phone_code" class="form-control" maxlength="10" placeholder="e.g. +91" value="{{ old('phone_code') }}">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Add Country</button>
            </div>
        </form>
    </div></div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header"><h6 class="modal-title fw-bold">Edit Country</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <form id="editForm" method="POST">
            @csrf @method('PUT')
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Country Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="editName" class="form-control" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-semibold">Country Code</label>
                        <input type="text" name="code" id="editCode" class="form-control" maxlength="5">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold">Phone Code</label>
                        <input type="text" name="phone_code" id="editPhoneCode" class="form-control" maxlength="10" placeholder="+91">
                    </div>
                </div>
                <div class="mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="editActive">
                        <label class="form-check-label" for="editActive">Active</label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-warning">Update</button>
            </div>
        </form>
    </div></div>
</div>

@if($errors->any())
<script>
document.addEventListener('DOMContentLoaded', () => {
    new bootstrap.Modal(document.getElementById('addModal')).show();
});
</script>
@endif
@endsection

@section('scripts')
<script>
function openEdit(id, name, code, phoneCode, isActive) {
    document.getElementById('editName').value = name;
    document.getElementById('editCode').value = code;
    document.getElementById('editPhoneCode').value = phoneCode;
    document.getElementById('editActive').checked = isActive;
    document.getElementById('editForm').action = '{{ url("masters/countries") }}/' + id;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
@endsection
