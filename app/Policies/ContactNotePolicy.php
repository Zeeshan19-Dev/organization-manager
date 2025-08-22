<?php

namespace App\Policies;

use App\Models\ContactNote;
use App\Models\User;
use App\Services\CurrentOrganization;

class ContactNotePolicy
{
    /**
     * Determine whether the user can view any notes.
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

        return $user->hasPermissionTo('view_contacts');
    }

    /**
     * Determine whether the user can view the note.
     */
    public function view(User $user, ContactNote $note): bool
    {
        $currentOrg = app(CurrentOrganization::class)->get();

        if (! $currentOrg || $note->contact->organization_id !== $currentOrg->id) {
            return false;
        }

        // Check if user belongs to current organization
        if (! $user->organizations()->where('organization_id', $currentOrg->id)->exists()) {
            return false;
        }

        return $user->hasPermissionTo('view_contacts');
    }

    /**
     * Determine whether the user can create notes.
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

        return $user->hasPermissionTo('manage_notes');
    }

    /**
     * Determine whether the user can update the note.
     */
    public function update(User $user, ContactNote $note): bool
    {
        $currentOrg = app(CurrentOrganization::class)->get();

        if (! $currentOrg || $note->contact->organization_id !== $currentOrg->id) {
            return false;
        }

        // Check if user belongs to current organization
        if (! $user->organizations()->where('organization_id', $currentOrg->id)->exists()) {
            return false;
        }

        // Users can only edit their own notes, or admins can edit any
        if ($note->user_id === $user->id) {
            return $user->hasPermissionTo('manage_notes');
        }

        // Check if user is admin of this organization
        $userOrg = $user->organizations()
            ->where('organization_id', $currentOrg->id)
            ->first();

        return $userOrg && $userOrg->pivot->role === 'Admin';
    }

    /**
     * Determine whether the user can delete the note.
     */
    public function delete(User $user, ContactNote $note): bool
    {
        return $this->update($user, $note);
    }
}
