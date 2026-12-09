@extends('layouts.app')
@section('title', 'Edit Role')
@section('page-title', 'Edit Role')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0"><i class="bi bi-shield-lock me-2 text-warning"></i>Edit Role: {{ $role->name }}</h5>
            <a href="{{ route('roles.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
        </div>
        <div class="card">
            <div class="card-body">
                <form action="{{ route('roles.update', $role) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Role Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $role->name) }}" required {{ $role->name === 'Super Admin' ? 'readonly' : '' }}>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-semibold mb-0">Permissions</label>
                            <button type="button" class="btn btn-xs btn-outline-primary" onclick="selectAll(true)" style="font-size:.75rem;padding:.2rem .6rem">Select All</button>
                            <button type="button" class="btn btn-xs btn-outline-secondary" onclick="selectAll(false)" style="font-size:.75rem;padding:.2rem .6rem">Deselect All</button>
                        </div>
                        @foreach($permissions as $group => $perms)
                        <div class="card mb-2">
                            <div class="card-header py-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="g_{{ $loop->index }}"
                                        onchange="toggleGroup('{{ $loop->index }}', this.checked)"
                                        {{ count(array_intersect($perms->pluck('name')->toArray(), $rolePermissions)) === $perms->count() ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold text-capitalize" for="g_{{ $loop->index }}">{{ ucfirst($group) }}</label>
                                </div>
                            </div>
                            <div class="card-body py-2">
                                <div class="row g-2">
                                @foreach($perms as $perm)
                                <div class="col-sm-6 col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input perm-g-{{ $loop->parent->index }}" type="checkbox"
                                               name="permissions[]" value="{{ $perm->name }}" id="p_{{ $perm->id }}"
                                               {{ in_array($perm->name, old('permissions', $rolePermissions)) ? 'checked' : '' }}
                                               {{ $role->name === 'Super Admin' ? 'disabled' : '' }}>
                                        <label class="form-check-label small" for="p_{{ $perm->id }}">{{ $perm->name }}</label>
                                    </div>
                                </div>
                                @endforeach
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    @if($role->name !== 'Super Admin')
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning px-4"><i class="bi bi-check-lg me-1"></i>Update Role</button>
                        <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
function toggleGroup(idx, checked) {
    document.querySelectorAll('.perm-g-' + idx).forEach(el => el.checked = checked);
}
function selectAll(checked) {
    document.querySelectorAll('input[name="permissions[]"]').forEach(el => el.checked = checked);
    document.querySelectorAll('.form-check-input[id^="g_"]').forEach(el => el.checked = checked);
}
</script>
@endsection
