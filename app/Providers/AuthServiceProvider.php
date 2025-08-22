<?php

namespace App\Providers;

use App\Models\Contact;
use App\Models\ContactMeta;
use App\Models\ContactNote;
use App\Models\Organization;
use App\Policies\ContactMetaPolicy;
use App\Policies\ContactNotePolicy;
use App\Policies\ContactPolicy;
use App\Policies\OrganizationPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Organization::class => OrganizationPolicy::class,
        Contact::class => ContactPolicy::class,
        ContactNote::class => ContactNotePolicy::class,
        ContactMeta::class => ContactMetaPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Define useful gates for common authorization patterns
        $this->defineGates();
    }

    /**
     * Define the application's gates.
     */
    protected function defineGates(): void
    {
        // Gate to check if user is admin of current organization
        Gate::define('is-org-admin', function ($user) {
            $currentOrg = app(\App\Services\CurrentOrganization::class)->get();

            if (! $currentOrg) {
                return false;
            }

            $userOrg = $user->organizations()
                ->where('organization_id', $currentOrg->id)
                ->first();

            return $userOrg && $userOrg->pivot->role === Organization::ROLE_ADMIN;
        });

        // Gate to check if user is member of current organization
        Gate::define('is-org-member', function ($user) {
            $currentOrg = app(\App\Services\CurrentOrganization::class)->get();

            if (! $currentOrg) {
                return false;
            }

            return $user->organizations()
                ->where('organization_id', $currentOrg->id)
                ->exists();
        });

        // Gate to check if user can manage current organization
        Gate::define('manage-current-org', function ($user) {
            $currentOrg = app(\App\Services\CurrentOrganization::class)->get();

            if (! $currentOrg) {
                return false;
            }

            // Organization owner can always manage
            if ($currentOrg->owner_user_id === $user->id) {
                return true;
            }

            // Check if user is admin
            $userOrg = $user->organizations()
                ->where('organization_id', $currentOrg->id)
                ->first();

            return $userOrg && $userOrg->pivot->role === Organization::ROLE_ADMIN;
        });

        // Gate to check if user owns a resource
        Gate::define('owns-resource', function ($user, $resource) {
            return $resource->user_id === $user->id;
        });

        // Gate to check if user created a resource
        Gate::define('created-resource', function ($user, $resource) {
            return $resource->created_by === $user->id;
        });
    }
}
