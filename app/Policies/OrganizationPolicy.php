<?php

namespace App\Policies;

use App\Models\Organization;
use App\Models\User;

class OrganizationPolicy
{
    /**
     * Determine whether the user can view any organizations.
     */
    public function viewAny(User $user): bool
    {
        // Users can view organizations they belong to
        return true;
    }

    /**
     * Determine whether the user can view the organization.
     */
    public function view(User $user, Organization $organization): bool
    {
        // Users can view organizations they belong to
        return $user->organizations()->where('organization_id', $organization->id)->exists();
    }

    /**
     * Determine whether the user can create organizations.
     */
    public function create(User $user): bool
    {
        // Only users who are already admins of at least one organization can create new organizations
        // This prevents regular members from creating organizations
        return $user->organizations()
            ->where('role', Organization::ROLE_ADMIN)
            ->exists();
    }

    /**
     * Determine whether the user can update the organization.
     */
    public function update(User $user, Organization $organization): bool
    {
        // Only organization owner can update
        return $organization->owner_user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the organization.
     */
    public function delete(User $user, Organization $organization): bool
    {
        // Only organization owner can delete
        return $organization->owner_user_id === $user->id;
    }

    /**
     * Determine whether the user can switch to the organization.
     */
    public function switch(User $user, Organization $organization): bool
    {
        // Users can only switch to organizations they belong to
        return $user->organizations()->where('organization_id', $organization->id)->exists();
    }

    /**
     * Determine whether the user can manage the organization.
     */
    public function manage(User $user, Organization $organization): bool
    {
        // Check if user is admin of this organization
        $userOrg = $user->organizations()
            ->where('organization_id', $organization->id)
            ->first();

        return $userOrg && $userOrg->pivot->role === Organization::ROLE_ADMIN;
    }
}
