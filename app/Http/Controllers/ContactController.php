<?php

namespace App\Http\Controllers;

use App\Constants\AppConstants;
use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;
use App\Models\Contact;
use App\Services\CurrentOrganization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Re-enable authorization
        $this->authorize('viewAny', Contact::class);

        // Ensure current organization is set for authorization checks
        $currentOrg = app(CurrentOrganization::class)->get();

        // If no current organization, manually set it to user's first organization
        if (! $currentOrg) {
            $user = auth()->user();
            $firstOrg = $user->organizations()->first();
            if ($firstOrg) {
                app(CurrentOrganization::class)->setById($firstOrg->id);
                $currentOrg = $firstOrg;
            }
        }

        $query = Contact::query()
            ->with(['creator', 'updater']);

        // Apply search filter
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Apply sorting
        $sortField = $request->get('sort', 'first_name');
        $sortDirection = $request->get('direction', 'asc');

        // Validate sort field
        $allowedSortFields = ['first_name', 'email', 'created_at'];
        if (! in_array($sortField, $allowedSortFields)) {
            $sortField = 'first_name';
        }

        // Apply sorting
        if ($sortField === 'first_name') {
            $query->orderBy('first_name', $sortDirection)
                ->orderBy('last_name', $sortDirection);
        } else {
            $query->orderBy($sortField, $sortDirection);
        }

        $contacts = $query->paginate(Contact::PAGINATION_PER_PAGE);

        return Inertia::render('Contacts/Index', [
            'contacts' => $contacts,
            'search' => $search,
            'sort' => $sortField,
            'direction' => $sortDirection,
            'currentOrganization' => $currentOrg,
            'flash' => [
                'success' => session('success'),
                'error' => session('error'),
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Re-enable authorization
        $this->authorize('create', Contact::class);

        // Ensure current organization is set for authorization checks
        $currentOrg = app(CurrentOrganization::class)->get();

        // If no current organization, manually set it to user's first organization
        if (! $currentOrg) {
            $user = auth()->user();
            $firstOrg = $user->organizations()->first();
            if ($firstOrg) {
                app(CurrentOrganization::class)->setById($firstOrg->id);
                $currentOrg = $firstOrg;
            }
        }

        return Inertia::render('Contacts/Create', [
            'currentOrganization' => $currentOrg,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreContactRequest $request)
    {
        // Re-enable authorization
        $this->authorize('create', Contact::class);

        $currentOrg = app(CurrentOrganization::class)->get();

        // If no current organization, try to get user's first organization
        if (! $currentOrg) {
            $user = auth()->user();
            $currentOrg = $user->organizations()->first();
            Log::info('Using user first organization as fallback', [
                'org_id' => $currentOrg ? $currentOrg->id : 'null',
            ]);
        }

        // Check for duplicate email (case-insensitive)
        if ($request->email && $currentOrg) {
            $existingContact = Contact::where('organization_id', $currentOrg->id)
                ->whereRaw('LOWER(email) = ?', [strtolower($request->email)])
                ->first();

            if ($existingContact) {
                Log::info('duplicate_contact_blocked', [
                    'org_id' => $currentOrg->id,
                    'email' => $request->email,
                    'user_id' => auth()->id(),
                ]);

                // For Inertia requests, redirect to existing contact with message
                if ($request->header('X-Inertia')) {
                    return redirect()->route('contacts.show', $existingContact->id)
                        ->with('duplicateMessage', 'Duplicate detected. No new contact was created.');
                }

                // For API requests, return exact 422 payload as per requirements
                return response()->json([
                    'code' => 'DUPLICATE_EMAIL',
                    'existing_contact_id' => $existingContact->id,
                ], 422);
            }
        }

        $contact = Contact::create([
            'organization_id' => $currentOrg->id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
        ]);

        // Handle avatar upload
        if ($request->file('avatar')) {
            $path = $request->file('avatar')->store(AppConstants::STORAGE_AVATARS_PATH, AppConstants::STORAGE_DISK_PUBLIC);
            $contact->update(['avatar_path' => $path]);
        }

        return redirect()->route('contacts.show', $contact)
            ->with('success', 'Contact created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Contact $contact)
    {
        // Re-enable authorization
        $this->authorize('view', $contact);

        $contact->load(['notes.user', 'meta', 'creator', 'updater']);

        // Get current organization for role-based UI
        $currentOrg = app(CurrentOrganization::class)->get();

        return Inertia::render('Contacts/Show', [
            'contact' => $contact,
            'currentOrganization' => $currentOrg,
            'flash' => [
                'duplicateMessage' => session('duplicateMessage'),
                'success' => session('success'),
                'error' => session('error'),
            ],
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Contact $contact)
    {
        // Re-enable authorization
        $this->authorize('view', $contact);

        // Get current organization for role-based UI
        $currentOrg = app(CurrentOrganization::class)->get();

        return Inertia::render('Contacts/Edit', [
            'contact' => $contact,
            'currentOrganization' => $currentOrg,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateContactRequest $request, Contact $contact)
    {
        // Re-enable authorization
        $this->authorize('update', $contact);

        // Debug: Log the incoming request data
        \Log::info('Contact update request data', [
            'contact_id' => $contact->id,
            'request_data' => $request->all(),
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'has_avatar' => $request->hasFile('avatar'),
            'remove_avatar' => $request->input('remove_avatar'),
            'avatar_path_before' => $contact->avatar_path,
        ]);

        $currentOrg = app(CurrentOrganization::class)->get();

        // Debug logging
        Log::info('Contact update - current organization', [
            'current_org_id' => $currentOrg ? $currentOrg->id : 'null',
            'contact_org_id' => $contact->organization_id,
            'user_id' => auth()->id(),
        ]);

        // If no current organization, use the contact's organization
        if (! $currentOrg) {
            $currentOrg = $contact->organization;
            Log::info('Using contact organization as fallback', [
                'org_id' => $currentOrg ? $currentOrg->id : 'null',
            ]);
        }

        // Check for duplicate email (case-insensitive) excluding current contact
        if ($request->email && $request->email !== $contact->email && $currentOrg) {
            $existingContact = Contact::where('organization_id', $currentOrg->id)
                ->where('id', '!=', $contact->id)
                ->whereRaw('LOWER(email) = ?', [strtolower($request->email)])
                ->first();

            if ($existingContact) {
                Log::info('duplicate_contact_blocked', [
                    'org_id' => $currentOrg->id,
                    'email' => $request->email,
                    'user_id' => auth()->id(),
                    'existing_contact_id' => $existingContact->id,
                ]);

                // For Inertia requests, redirect to existing contact with message
                if ($request->header('X-Inertia')) {
                    return redirect()->route('contacts.show', $existingContact->id)
                        ->with('duplicateMessage', 'Duplicate detected. No new contact was created.');
                }

                // For API requests, return exact 422 payload as per requirements
                return response()->json([
                    'code' => 'DUPLICATE_EMAIL',
                    'existing_contact_id' => $existingContact->id,
                ], 422);
            }
        }

        $contact->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'updated_by' => auth()->id(),
        ]);

        // Handle avatar upload or removal
        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store(AppConstants::STORAGE_AVATARS_PATH, AppConstants::STORAGE_DISK_PUBLIC);
            $contact->update(['avatar_path' => $path]);
        } elseif ($request->input('remove_avatar')) {
            // Remove existing avatar if requested
            if ($contact->avatar_path) {
                // Delete the file from storage
                \Storage::disk(AppConstants::STORAGE_DISK_PUBLIC)->delete($contact->avatar_path);
                // Clear the avatar_path in database
                $contact->update(['avatar_path' => null]);
                \Log::info('Avatar removed', [
                    'contact_id' => $contact->id,
                    'old_avatar_path' => $contact->avatar_path,
                ]);
            }
        }

        // Log final avatar state
        \Log::info('Avatar handling completed', [
            'contact_id' => $contact->id,
            'final_avatar_path' => $contact->fresh()->avatar_path,
        ]);

        return redirect()->route('contacts.show', $contact)
            ->with('success', 'Contact updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contact $contact)
    {
        // Re-enable authorization
        $this->authorize('delete', $contact);

        $contact->delete();

        return redirect()->route('contacts.index')
            ->with('success', 'Contact deleted successfully.');
    }

    /**
     * Duplicate a contact.
     */
    public function duplicate(Contact $contact)
    {
        // Re-enable authorization
        $this->authorize('create', Contact::class);

        $currentOrg = app(CurrentOrganization::class)->get();

        // If no current organization, use the contact's organization
        if (! $currentOrg) {
            $currentOrg = $contact->organization;
            Log::info('Using contact organization as fallback for duplicate', [
                'org_id' => $currentOrg ? $currentOrg->id : 'null',
            ]);
        }

        $duplicate = Contact::create([
            'organization_id' => $currentOrg->id,
            'first_name' => $contact->first_name,
            'last_name' => $contact->last_name,
            'email' => null, // Email is left null as per requirements
            'phone' => $contact->phone,
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
        ]);

        // Copy meta fields
        foreach ($contact->meta as $meta) {
            $duplicate->meta()->create([
                'key' => $meta->key,
                'value' => $meta->value,
            ]);
        }

        return redirect()->route('contacts.show', $duplicate)
            ->with('success', 'Contact duplicated successfully.');
    }
}
