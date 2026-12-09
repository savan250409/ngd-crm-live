@extends('layouts.app')
@section('title', $lead->company_name)
@section('page-title', 'Lead Detail')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h5 class="fw-bold mb-0"><i class="bi bi-person-lines-fill me-2 text-primary"></i>{{ $lead->company_name }}</h5>
    <div class="d-flex gap-2 flex-wrap">
        @can('edit leads')
        <a href="{{ route('leads.edit', $lead) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil me-1"></i>Edit</a>
        @endcan
        <a href="{{ route('leads.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
    </div>
</div>

<div class="row g-3">
    <!-- Main Info -->
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-building me-2 text-primary"></i>Lead Details</span>
                @if($lead->leadStatus)
                <span class="badge" style="background:{{ $lead->leadStatus->color }}">{{ $lead->leadStatus->name }}</span>
                @endif
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="text-muted small fw-semibold mb-1">Company Name</div>
                        <div class="fw-semibold">{{ $lead->company_name }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small fw-semibold mb-1">Contact Person</div>
                        <div>{{ $lead->contact_person }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small fw-semibold mb-1">Country</div>
                        <div>{{ optional($lead->country)->name ?? '—' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small fw-semibold mb-1">Verified Importer</div>
                        <div>
                            @if($lead->is_verified_importer)
                                <span class="badge bg-success">Yes</span>
                            @else
                                <span class="badge bg-secondary">No</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small fw-semibold mb-1">WhatsApp</div>
                        <div>
                            @if($lead->whatsapp)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $lead->whatsapp) }}" target="_blank" class="text-success d-block">
                                    <i class="bi bi-whatsapp me-1"></i>{{ $lead->whatsapp }}
                                </a>
                            @endif
                            @if($lead->whatsapp_extra)
                                @foreach($lead->whatsapp_extra as $extra)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $extra) }}" target="_blank" class="text-success d-block">
                                    <i class="bi bi-whatsapp me-1"></i>{{ $extra }}
                                </a>
                                @endforeach
                            @endif
                            @if(!$lead->whatsapp && !$lead->whatsapp_extra) — @endif
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small fw-semibold mb-1">Email</div>
                        <div>
                            @if($lead->email)
                                <a href="mailto:{{ $lead->email }}" class="d-block">{{ $lead->email }}</a>
                            @endif
                            @if($lead->email_extra)
                                @foreach($lead->email_extra as $extra)
                                <a href="mailto:{{ $extra }}" class="d-block">{{ $extra }}</a>
                                @endforeach
                            @endif
                            @if(!$lead->email && !$lead->email_extra) — @endif
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small fw-semibold mb-1">Lead Source</div>
                        <div>{{ optional($lead->leadSource)->name ?? '—' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small fw-semibold mb-1">Product Categories</div>
                        <div>
                            @if($lead->productCategories->count())
                                @foreach($lead->productCategories as $pc)
                                <span class="badge bg-info text-dark me-1">{{ $pc->name }}</span>
                                @endforeach
                            @else —
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small fw-semibold mb-1">Order Status</div>
                        <div>
                            @if($lead->orderStatus)
                                <span class="badge" style="background:{{ $lead->orderStatus->color }}">{{ $lead->orderStatus->name }}</span>
                            @else —
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small fw-semibold mb-1">Assigned To</div>
                        <div>{{ optional($lead->assignedUser)->name ?? '—' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small fw-semibold mb-1">Follow-Up Date</div>
                        <div class="{{ $lead->follow_up_date && $lead->follow_up_date->isPast() ? 'text-danger fw-semibold' : '' }}">
                            {{ $lead->follow_up_date ? $lead->follow_up_date->format('d M Y') : '—' }}
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small fw-semibold mb-1">Attachment</div>
                        <div>
                            @if($lead->attachment)
                                @php $ext = strtolower(pathinfo($lead->attachment, PATHINFO_EXTENSION)); @endphp
                                <a href="{{ asset('uploads/lead-attachments/' . $lead->attachment) }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-{{ $ext === 'pdf' ? 'file-earmark-pdf' : 'file-earmark-image' }} me-1"></i>
                                    {{ $ext === 'pdf' ? 'View PDF' : 'View Image' }}
                                </a>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </div>
                    </div>
                    @if($lead->notes)
                    <div class="col-12">
                        <div class="text-muted small fw-semibold mb-1">Notes</div>
                        <div class="p-3 bg-light rounded" style="white-space:pre-wrap">{{ $lead->notes }}</div>
                    </div>
                    @endif
                </div>
            </div>
            <div class="card-footer text-muted small">
                Created by {{ optional($lead->creator)->name ?? 'System' }} &bull; {{ $lead->created_at->format('d M Y, h:i A') }}
            </div>
        </div>

        <!-- Timeline / History -->
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-clock-history me-2 text-info"></i>Activity Timeline</div>
            <div class="card-body">
                @forelse($lead->histories as $h)
                <div class="d-flex gap-3 mb-3">
                    <div class="text-center" style="min-width:36px">
                        <div class="rounded-circle bg-{{ $h->action === 'created' ? 'success' : ($h->action === 'status-change' ? 'primary' : ($h->action === 'deleted' ? 'danger' : 'warning')) }} text-white d-flex align-items-center justify-content-center" style="width:36px;height:36px;font-size:.85rem">
                            <i class="bi bi-{{ $h->action === 'created' ? 'plus' : ($h->action === 'status-change' ? 'arrow-right' : ($h->action === 'follow-up' ? 'calendar2-check' : 'pencil')) }}"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold small">{{ $h->description }}</div>
                        <div class="text-muted" style="font-size:.72rem">
                            {{ optional($h->user)->name ?? 'System' }} &bull; {{ $h->created_at->diffForHumans() }}
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-muted small text-center py-3">No history yet.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Sidebar: Status + Follow-ups -->
    <div class="col-lg-4">
        <!-- Quick Status Change -->
        @can('edit leads')
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center"
                 data-bs-toggle="collapse" data-bs-target="#statusPanel" style="cursor:pointer">
                <span><i class="bi bi-arrow-repeat me-2 text-success"></i>Change Status</span>
                @if($lead->leadStatus)
                <span class="badge" style="background:{{ $lead->leadStatus->color }}">{{ $lead->leadStatus->name }}</span>
                @endif
            </div>
            <div class="collapse show" id="statusPanel">
                <div class="card-body">
                    <div id="statusMsg" class="mb-2"></div>
                    @foreach($statuses as $s)
                    <button onclick="changeStatus({{ $lead->id }}, {{ $s->id }}, '{{ $s->name }}')"
                        class="btn btn-sm mb-1 w-100 text-start {{ $lead->lead_status_id == $s->id ? 'fw-bold' : '' }}"
                        style="background:{{ $lead->lead_status_id == $s->id ? $s->color : '#f8f9fa' }};color:{{ $lead->lead_status_id == $s->id ? '#fff' : '#333' }};border:1px solid {{ $s->color }}">
                        @if($lead->lead_status_id == $s->id)<i class="bi bi-check-circle-fill me-1"></i>@endif{{ $s->name }}
                    </button>
                    @endforeach
                </div>
            </div>
        </div>
        @endcan

        <!-- Add Follow-Up -->
        @can('manage follow-ups')
        <div class="card mb-3 {{ $lead->follow_up_date && $lead->follow_up_date->isPast() && !optional($lead->leadStatus)->is_terminal ? 'border-danger' : '' }}">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="bi bi-calendar-plus me-1 text-warning"></i>
                <span>Record Follow-Up</span>
                @if($lead->follow_up_date && $lead->follow_up_date->isPast() && !optional($lead->leadStatus)->is_terminal)
                <span class="badge bg-danger ms-auto" style="font-size:.7rem"><i class="bi bi-exclamation-triangle-fill me-1"></i>Overdue</span>
                @endif
            </div>
            <div class="card-body">
                @if($errors->any())
                <div class="alert alert-danger py-2 px-3 mb-2 small">
                    <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
                @endif
                <form action="{{ route('leads.follow-up', $lead) }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Lead Status <span class="text-danger">*</span></label>
                        <select id="fuStatusSelect" name="lead_status_id" class="form-select form-select-sm" required>
                            <option value="">— Select Status —</option>
                            @foreach($statuses as $s)
                            <option value="{{ $s->id }}"
                                data-terminal="{{ $s->is_terminal ? '1' : '0' }}"
                                {{ old('lead_status_id', $lead->lead_status_id) == $s->id ? 'selected' : '' }}>
                                {{ $s->name }}@if($s->is_terminal) (Closes Lead)@endif
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">
                            Follow-Up Notes <span class="text-danger">*</span>
                        </label>
                        <textarea name="notes" id="fuNotes" class="form-control form-control-sm" rows="3"
                            placeholder="What was discussed, outcome, next steps..." required>{{ old('notes') }}</textarea>
                    </div>
                    <div id="fuDateField" class="mb-2">
                        <label class="form-label small fw-semibold">
                            Next Follow-Up Date <span id="fuDateRequired" class="text-danger">*</span>
                            <span id="fuDateOptional" class="text-muted" style="display:none">(optional for closed leads)</span>
                        </label>
                        <input type="date" name="follow_up_date" id="fuDateInput" class="form-control form-control-sm"
                            required value="{{ old('follow_up_date', date('Y-m-d')) }}">
                    </div>
                    <button type="submit" class="btn btn-sm btn-warning w-100">
                        <i class="bi bi-check2-circle me-1"></i>Save Follow-Up &amp; Update Status
                    </button>
                </form>
            </div>
        </div>
        @endcan

        <!-- Follow-Up History -->
        @if($lead->followUps->count())
        <div class="card">
            <div class="card-header"><i class="bi bi-list-check me-2 text-info"></i>Follow-Up History</div>
            <div class="list-group list-group-flush">
                @foreach($lead->followUps as $fu)
                <div class="list-group-item border-0 py-2">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="small fw-semibold">{{ $fu->follow_up_date->format('d M Y') }}</div>
                            @if($fu->notes) <div class="text-muted" style="font-size:.75rem">{{ $fu->notes }}</div> @endif
                        </div>
                        <div>
                            @if($fu->is_done)
                                <span class="badge bg-success" style="font-size:.65rem">Done</span>
                            @else
                                <span class="badge bg-warning text-dark" style="font-size:.65rem">Pending</span>
                            @endif
                        </div>
                    </div>
                    <div class="text-muted" style="font-size:.7rem">by {{ optional($fu->user)->name }}</div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
function changeStatus(leadId, statusId, statusName) {
    $.ajax({
        url: '/leads/' + leadId + '/status',
        type: 'POST',
        data: { _token: '{{ csrf_token() }}', lead_status_id: statusId },
        success: function(resp) {
            if (resp.success) {
                $('#statusMsg').html('<div class="alert alert-success py-1 px-2 small"><i class="bi bi-check-circle me-1"></i>Status updated to <b>' + statusName + '</b>. <a href="" class="alert-link">Refresh</a> to see changes.</div>');
                location.reload();
            }
        }
    });
}

// Toggle follow-up date required based on terminal status selection
(function () {
    var select    = document.getElementById('fuStatusSelect');
    var dateInput = document.getElementById('fuDateInput');
    var reqMark   = document.getElementById('fuDateRequired');
    var optNote   = document.getElementById('fuDateOptional');

    if (!select) return;

    function applyTerminal() {
        var opt        = select.options[select.selectedIndex];
        var isTerminal = opt && opt.getAttribute('data-terminal') === '1';
        if (isTerminal) {
            dateInput.removeAttribute('required');
            reqMark.style.display  = 'none';
            optNote.style.display  = 'inline';
        } else {
            dateInput.setAttribute('required', 'required');
            reqMark.style.display  = 'inline';
            optNote.style.display  = 'none';
        }
    }

    select.addEventListener('change', applyTerminal);
    applyTerminal(); // run on load for pre-selected value
})();
</script>
@endsection
