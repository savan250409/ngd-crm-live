@extends('layouts.app')
@section('title', 'Create Role')
@section('page-title', 'Create Role')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0"><i class="bi bi-shield-plus me-2 text-primary"></i>Create New Role</h5>
            <a href="{{ route('roles.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
        </div>
        <div class="card">
            <div class="card-body">
                <form action="{{ route('roles.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Role Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required placeholder="e.g. Sales Executive">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Assign Permissions</label>
                        @foreach($permissions as $group => $perms)
                        <div class="card mb-2">
                            <div class="card-header py-2">
                                <div class="form-check">
                                    <input class="form-check-input group-check" type="checkbox" id="group_{{ $loop->index }}"
                                           onchange="toggleGroup('{{ $loop->index }}', this.checked)">
                                    <label class="form-check-label fw-semibold text-capitalize" for="group_{{ $loop->index }}">
                                        {{ ucfirst($group) }}
                                    </label>
                                </div>
                            </div>
                            <div class="card-body py-2">
                                <div class="row g-2">
                                @foreach($perms as $perm)
                                <div class="col-sm-6 col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input perm-check-{{ $loop->parent->index }}" type="checkbox"
                                               name="permissions[]" value="{{ $perm->name }}" id="perm_{{ $perm->id }}"
                                               {{ in_array($perm->name, old('permissions', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="perm_{{ $perm->id }}">{{ $perm->name }}</label>
                                    </div>
                                </div>
                                @endforeach
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Create Role</button>
                        <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function toggleGroup(idx, checked) {
    document.querySelectorAll('.perm-check-' + idx).forEach(el => el.checked = checked);
}
</script>
@endsection
