<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrganizationRequest;
use App\Models\Organization;
use App\Services\CurrentOrganization;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OrganizationController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $organizations = $user->organizations()->with('owner')->get();

        // Get current organization with pivot data for the current user
        $currentOrganization = null;
        $currentOrgService = app(CurrentOrganization::class);
        $currentOrg = $currentOrgService->get();

        if ($currentOrg) {
            // Get the organization with pivot data for the current user
            $currentOrganization = $user->organizations()
                ->where('organization_id', $currentOrg->id)
                ->with('owner')
                ->first();
        }

        // Debug logging
        \Log::info('Organizations index accessed', [
            'user_id' => $user->id,
            'organizations_count' => $organizations->count(),
            'current_org' => $currentOrganization ? $currentOrganization->id : null,
        ]);

        return Inertia::render('Organizations/Index', [
            'organizations' => $organizations,
            'currentOrganization' => $currentOrganization,
            'success' => session('success'),
            'error' => session('error'),
        ]);
    }

    public function store(StoreOrganizationRequest $request)
    {
        $user = auth()->user();

        $organization = Organization::create([
            'name' => $request->name,
            'slug' => \Str::slug($request->name),
            'owner_user_id' => $user->id,
        ]);

        // Add user as admin to the organization
        $organization->users()->attach($user->id, ['role' => 'Admin']);

        // Set as current organization
        app(CurrentOrganization::class)->setById($organization->id);

        return redirect()->route('organizations.index')
            ->with('success', 'Organization created successfully.');
    }

    public function edit(Organization $organization)
    {
        // Check if user can edit this organization
        $this->authorize('update', $organization);

        return Inertia::render('Organizations/Edit', [
            'organization' => $organization,
        ]);
    }

    public function update(Request $request, Organization $organization)
    {
        // Check if user can update this organization
        $this->authorize('update', $organization);

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $organization->update([
            'name' => $request->name,
            'slug' => \Str::slug($request->name),
        ]);

        return redirect()->route('organizations.index')
            ->with('success', 'Organization updated successfully.');
    }

    public function switch(Organization $organization)
    {
        // Re-enable authorization
        $this->authorize('switch', $organization);

        app(CurrentOrganization::class)->setById($organization->id);

        return redirect()->back()->with('success', 'Organization switched successfully.');
    }

    public function destroy(Organization $organization)
    {
        // Check if user can delete this organization
        $this->authorize('delete', $organization);

        // Check if this is the user's only organization
        $user = auth()->user();
        $userOrgCount = $user->organizations()->count();

        if ($userOrgCount <= 1) {
            return redirect()->back()->with('error', 'Cannot delete your only organization. Create another organization first.');
        }

        // Check if this is the current organization
        $currentOrg = app(CurrentOrganization::class)->get();
        if ($currentOrg && $currentOrg->id === $organization->id) {
            // Switch to another organization before deleting
            $otherOrg = $user->organizations()->where('organization_id', '!=', $organization->id)->first();
            if ($otherOrg) {
                app(CurrentOrganization::class)->setById($otherOrg->id);
            }
        }

        // Delete the organization (cascade will handle contacts, notes, meta, etc.)
        $organization->delete();

        return redirect()->route('organizations.index')
            ->with('success', 'Organization deleted successfully.');
    }
}
