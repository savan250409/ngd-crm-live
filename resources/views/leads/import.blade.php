@extends('layouts.app')
@section('title', 'Import Leads')
@section('page-title', 'Import Leads')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0"><i class="bi bi-upload me-2 text-warning"></i>Import Leads from CSV</h5>
            <a href="{{ route('leads.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-info text-white"><i class="bi bi-info-circle me-2"></i>CSV Format Instructions</div>
            <div class="card-body">
                <p class="small mb-2">Your CSV file should have the following columns in order:</p>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered small">
                        <thead class="table-light"><tr>
                            <th>Column A</th><th>Column B</th><th>Column C</th><th>Column D</th>
                            <th>Column E</th><th>Column F</th><th>Column G</th><th>Column H</th>
                        </tr></thead>
                        <tbody><tr>
                            <td>Company Name*</td><td>Country</td><td>Contact Person*</td><td>WhatsApp</td>
                            <td>Email</td><td>Notes</td><td>Lead Source</td><td>Lead Status</td>
                        </tr></tbody>
                    </table>
                </div>
                <div class="alert alert-warning py-2 small mb-0 mt-2">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    First row should be the header row. Country, Lead Source, Lead Status will be matched by name (partial match supported).
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="bi bi-file-earmark-csv me-2 text-success"></i>Upload CSV File</div>
            <div class="card-body">
                <form action="{{ route('leads.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Select CSV File</label>
                        <input type="file" name="file" class="form-control @error('file') is-invalid @enderror" accept=".csv,.txt" required>
                        @error('file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="form-text">Accepted formats: .csv, .txt (comma-separated)</div>
                    </div>
                    <button type="submit" class="btn btn-warning px-4"><i class="bi bi-upload me-2"></i>Import Leads</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
