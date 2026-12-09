@extends('layouts.app')
@section('title', 'Roles')
@section('page-title', 'Roles & Permissions')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0"><i class="bi bi-shield-lock-fill me-2 text-primary"></i>Roles</h5>
    <a href="{{ route('roles.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Role</a>
</div>

<div class="row g-3">
@forelse($roles as $role)
<div class="col-md-4">
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-shield-fill me-2 text-primary"></i>{{ $role->name }}
                </h6>
                @if($role->name !== 'Super Admin')
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="dropdown"><i class="bi bi-three-dots-vertical"></i></button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('roles.edit', $role) }}"><i class="bi bi-pencil me-2"></i>Edit</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('roles.destroy', $role) }}" method="POST" onsubmit="return confirm('Delete this role?')">
                                @csrf @method('DELETE')
                                <button class="dropdown-item text-danger"><i class="bi bi-trash me-2"></i>Delete</button>
                            </form>
                        </li>
                    </ul>
                </div>
                @endif
            </div>
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="badge bg-primary">{{ $role->users_count }} users</span>
                <span class="badge bg-info text-dark">{{ $role->permissions->count() }} permissions</span>
            </div>
            <div class="d-flex flex-wrap gap-1">
                @foreach($role->permissions->take(5) as $perm)
                <span class="badge bg-light text-dark border" style="font-size:.65rem">{{ $perm->name }}</span>
                @endforeach
                @if($role->permissions->count() > 5)
                <span class="badge bg-secondary" style="font-size:.65rem">+{{ $role->permissions->count() - 5 }} more</span>
                @endif
            </div>
        </div>
        @if($role->name !== 'Super Admin')
        <div class="card-footer border-0 pt-0">
            <a href="{{ route('roles.edit', $role) }}" class="btn btn-sm btn-outline-primary w-100">
                <i class="bi bi-pencil me-1"></i>Edit Permissions
            </a>
        </div>
        @endif
    </div>
</div>
@empty
<div class="col-12"><div class="text-center text-muted py-5">No roles found.</div></div>
@endforelse
</div>

<div class="mt-3">{{ $roles->links() }}</div>
@endsection
