<?php

namespace App\Services;

use App\Constants\AppConstants;
use App\Models\Organization;
use Illuminate\Support\Facades\Session;

class CurrentOrganization
{
    private const SESSION_KEY = AppConstants::SESSION_CURRENT_ORGANIZATION;

    public function get(): ?Organization
    {
        $organizationId = Session::get(self::SESSION_KEY);

        if ($organizationId) {
            $user = auth()->user();
            if ($user) {
                // Get organization with pivot data for the current user
                $org = $user->organizations()
                    ->where('organization_id', $organizationId)
                    ->first();
                
                return $org;
            }
        }

        // Fallback to user's first organization
        $user = auth()->user();
        if ($user) {
            $firstOrg = $user->organizations()->first();
            if ($firstOrg) {
                $this->setById($firstOrg->id);

                return $firstOrg;
            }
        }

        return null;
    }

    public function set(Organization $organization): void
    {
        Session::put(self::SESSION_KEY, $organization->id);
    }

    public function setById(int $organizationId): void
    {
        Session::put(self::SESSION_KEY, $organizationId);
    }

    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    public function getId(): ?int
    {
        $org = $this->get();

        return $org ? $org->id : null;
    }
}
