<?php

namespace App\Policies;

use App\Models\Contact;
use App\Models\User;
use App\Services\CurrentOrganization;

class ContactPolicy
{
    /**
     * Determine whether the user can view any contacts.
     */
    public function viewAny(User $user): bool
    {
        $currentOrg = app(CurrentOrganization::class)->get();

        if (! $currentOrg) {
            return false;
        }

        // Check if user belongs to current organization
        if (! $user->organizations()->where('organization_id', $currentOrg->id)->exists()) {
            return false;
        }

        // Check if user has permission to view contacts
        return $user->hasPermissionTo('view_contacts');
    }

    /**
     * Determine whether the user can view the contact.
     */
    public function view(User $user, Contact $contact): bool
    {
        $currentOrg = app(CurrentOrganization::class)->get();

        if (! $currentOrg || $contact->organization_id !== $currentOrg->id) {
            return false;
        }

        // Check if user belongs to current organization
        if (! $user->organizations()->where('organization_id', $currentOrg->id)->exists()) {
            return false;
        }

        return $user->hasPermissionTo('view_contacts');
    }

    /**
     * Determine whether the user can create contacts.
     */
    public function create(User $user): bool
    {
        $currentOrg = app(CurrentOrganization::class)->get();

        if (! $currentOrg) {
            return false;
        }

        // Check if user belongs to current organization
        if (! $user->organizations()->where('organization_id', $currentOrg->id)->exists()) {
            return false;
        }

        return $user->hasPermissionTo('manage_contacts');
    }

    /**
     * Determine whether the user can update the contact.
     */
    public function update(User $user, Contact $contact): bool
    {
        $currentOrg = app(CurrentOrganization::class)->get();

        if (! $currentOrg || $contact->organization_id !== $currentOrg->id) {
            return false;
        }

        // Check if user belongs to current organization
        if (! $user->organizations()->where('organization_id', $currentOrg->id)->exists()) {
            return false;
        }

        return $user->hasPermissionTo('manage_contacts');
    }

    /**
     * Determine whether the user can delete the contact.
     */
    public function delete(User $user, Contact $contact): bool
    {
        $currentOrg = app(CurrentOrganization::class)->get();

        if (! $currentOrg || $contact->organization_id !== $currentOrg->id) {
            return false;
        }

        // Check if user belongs to current organization
        if (! $user->organizations()->where('organization_id', $currentOrg->id)->exists()) {
            return false;
        }

        return $user->hasPermissionTo('manage_contacts');
    }

    /**
     * Determine whether the user can restore the contact.
     */
    public function restore(User $user, Contact $contact): bool
    {
        return $this->delete($user, $contact);
    }

    /**
     * Determine whether the user can permanently delete the contact.
     */
    public function forceDelete(User $user, Contact $contact): bool
    {
        return $this->delete($user, $contact);
    }
}
