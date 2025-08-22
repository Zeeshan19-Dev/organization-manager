{{-- Helper functions for using gates in Blade templates --}}

@php
/**
 * Check if user can perform an action using gates
 */
function can($gate, $resource = null) {
    if (auth()->guest()) {
        return false;
    }
    
    return Gate::allows($gate, $resource);
}

/**
 * Check if user is admin of current organization
 */
function isOrgAdmin() {
    return can('is-org-admin');
}

/**
 * Check if user is member of current organization
 */
function isOrgMember() {
    return can('is-org-member');
}

/**
 * Check if user can manage current organization
 */
function canManageOrg() {
    return can('manage-current-org');
}

/**
 * Check if user owns a resource
 */
function ownsResource($resource) {
    return can('owns-resource', $resource);
}

/**
 * Check if user created a resource
 */
function createdResource($resource) {
    return can('created-resource', $resource);
}
@endphp

{{-- Example usage in Blade templates:
    
    @if(can('is-org-admin'))
        <button>Admin Only Action</button>
    @endif
    
    @if(can('manage-current-org'))
        <button>Manage Organization</button>
    @endif
    
    @if(ownsResource($note))
        <button>Edit My Note</button>
    @endif
    
--}}
