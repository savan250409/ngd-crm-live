@extends('layouts.app')
@section('title', 'Database Backup')
@section('page-title', 'Database Backup')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-success text-white d-flex align-items-center gap-2">
                <i class="bi bi-database-down fs-5"></i>
                <span class="fw-bold">Download Database Backup</span>
            </div>
            <div class="card-body p-4">
                <p class="text-muted mb-4">
                    This will download a full <code>.sql</code> backup of the CRM database.
                    Please confirm your password to proceed.
                </p>

                @if($errors->has('password'))
                <div class="alert alert-danger py-2 px-3 mb-3">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    {{ $errors->first('password') }}
                </div>
                @endif

                <form action="{{ route('admin.db-backup.download') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Your Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" name="password" id="passwordInput"
                                class="form-control form-control-lg"
                                placeholder="Enter your admin password"
                                autofocus required>
                            <button type="button" class="btn btn-outline-secondary"
                                onclick="togglePwd()" title="Show/Hide">
                                <i class="bi bi-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-download me-1"></i>Download Backup
                        </button>
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
            <div class="card-footer text-muted small">
                <i class="bi bi-shield-lock me-1"></i>
                Backup includes all tables and data. Keep the file secure.
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function togglePwd() {
    var inp  = document.getElementById('passwordInput');
    var icon = document.getElementById('eyeIcon');
    if (inp.type === 'password') {
        inp.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        inp.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}
</script>
@endsection
