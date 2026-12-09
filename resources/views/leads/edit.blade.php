@extends('layouts.app')
@section('title', 'Edit Lead')
@section('page-title', 'Edit Lead')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-xl-10">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0"><i class="bi bi-pencil-fill me-2 text-warning"></i>Edit Lead: {{ $lead->company_name }}</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('leads.show', $lead) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye me-1"></i>View</a>
                <a href="{{ route('leads.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
            </div>
        </div>

        <form action="{{ route('leads.update', $lead) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header"><i class="bi bi-building me-2 text-primary"></i>Company Information</div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Company Name <span class="text-danger">*</span></label>
                                    <input type="text" name="company_name" class="form-control @error('company_name') is-invalid @enderror" value="{{ old('company_name', $lead->company_name) }}" required>
                                    @error('company_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Country</label>
                                    <select name="country_id" id="countrySelect" class="form-select select2">
                                        <option value="">Select Country</option>
                                        @foreach($countries as $c)
                                        <option value="{{ $c->id }}"
                                            data-phone-code="{{ $c->phone_code }}"
                                            {{ old('country_id', $lead->country_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Contact Person <span class="text-danger">*</span></label>
                                    <input type="text" name="contact_person" class="form-control" value="{{ old('contact_person', $lead->contact_person) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">WhatsApp Number(s)</label>
                                    <div class="input-group mb-1">
                                        <span class="input-group-text"><i class="bi bi-whatsapp text-success"></i></span>
                                        <input type="text" name="whatsapp" id="whatsappInput" class="form-control @error('whatsapp') is-invalid @enderror" value="{{ old('whatsapp', $lead->whatsapp) }}">
                                        @error('whatsapp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div id="whatsappExtra">
                                        @foreach(old('whatsapp_extra', $lead->whatsapp_extra ?? []) as $i => $extra)
                                        <div class="input-group mb-1">
                                            <span class="input-group-text"><i class="bi bi-whatsapp text-success"></i></span>
                                            <input type="text" name="whatsapp_extra[]" class="form-control @error('whatsapp_extra.'.$i) is-invalid @enderror" value="{{ $extra }}" placeholder="+91 99999 99999">
                                            <button type="button" class="btn btn-outline-danger" onclick="this.closest('.input-group').remove()"><i class="bi bi-trash"></i></button>
                                            @error('whatsapp_extra.'.$i) <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-success mt-1" onclick="addWhatsapp()">
                                        <i class="bi bi-plus-lg me-1"></i>Add More Number
                                    </button>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email Address(es)</label>
                                    <div class="input-group mb-1">
                                        <span class="input-group-text"><i class="bi bi-envelope text-primary"></i></span>
                                        <input type="email" name="email" class="form-control" value="{{ old('email', $lead->email) }}" placeholder="email@example.com">
                                    </div>
                                    <div id="emailExtra">
                                        @foreach(old('email_extra', $lead->email_extra ?? []) as $extra)
                                        <div class="input-group mb-1">
                                            <span class="input-group-text"><i class="bi bi-envelope text-primary"></i></span>
                                            <input type="email" name="email_extra[]" class="form-control" value="{{ $extra }}" placeholder="email@example.com">
                                            <button type="button" class="btn btn-outline-danger" onclick="this.closest('.input-group').remove()"><i class="bi bi-trash"></i></button>
                                        </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-primary mt-1" onclick="addEmail()">
                                        <i class="bi bi-plus-lg me-1"></i>Add More Email
                                    </button>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Verified Importer</label>
                                    <div class="d-flex gap-4 mt-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="is_verified_importer" value="1" {{ old('is_verified_importer', $lead->is_verified_importer ? '1' : '0') == '1' ? 'checked' : '' }}>
                                            <label class="form-check-label">Yes</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="is_verified_importer" value="0" {{ old('is_verified_importer', $lead->is_verified_importer ? '1' : '0') == '0' ? 'checked' : '' }}>
                                            <label class="form-check-label">No</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="card">
                        <div class="card-header"><i class="bi bi-info-circle me-2 text-success"></i>Lead Information</div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Lead Source</label>
                                    <select name="lead_source_id" class="form-select select2">
                                        <option value="">Select Source</option>
                                        @foreach($sources as $s)
                                        <option value="{{ $s->id }}" {{ old('lead_source_id', $lead->lead_source_id) == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Lead Status</label>
                                    <select name="lead_status_id" class="form-select select2">
                                        <option value="">Select Status</option>
                                        @foreach($statuses as $s)
                                        <option value="{{ $s->id }}" {{ old('lead_status_id', $lead->lead_status_id) == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Product Categories</label>
                                    @php $selectedCategoryIds = old('product_category_ids', $lead->productCategories->pluck('id')->toArray()); @endphp
                                    <select name="product_category_ids[]" class="form-select select2" multiple>
                                        @foreach($productCategories as $c)
                                        <option value="{{ $c->id }}" {{ in_array($c->id, $selectedCategoryIds) ? 'selected' : '' }}>{{ $c->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="form-text">Hold Ctrl / Cmd to select multiple.</div>
                                </div>
                                @if($canSetOrderStatus)
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Order Status</label>
                                    <select name="order_status_id" class="form-select select2">
                                        <option value="">Select Order Status</option>
                                        @foreach($orderStatuses as $o)
                                        <option value="{{ $o->id }}" {{ old('order_status_id', $lead->order_status_id) == $o->id ? 'selected' : '' }}>{{ $o->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @else
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Order Status</label>
                                    <div class="form-control bg-light text-muted" style="cursor:default">
                                        {{ optional($lead->orderStatus)->name ?? '—' }}
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="card">
                        <div class="card-header"><i class="bi bi-calendar2-check me-2 text-warning"></i>Follow-Up & Assignment</div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Follow-Up Date</label>
                                    <input type="date" name="follow_up_date" class="form-control" value="{{ old('follow_up_date', $lead->follow_up_date ? $lead->follow_up_date->format('Y-m-d') : '') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Attachment</label>
                                    @if($lead->attachment)
                                    <div class="mb-2 d-flex align-items-center gap-2">
                                        <a href="{{ asset('uploads/lead-attachments/' . $lead->attachment) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-paperclip me-1"></i>View Current File
                                        </a>
                                        <span class="text-muted small">{{ $lead->attachment }}</span>
                                    </div>
                                    @endif
                                    <input type="file" name="attachment" class="form-control @error('attachment') is-invalid @enderror"
                                        accept=".jpg,.jpeg,.png,.pdf">
                                    <div class="form-text">JPG, PNG or PDF — max 2 MB{{ $lead->attachment ? '. Upload new to replace current.' : '' }}</div>
                                    @error('attachment') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Assign To</label>
                                    @if($canAssign)
                                    <select name="assigned_to" class="form-select select2">
                                        <option value="">Select User</option>
                                        @foreach($users as $u)
                                        <option value="{{ $u->id }}" {{ old('assigned_to', $lead->assigned_to) == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                                        @endforeach
                                    </select>
                                    @else
                                    <div class="form-control bg-light text-muted" style="cursor:default">
                                        <i class="bi bi-person-check me-1 text-success"></i>{{ optional($lead->assignedUser)->name ?? auth()->user()->name }}
                                    </div>
                                    @endif
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Notes / Remarks</label>
                                    <textarea name="notes" class="form-control" rows="3">{{ old('notes', $lead->notes) }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-warning px-4"><i class="bi bi-check-lg me-2"></i>Update Lead</button>
                    <a href="{{ route('leads.show', $lead) }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(function () {
    $('#countrySelect').on('change', function () {
        var phoneCode = $(this).find(':selected').data('phone-code');
        var $wa = $('#whatsappInput');
        var current = $wa.val().trim();
        if (phoneCode && (!current || /^\+\d+\s*$/.test(current))) {
            $wa.val(phoneCode + ' ');
        }
    });
});

function addWhatsapp() {
    var div = document.createElement('div');
    div.className = 'input-group mb-1';
    div.innerHTML = '<span class="input-group-text"><i class="bi bi-whatsapp text-success"></i></span>'
        + '<input type="text" name="whatsapp_extra[]" class="form-control" placeholder="+91 99999 99999">'
        + '<button type="button" class="btn btn-outline-danger" onclick="this.closest(\'.input-group\').remove()"><i class="bi bi-trash"></i></button>';
    document.getElementById('whatsappExtra').appendChild(div);
    div.querySelector('input').focus();
}

function addEmail() {
    var div = document.createElement('div');
    div.className = 'input-group mb-1';
    div.innerHTML = '<span class="input-group-text"><i class="bi bi-envelope text-primary"></i></span>'
        + '<input type="email" name="email_extra[]" class="form-control" placeholder="email@example.com">'
        + '<button type="button" class="btn btn-outline-danger" onclick="this.closest(\'.input-group\').remove()"><i class="bi bi-trash"></i></button>';
    document.getElementById('emailExtra').appendChild(div);
    div.querySelector('input').focus();
}
</script>
@endsection
