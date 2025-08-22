<?php

namespace App\Policies;

use App\Models\ContactMeta;
use App\Models\User;
use App\Services\CurrentOrganization;

class ContactMetaPolicy
{
    /**
     * Determine whether the user can view any meta fields.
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
     * Determine whether the user can view the meta field.
     */
    public function view(User $user, ContactMeta $meta): bool
    {
        $currentOrg = app(CurrentOrganization::class)->get();

        if (! $currentOrg || $meta->contact->organization_id !== $currentOrg->id) {
            return false;
        }

        // Check if user belongs to current organization
        if (! $user->organizations()->where('organization_id', $currentOrg->id)->exists()) {
            return false;
        }

        return $user->hasPermissionTo('view_contacts');
    }

    /**
     * Determine whether the user can create meta fields.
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

        // Only admins can create custom fields
        $userOrg = $user->organizations()
            ->where('organization_id', $currentOrg->id)
            ->first();

        return $userOrg && $userOrg->pivot->role === 'Admin';
    }

    /**
     * Determine whether the user can update the meta field.
     */
    public function update(User $user, ContactMeta $meta): bool
    {
        return $this->create($user);
    }

    /**
     * Determine whether the user can delete the meta field.
     */
    public function delete(User $user, ContactMeta $meta): bool
    {
        return $this->create($user);
    }
}
