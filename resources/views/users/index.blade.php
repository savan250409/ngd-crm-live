@extends('layouts.app')
@section('title', 'Users')
@section('page-title', 'User Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0"><i class="bi bi-person-gear me-2 text-primary"></i>Users <span class="badge bg-primary">{{ $users->total() }}</span></h5>
    <a href="{{ route('users.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Add User</a>
</div>

<!-- Filters -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('users.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search name, email, phone..." value="{{ request('search') }}">
            </div>
            <div class="col-6 col-md-3">
                <select name="role" class="form-select form-select-sm">
                    <option value="">All Roles</option>
                    @foreach($roles as $r)
                    <option value="{{ $r->name }}" {{ request('role') == $r->name ? 'selected' : '' }}>{{ $r->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="is_active" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-12 col-md-3 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search me-1"></i>Search</button>
                <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
            </div>
        </form>
    </div>
</div>

<!-- Mobile Card View (xs/sm) -->
<div class="d-md-none">
    @forelse($users as $user)
    <div class="card mb-2">
        <div class="card-body p-3">
            <div class="d-flex justify-content-between align-items-start">
                <div class="d-flex align-items-center gap-2 flex-grow-1">
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width:40px;height:40px;font-size:.9rem">{{ strtoupper(substr($user->name,0,1)) }}</div>
                    <div>
                        <div class="fw-semibold">{{ $user->name }}
                            @if($user->id === auth()->id()) <span class="badge bg-info" style="font-size:.6rem">You</span> @endif
                        </div>
                        <div class="text-muted small">{{ $user->email }}</div>
                        @if($user->phone)
                        <div class="text-muted small"><i class="bi bi-telephone me-1"></i>{{ $user->phone }}</div>
                        @endif
                    </div>
                </div>
                <div class="d-flex gap-1 flex-shrink-0 ms-2">
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-xs btn-outline-warning" style="padding:.2rem .5rem;font-size:.75rem" title="Edit"><i class="bi bi-pencil"></i></a>
                    <form action="{{ route('users.toggle-active', $user) }}" method="POST">
                        @csrf
                        <button class="btn btn-xs {{ $user->is_active ? 'btn-outline-secondary' : 'btn-outline-success' }}" style="padding:.2rem .5rem;font-size:.75rem" title="{{ $user->is_active ? 'Deactivate' : 'Activate' }}">
                            <i class="bi bi-{{ $user->is_active ? 'pause-circle' : 'play-circle' }}"></i>
                        </button>
                    </form>
                    @if($user->id !== auth()->id())
                    <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete {{ $user->name }}?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-xs btn-outline-danger" style="padding:.2rem .5rem;font-size:.75rem"><i class="bi bi-trash"></i></button>
                    </form>
                    @endif
                </div>
            </div>
            <div class="d-flex flex-wrap gap-1 mt-2">
                @foreach($user->roles as $role)
                <span class="badge bg-primary" style="font-size:.72rem">{{ $role->name }}</span>
                @endforeach
                @if($user->is_active)
                <span class="badge bg-success">Active</span>
                @else
                <span class="badge bg-danger">Inactive</span>
                @endif
                <span class="badge bg-light text-dark border"><i class="bi bi-people me-1"></i>{{ $user->leads->count() }} leads</span>
            </div>
        </div>
    </div>
    @empty
    <div class="card">
        <div class="card-body text-center text-muted py-5">
            <i class="bi bi-people fs-1 d-block mb-2"></i>No users found.
        </div>
    </div>
    @endforelse
</div>

<!-- Desktop Table (md+) -->
<div class="card d-none d-md-block">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Status</th><th>Leads</th><th>Joined</th><th>Actions</th></tr>
            </thead>
            <tbody>
            @forelse($users as $user)
            <tr>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width:36px;height:36px;font-size:.85rem;min-width:36px">{{ strtoupper(substr($user->name,0,1)) }}</div>
                        <div>
                            <div class="fw-semibold small">{{ $user->name }}</div>
                            @if($user->id === auth()->id()) <span class="badge bg-info" style="font-size:.6rem">You</span> @endif
                        </div>
                    </div>
                </td>
                <td><span class="small">{{ $user->email }}</span></td>
                <td><span class="small">{{ $user->phone ?? '—' }}</span></td>
                <td>
                    @foreach($user->roles as $role)
                    <span class="badge bg-primary me-1" style="font-size:.72rem">{{ $role->name }}</span>
                    @endforeach
                </td>
                <td>
                    @if($user->is_active)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-danger">Inactive</span>
                    @endif
                </td>
                <td><span class="badge bg-light text-dark">{{ $user->leads->count() }}</span></td>
                <td><span class="small text-muted">{{ $user->created_at->format('d M Y') }}</span></td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-xs btn-outline-warning" style="padding:.2rem .5rem;font-size:.75rem" title="Edit"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('users.toggle-active', $user) }}" method="POST">
                            @csrf
                            <button class="btn btn-xs {{ $user->is_active ? 'btn-outline-secondary' : 'btn-outline-success' }}" style="padding:.2rem .5rem;font-size:.75rem" title="{{ $user->is_active ? 'Deactivate' : 'Activate' }}">
                                <i class="bi bi-{{ $user->is_active ? 'pause-circle' : 'play-circle' }}"></i>
                            </button>
                        </form>
                        @if($user->id !== auth()->id())
                        <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete {{ $user->name }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-xs btn-outline-danger" style="padding:.2rem .5rem;font-size:.75rem"><i class="bi bi-trash"></i></button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center text-muted py-5"><i class="bi bi-people fs-1 d-block mb-2"></i>No users found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($users->hasPages())
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-2 px-1">
    <div class="text-muted small">Showing {{ $users->firstItem() }}–{{ $users->lastItem() }} of {{ $users->total() }}</div>
    {{ $users->links() }}
</div>
@endif
@endsection
