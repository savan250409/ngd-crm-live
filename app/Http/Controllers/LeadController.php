<?php

namespace App\Http\Controllers;

use App\Lead;
use App\LeadHistory;
use App\FollowUp;
use App\Country;
use App\LeadSource;
use App\LeadStatus;
use App\ProductCategory;
use App\OrderStatus;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class LeadController extends Controller
{
    use ActivityLogger;

    public function __construct()
    {
        $this->middleware(['auth', 'active']);
        $this->middleware('permission:view leads')->only(['index', 'show']);
        $this->middleware('permission:add leads')->only(['create', 'store']);
        $this->middleware('permission:edit leads')->only(['edit', 'update']);
        $this->middleware('permission:delete leads')->only(['destroy']);
        $this->middleware('permission:export leads')->only(['export']);
        $this->middleware('permission:import leads')->only(['importView', 'import']);
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Lead::with(['country', 'leadStatus', 'leadSource', 'assignedUser', 'productCategories', 'orderStatus']);

        if (!$user->hasRole('Super Admin') && !$user->hasRole('Sales Manager')) {
            $query->where('assigned_to', $user->id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('company_name', 'like', "%$search%")
                  ->orWhere('contact_person', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('whatsapp', 'like', "%$search%");
            });
        }

        if ($request->filled('country_id'))          $query->where('country_id', $request->country_id);
        if ($request->filled('lead_source_id'))      $query->where('lead_source_id', $request->lead_source_id);
        if ($request->filled('lead_status_id'))      $query->where('lead_status_id', $request->lead_status_id);
        if ($request->filled('product_category_id')) {
            $query->whereHas('productCategories', function ($q) use ($request) {
                $q->where('product_categories.id', $request->product_category_id);
            });
        }
        if ($request->filled('order_status_id'))     $query->where('order_status_id', $request->order_status_id);
        if ($request->filled('assigned_to'))         $query->where('assigned_to', $request->assigned_to);
        if ($request->filled('is_verified_importer')) $query->where('is_verified_importer', $request->is_verified_importer);
        if ($request->filled('date_from'))           $query->whereDate('created_at', '>=', $request->date_from);
        if ($request->filled('date_to'))             $query->whereDate('created_at', '<=', $request->date_to);
        if ($request->filled('follow_up_date'))      $query->whereDate('follow_up_date', $request->follow_up_date);

        if ($request->filled('overdue')) {
            $query->whereDate('follow_up_date', '<', now()->toDateString())
                  ->whereHas('leadStatus', function ($q) { $q->where('is_terminal', false); });
        }

        $leads = $query->orderByDesc('created_at')->paginate(20)->appends($request->all());

        $countries         = Country::active()->orderBy('name')->get();
        $sources           = LeadSource::active()->orderBy('name')->get();
        $statuses          = LeadStatus::active()->get();
        $productCategories = ProductCategory::active()->orderBy('name')->get();
        $orderStatuses     = OrderStatus::active()->orderBy('name')->get();
        $canSeeAllUsers    = $user->hasRole('Super Admin') || $user->hasRole('Sales Manager');
        $users             = $canSeeAllUsers
                             ? User::where('is_active', true)->orderBy('name')->get()
                             : collect();

        return view('leads.index', compact(
            'leads', 'countries', 'sources', 'statuses',
            'productCategories', 'orderStatuses', 'users', 'canSeeAllUsers'
        ));
    }

    public function create()
    {
        $countries         = Country::active()->orderBy('name')->get();
        $sources           = LeadSource::active()->orderBy('name')->get();
        $statuses          = LeadStatus::active()->get();
        $productCategories = ProductCategory::active()->orderBy('name')->get();
        $orderStatuses     = OrderStatus::active()->orderBy('name')->get();
        $canAssign         = Auth::user()->can('assign leads');
        $canSetOrderStatus = Auth::user()->can('set order status');
        $users             = $canAssign ? User::where('is_active', true)->orderBy('name')->get() : collect();

        return view('leads.create', compact(
            'countries', 'sources', 'statuses', 'productCategories', 'orderStatuses',
            'users', 'canAssign', 'canSetOrderStatus'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_name'     => 'required|string|max:255',
            'contact_person'   => 'required|string|max:255',
            'country_id'       => 'required|exists:countries,id',
            'lead_status_id'   => 'required|exists:lead_statuses,id',
            'lead_source_id'   => 'required|exists:lead_sources,id',
            'is_verified_importer' => 'required|boolean',
            'follow_up_date'   => 'required|date',
            'email'            => 'nullable|email|max:255',
            'email_extra.*'    => 'nullable|email|max:255',
            'whatsapp'         => ['nullable', 'string', 'max:20',
                Rule::unique('leads', 'whatsapp')->whereNotNull('whatsapp')->whereNull('deleted_at'),
                function ($attr, $val, $fail) {
                    if ($val && Lead::whereJsonContains('whatsapp_extra', $val)->whereNull('deleted_at')->exists()) {
                        $fail('This WhatsApp number is already registered in the database.');
                    }
                }],
            'whatsapp_extra.*' => ['nullable', 'string', 'max:20',
                function ($attr, $val, $fail) {
                    if (!$val) return;
                    if (Lead::where('whatsapp', $val)->whereNotNull('whatsapp')->whereNull('deleted_at')->exists()) {
                        $fail('The number ' . $val . ' is already registered in the database.');
                    }
                    if (Lead::whereJsonContains('whatsapp_extra', $val)->whereNull('deleted_at')->exists()) {
                        $fail('The number ' . $val . ' is already registered in the database.');
                    }
                }],
            'attachment'       => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $data = $request->except(['product_category_ids', '_token', 'attachment', 'whatsapp_extra', 'email_extra']);
        $data['created_by'] = Auth::id();
        $data['is_verified_importer'] = $request->boolean('is_verified_importer');
        $waExtras = array_values(array_filter(array_map('trim', $request->input('whatsapp_extra', [])), fn($v) => $v !== ''));
        $data['whatsapp_extra'] = count($waExtras) ? $waExtras : null;
        $emExtras = array_values(array_filter(array_map('trim', $request->input('email_extra', [])), fn($v) => $v !== ''));
        $data['email_extra'] = count($emExtras) ? $emExtras : null;

        if (!Auth::user()->can('assign leads')) {
            $data['assigned_to'] = Auth::id();
        }
        if (!Auth::user()->can('set order status')) {
            unset($data['order_status_id']);
        }

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('uploads/lead-attachments'), $filename);
            $data['attachment'] = $filename;
        }

        $lead = Lead::create($data);
        $lead->productCategories()->sync($request->input('product_category_ids', []));

        LeadHistory::create([
            'lead_id'     => $lead->id,
            'user_id'     => Auth::id(),
            'action'      => 'created',
            'description' => 'Lead created by ' . Auth::user()->name,
        ]);

        $this->logActivity('create', Lead::class, $lead->id, 'Lead created: ' . $lead->company_name);

        return redirect()->route('leads.show', $lead)->with('success', 'Lead created successfully.');
    }

    public function show(Lead $lead)
    {
        $lead->load(['country', 'leadStatus', 'leadSource', 'productCategories',
                     'orderStatus', 'assignedUser', 'creator', 'histories.user', 'followUps.user']);

        $statuses = LeadStatus::active()->get();

        return view('leads.show', compact('lead', 'statuses'));
    }

    public function edit(Lead $lead)
    {
        $countries         = Country::active()->orderBy('name')->get();
        $sources           = LeadSource::active()->orderBy('name')->get();
        $statuses          = LeadStatus::active()->get();
        $productCategories = ProductCategory::active()->orderBy('name')->get();
        $orderStatuses     = OrderStatus::active()->orderBy('name')->get();
        $canAssign         = Auth::user()->can('assign leads');
        $canSetOrderStatus = Auth::user()->can('set order status');
        $users             = $canAssign ? User::where('is_active', true)->orderBy('name')->get() : collect();

        return view('leads.edit', compact(
            'lead', 'countries', 'sources', 'statuses', 'productCategories', 'orderStatuses',
            'users', 'canAssign', 'canSetOrderStatus'
        ));
    }

    public function update(Request $request, Lead $lead)
    {
        $request->validate([
            'company_name'     => 'required|string|max:255',
            'contact_person'   => 'required|string|max:255',
            'email'            => 'nullable|email|max:255',
            'email_extra.*'    => 'nullable|email|max:255',
            'whatsapp'         => ['nullable', 'string', 'max:20',
                Rule::unique('leads', 'whatsapp')->whereNotNull('whatsapp')->whereNull('deleted_at')->ignore($lead->id),
                function ($attr, $val, $fail) use ($lead) {
                    if ($val && Lead::whereJsonContains('whatsapp_extra', $val)->whereNull('deleted_at')->where('id', '!=', $lead->id)->exists()) {
                        $fail('This WhatsApp number is already registered in the database.');
                    }
                }],
            'whatsapp_extra.*' => ['nullable', 'string', 'max:20',
                function ($attr, $val, $fail) use ($lead) {
                    if (!$val) return;
                    if (Lead::where('whatsapp', $val)->whereNotNull('whatsapp')->whereNull('deleted_at')->where('id', '!=', $lead->id)->exists()) {
                        $fail('The number ' . $val . ' is already registered in the database.');
                    }
                    if (Lead::whereJsonContains('whatsapp_extra', $val)->whereNull('deleted_at')->where('id', '!=', $lead->id)->exists()) {
                        $fail('The number ' . $val . ' is already registered in the database.');
                    }
                }],
            'attachment'       => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $oldStatus = $lead->lead_status_id;
        $data = $request->except(['product_category_ids', '_token', '_method', 'attachment', 'whatsapp_extra', 'email_extra']);
        $data['is_verified_importer'] = $request->boolean('is_verified_importer');
        $waExtras = array_values(array_filter(array_map('trim', $request->input('whatsapp_extra', [])), fn($v) => $v !== ''));
        $data['whatsapp_extra'] = count($waExtras) ? $waExtras : null;
        $emExtras = array_values(array_filter(array_map('trim', $request->input('email_extra', [])), fn($v) => $v !== ''));
        $data['email_extra'] = count($emExtras) ? $emExtras : null;

        if (!Auth::user()->can('assign leads')) {
            unset($data['assigned_to']);
        }
        if (!Auth::user()->can('set order status')) {
            unset($data['order_status_id']);
        }

        if ($request->hasFile('attachment')) {
            // Delete old file if exists
            if ($lead->attachment) {
                $oldPath = public_path('uploads/lead-attachments/' . $lead->attachment);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            $file = $request->file('attachment');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('uploads/lead-attachments'), $filename);
            $data['attachment'] = $filename;
        }

        $lead->update($data);
        $lead->productCategories()->sync($request->input('product_category_ids', []));

        $description = 'Lead updated by ' . Auth::user()->name;
        if ($oldStatus !== $lead->lead_status_id) {
            $oldName = optional(LeadStatus::find($oldStatus))->name ?? 'None';
            $newName = optional($lead->leadStatus)->name ?? 'None';
            $description = "Status changed from '$oldName' to '$newName'";
        }

        LeadHistory::create([
            'lead_id'     => $lead->id,
            'user_id'     => Auth::id(),
            'action'      => 'updated',
            'old_value'   => $oldStatus,
            'new_value'   => $lead->lead_status_id,
            'description' => $description,
        ]);

        $this->logActivity('update', Lead::class, $lead->id, 'Lead updated: ' . $lead->company_name);

        return redirect()->route('leads.show', $lead)->with('success', 'Lead updated successfully.');
    }

    public function destroy(Lead $lead)
    {
        if ($lead->attachment) {
            $path = public_path('uploads/lead-attachments/' . $lead->attachment);
            if (file_exists($path)) {
                unlink($path);
            }
        }
        $lead->delete();
        $this->logActivity('delete', Lead::class, $lead->id, 'Lead deleted: ' . $lead->company_name);

        return redirect()->route('leads.index')->with('success', 'Lead deleted successfully.');
    }

    public function export(Request $request)
    {
        $this->middleware('permission:export leads');
        $user = Auth::user();
        $query = Lead::with(['country', 'leadStatus', 'leadSource', 'productCategories', 'orderStatus', 'assignedUser']);

        if (!$user->hasRole('Super Admin') && !$user->hasRole('Sales Manager')) {
            $query->where('assigned_to', $user->id);
        }

        $this->applyFilters($query, $request);
        $leads = $query->orderByDesc('created_at')->get();

        $filename = 'leads_' . date('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($leads) {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'ID', 'Company Name', 'Country', 'Contact Person', 'WhatsApp', 'Email',
                'Verified Importer', 'Lead Source', 'Lead Status', 'Product Category',
                'Order Status', 'Follow Up Date', 'Assigned To',
                'Notes', 'Created At',
            ]);
            foreach ($leads as $lead) {
                fputcsv($file, [
                    $lead->id,
                    $lead->company_name,
                    optional($lead->country)->name,
                    $lead->contact_person,
                    $lead->whatsapp,
                    $lead->email,
                    $lead->is_verified_importer ? 'Yes' : 'No',
                    optional($lead->leadSource)->name,
                    optional($lead->leadStatus)->name,
                    $lead->productCategories->pluck('name')->join(', '),
                    optional($lead->orderStatus)->name,
                    $lead->follow_up_date ? $lead->follow_up_date->format('d/m/Y') : '',
                    optional($lead->assignedUser)->name,
                    $lead->notes,
                    $lead->created_at->format('d/m/Y H:i'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function importView()
    {
        return view('leads.import');
    }

    public function import(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:csv,txt']);

        $file = $request->file('file');
        $handle = fopen($file->getPathname(), 'r');
        $header = fgetcsv($handle);
        $imported = 0;
        $errors = [];

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < 3) continue;

            $country = !empty($row[1]) ? \App\Country::where('name', 'like', '%' . trim($row[1]) . '%')->first() : null;
            $source  = !empty($row[6]) ? \App\LeadSource::where('name', 'like', '%' . trim($row[6]) . '%')->first() : null;
            $status  = !empty($row[7]) ? \App\LeadStatus::where('name', 'like', '%' . trim($row[7]) . '%')->first() : null;

            Lead::create([
                'company_name'   => trim($row[0] ?? ''),
                'country_id'     => optional($country)->id,
                'contact_person' => trim($row[2] ?? ''),
                'whatsapp'       => trim($row[3] ?? ''),
                'email'          => trim($row[4] ?? ''),
                'notes'          => trim($row[5] ?? ''),
                'lead_source_id' => optional($source)->id,
                'lead_status_id' => optional($status)->id,
                'created_by'     => Auth::id(),
                'assigned_to'    => Auth::id(),
            ]);
            $imported++;
        }
        fclose($handle);

        return redirect()->route('leads.index')->with('success', "$imported leads imported successfully.");
    }

    public function addFollowUp(Request $request, Lead $lead)
    {
        // Validate status and notes first
        $request->validate([
            'lead_status_id' => 'required|exists:lead_statuses,id',
            'notes'          => 'required|string|max:2000',
        ]);

        // follow_up_date is required only for non-terminal statuses
        $selectedStatus = LeadStatus::find($request->lead_status_id);
        $isTerminal     = $selectedStatus && $selectedStatus->is_terminal;
        $request->validate([
            'follow_up_date' => $isTerminal ? 'nullable|date' : 'required|date',
        ]);

        $oldStatusId   = $lead->lead_status_id;
        $oldStatusName = optional($lead->leadStatus)->name ?? 'None';

        FollowUp::create([
            'lead_id'        => $lead->id,
            'user_id'        => Auth::id(),
            'follow_up_date' => $request->follow_up_date ?? now()->toDateString(),
            'notes'          => $request->notes,
            'is_done'        => $isTerminal,
        ]);

        // Update lead; observer will clear dates + close follow-ups if terminal
        $lead->update([
            'lead_status_id' => $request->lead_status_id,
            'follow_up_date' => $request->follow_up_date,
        ]);

        $newStatusName = optional($selectedStatus)->name ?? 'None';

        $desc = 'Follow-up on ' . $request->follow_up_date;
        if ($request->notes) {
            $desc .= ': ' . $request->notes;
        }
        if ($oldStatusId != $request->lead_status_id) {
            $desc .= " | Status: $oldStatusName → $newStatusName";
        }

        LeadHistory::create([
            'lead_id'     => $lead->id,
            'user_id'     => Auth::id(),
            'action'      => 'follow-up',
            'old_value'   => $oldStatusId,
            'new_value'   => $request->lead_status_id,
            'description' => $desc,
        ]);

        $this->logActivity('follow-up', Lead::class, $lead->id, 'Follow-up added: ' . $lead->company_name);

        return redirect()->route('leads.show', $lead)->with('success', 'Follow-up recorded and status updated.');
    }

    public function bulkAssign(Request $request)
    {
        if (!Auth::user()->can('assign leads')) abort(403);

        $request->validate([
            'lead_ids'    => 'required|array|min:1',
            'lead_ids.*'  => 'integer|exists:leads,id',
            'assigned_to' => 'required|integer|exists:users,id',
        ]);

        $user = User::findOrFail($request->assigned_to);

        Lead::whereIn('id', $request->lead_ids)->update([
            'assigned_to' => $request->assigned_to,
        ]);

        foreach ($request->lead_ids as $leadId) {
            LeadHistory::create([
                'lead_id'     => $leadId,
                'user_id'     => Auth::id(),
                'action'      => 'updated',
                'description' => 'Bulk assigned to ' . $user->name . ' by ' . Auth::user()->name,
            ]);
        }

        return redirect()->back()->with('success', count($request->lead_ids) . ' lead(s) assigned to ' . $user->name . '.');
    }

    public function updateStatus(Request $request, Lead $lead)
    {
        $request->validate(['lead_status_id' => 'required|exists:lead_statuses,id']);

        $oldStatus = optional($lead->leadStatus)->name ?? 'None';
        $lead->update(['lead_status_id' => $request->lead_status_id]);
        $newStatus = optional($lead->fresh()->leadStatus)->name ?? 'None';

        LeadHistory::create([
            'lead_id'     => $lead->id,
            'user_id'     => Auth::id(),
            'action'      => 'status-change',
            'old_value'   => $oldStatus,
            'new_value'   => $newStatus,
            'description' => "Status changed from '$oldStatus' to '$newStatus'",
        ]);

        return response()->json(['success' => true, 'message' => 'Status updated.']);
    }

    private function applyFilters($query, $request)
    {
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('company_name', 'like', "%$s%")
                  ->orWhere('contact_person', 'like', "%$s%")
                  ->orWhere('email', 'like', "%$s%");
            });
        }
        if ($request->filled('country_id'))          $query->where('country_id', $request->country_id);
        if ($request->filled('lead_status_id'))      $query->where('lead_status_id', $request->lead_status_id);
        if ($request->filled('lead_source_id'))      $query->where('lead_source_id', $request->lead_source_id);
    }
}
