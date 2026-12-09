<?php

namespace App\Http\Controllers;

use App\Country;
use App\LeadSource;
use App\LeadStatus;
use App\ProductCategory;
use App\OrderStatus;
use Illuminate\Http\Request;

class MasterController extends Controller
{
    use ActivityLogger;

    public function __construct()
    {
        $this->middleware(['auth', 'active', 'permission:manage masters']);
    }

    // ── Countries ─────────────────────────────────────────────────────────────

    public function countries(Request $request)
    {
        $query = Country::query();
        if ($request->filled('search')) $query->where('name', 'like', '%' . $request->search . '%');
        $countries = $query->orderBy('name')->paginate(20)->appends($request->all());
        return view('masters.countries', compact('countries'));
    }

    public function storeCountry(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255|unique:countries,name', 'code' => 'nullable|string|max:5', 'phone_code' => 'nullable|string|max:10']);
        $country = Country::create(['name' => $request->name, 'code' => $request->code, 'phone_code' => $request->phone_code, 'is_active' => true]);
        $this->logActivity('create', Country::class, $country->id, 'Country: ' . $country->name);
        return redirect()->route('masters.countries')->with('success', 'Country added.');
    }

    public function updateCountry(Request $request, Country $country)
    {
        $request->validate(['name' => 'required|string|max:255|unique:countries,name,' . $country->id, 'phone_code' => 'nullable|string|max:10']);
        $country->update(['name' => $request->name, 'code' => $request->code, 'phone_code' => $request->phone_code, 'is_active' => $request->boolean('is_active')]);
        return redirect()->route('masters.countries')->with('success', 'Country updated.');
    }

    public function destroyCountry(Country $country)
    {
        $country->delete();
        return redirect()->route('masters.countries')->with('success', 'Country deleted.');
    }

    // ── Lead Sources ──────────────────────────────────────────────────────────

    public function leadSources(Request $request)
    {
        $query = LeadSource::query();
        if ($request->filled('search')) $query->where('name', 'like', '%' . $request->search . '%');
        $sources = $query->orderBy('name')->paginate(20)->appends($request->all());
        return view('masters.lead_sources', compact('sources'));
    }

    public function storeLeadSource(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255|unique:lead_sources,name']);
        LeadSource::create(['name' => $request->name, 'is_active' => true]);
        return redirect()->route('masters.lead-sources')->with('success', 'Lead source added.');
    }

    public function updateLeadSource(Request $request, LeadSource $source)
    {
        $request->validate(['name' => 'required|string|max:255|unique:lead_sources,name,' . $source->id]);
        $source->update(['name' => $request->name, 'is_active' => $request->boolean('is_active')]);
        return redirect()->route('masters.lead-sources')->with('success', 'Lead source updated.');
    }

    public function destroyLeadSource(LeadSource $source)
    {
        $source->delete();
        return redirect()->route('masters.lead-sources')->with('success', 'Lead source deleted.');
    }

    // ── Lead Statuses ─────────────────────────────────────────────────────────

    public function leadStatuses(Request $request)
    {
        $statuses = LeadStatus::orderBy('sort_order')->paginate(20);
        return view('masters.lead_statuses', compact('statuses'));
    }

    public function storeLeadStatus(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255|unique:lead_statuses,name']);
        LeadStatus::create([
            'name'        => $request->name,
            'color'       => $request->color ?? '#6c757d',
            'sort_order'  => $request->sort_order ?? 99,
            'is_active'   => true,
            'is_terminal' => $request->boolean('is_terminal'),
        ]);
        return redirect()->route('masters.lead-statuses')->with('success', 'Lead status added.');
    }

    public function updateLeadStatus(Request $request, LeadStatus $status)
    {
        $request->validate(['name' => 'required|string|max:255|unique:lead_statuses,name,' . $status->id]);
        $status->update([
            'name'        => $request->name,
            'color'       => $request->color,
            'sort_order'  => $request->sort_order,
            'is_active'   => $request->boolean('is_active'),
            'is_terminal' => $request->boolean('is_terminal'),
        ]);
        return redirect()->route('masters.lead-statuses')->with('success', 'Lead status updated.');
    }

    public function destroyLeadStatus(LeadStatus $status)
    {
        $status->delete();
        return redirect()->route('masters.lead-statuses')->with('success', 'Lead status deleted.');
    }

    // ── Product Categories ────────────────────────────────────────────────────

    public function productCategories(Request $request)
    {
        $query = ProductCategory::query();
        if ($request->filled('search')) $query->where('name', 'like', '%' . $request->search . '%');
        $categories = $query->orderBy('name')->paginate(20)->appends($request->all());
        return view('masters.product_categories', compact('categories'));
    }

    public function storeProductCategory(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255|unique:product_categories,name']);
        ProductCategory::create(['name' => $request->name, 'description' => $request->description, 'is_active' => true]);
        return redirect()->route('masters.product-categories')->with('success', 'Product category added.');
    }

    public function updateProductCategory(Request $request, ProductCategory $category)
    {
        $request->validate(['name' => 'required|string|max:255|unique:product_categories,name,' . $category->id]);
        $category->update(['name' => $request->name, 'description' => $request->description, 'is_active' => $request->boolean('is_active')]);
        return redirect()->route('masters.product-categories')->with('success', 'Product category updated.');
    }

    public function destroyProductCategory(ProductCategory $category)
    {
        $category->delete();
        return redirect()->route('masters.product-categories')->with('success', 'Product category deleted.');
    }

    // ── Order Statuses ────────────────────────────────────────────────────────

    public function orderStatuses(Request $request)
    {
        $statuses = OrderStatus::orderBy('name')->paginate(20);
        return view('masters.order_statuses', compact('statuses'));
    }

    public function storeOrderStatus(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255|unique:order_statuses,name']);
        OrderStatus::create(['name' => $request->name, 'color' => $request->color ?? '#6c757d', 'is_active' => true]);
        return redirect()->route('masters.order-statuses')->with('success', 'Order status added.');
    }

    public function updateOrderStatus(Request $request, OrderStatus $status)
    {
        $request->validate(['name' => 'required|string|max:255|unique:order_statuses,name,' . $status->id]);
        $status->update(['name' => $request->name, 'color' => $request->color, 'is_active' => $request->boolean('is_active')]);
        return redirect()->route('masters.order-statuses')->with('success', 'Order status updated.');
    }

    public function destroyOrderStatus(OrderStatus $status)
    {
        $status->delete();
        return redirect()->route('masters.order-statuses')->with('success', 'Order status deleted.');
    }

    // ── AJAX search endpoints ─────────────────────────────────────────────────

    public function searchCountries(Request $request)
    {
        $search = $request->q;
        $results = Country::active()
            ->when($search, function ($q) use ($search) {
                $q->where('name', 'like', "%$search%");
            })
            ->orderBy('name')->limit(30)
            ->get(['id', 'name as text']);
        return response()->json(['results' => $results]);
    }

    public function searchLeadSources(Request $request)
    {
        $search = $request->q;
        $results = LeadSource::active()
            ->when($search, function ($q) use ($search) {
                $q->where('name', 'like', "%$search%");
            })
            ->orderBy('name')->limit(30)
            ->get(['id', 'name as text']);
        return response()->json(['results' => $results]);
    }
}
