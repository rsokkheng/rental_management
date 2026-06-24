<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    public function index(Request $request)
    {
        $query = Tenant::withCount('contracts');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }

        $tenants = $query->latest()->paginate(12)->withQueryString();

        return view('tenants.index', compact('tenants'));
    }

    public function create()
    {
        return view('tenants.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                    => 'required|string|max:255',
            'email'                   => 'nullable|email|unique:tenants',
            'phone'                   => 'required|string|max:20',
            'id_number'               => 'nullable|string|unique:tenants',
            'address'                 => 'nullable|string',
            'date_of_birth'           => 'nullable|date',
            'gender'                  => 'nullable|in:male,female,other',
            'emergency_contact_name'  => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'occupation'              => 'nullable|string|max:255',
            'notes'                   => 'nullable|string',
        ]);

        Tenant::create($validated);

        return redirect()->route('tenants.index')->with('success', 'Tenant created successfully.');
    }

    public function show(Tenant $tenant)
    {
        $tenant->load(['contracts.room', 'maintenanceRequests.room']);
        return view('tenants.show', compact('tenant'));
    }

    public function edit(Tenant $tenant)
    {
        return view('tenants.edit', compact('tenant'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $validated = $request->validate([
            'name'                    => 'required|string|max:255',
            'email'                   => 'nullable|email|unique:tenants,email,' . $tenant->id,
            'phone'                   => 'required|string|max:20',
            'id_number'               => 'nullable|string|unique:tenants,id_number,' . $tenant->id,
            'address'                 => 'nullable|string',
            'date_of_birth'           => 'nullable|date',
            'gender'                  => 'nullable|in:male,female,other',
            'emergency_contact_name'  => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'occupation'              => 'nullable|string|max:255',
            'notes'                   => 'nullable|string',
        ]);

        $tenant->update($validated);

        return redirect()->route('tenants.index')->with('success', 'Tenant updated successfully.');
    }

    public function destroy(Tenant $tenant)
    {
        if ($tenant->contracts()->where('status', 'active')->exists()) {
            return back()->with('error', 'Cannot delete a tenant with an active contract.');
        }

        $tenant->deactivate();

        return redirect()->route('tenants.index')->with('success', 'Tenant deleted successfully.');
    }
}
