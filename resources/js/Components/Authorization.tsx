import React from 'react';
import { usePage } from '@inertiajs/react';

interface AuthorizationProps {
  gate: string;
  resource?: any;
  children: React.ReactNode;
  fallback?: React.ReactNode;
}

export default function Authorization({ 
  gate, 
  resource, 
  children, 
  fallback = null 
}: AuthorizationProps) {
  const { auth } = usePage().props as any;
  
  // This would typically come from your backend via Inertia
  // For now, we'll simulate the authorization check
  const can = (gateName: string, resource?: any) => {
    // In a real app, this would be determined by your backend
    // You could pass authorization data via Inertia props
    switch (gateName) {
      case 'is-org-admin':
        return auth.user?.organizations?.some((org: any) => 
          org.pivot?.role === 'Admin' && org.id === auth.current_organization?.id
        );
      case 'is-org-member':
        return auth.user?.organizations?.some((org: any) => 
          org.id === auth.current_organization?.id
        );
      case 'manage-current-org':
        return auth.user?.organizations?.some((org: any) => 
          (org.pivot?.role === 'Admin' || org.owner_user_id === auth.user.id) && 
          org.id === auth.current_organization?.id
        );
      case 'owns-resource':
        return resource && resource.user_id === auth.user.id;
      case 'created-resource':
        return resource && resource.created_by === auth.user.id;
      default:
        return false;
    }
  };

  if (can(gate, resource)) {
    return <>{children}</>;
  }

  return <>{fallback}</>;
}

// Convenience components for common gates
export function IsOrgAdmin({ children, fallback }: Omit<AuthorizationProps, 'gate'>) {
  return (
    <Authorization gate="is-org-admin" fallback={fallback}>
      {children}
    </Authorization>
  );
}

export function IsOrgMember({ children, fallback }: Omit<AuthorizationProps, 'gate'>) {
  return (
    <Authorization gate="is-org-member" fallback={fallback}>
      {children}
    </Authorization>
  );
}

export function CanManageOrg({ children, fallback }: Omit<AuthorizationProps, 'gate'>) {
  return (
    <Authorization gate="manage-current-org" fallback={fallback}>
      {children}
    </Authorization>
  );
}

export function OwnsResource({ resource, children, fallback }: Omit<AuthorizationProps, 'gate'>) {
  return (
    <Authorization gate="owns-resource" resource={resource} fallback={fallback}>
      {children}
    </Authorization>
  );
}

export function CreatedResource({ resource, children, fallback }: Omit<AuthorizationProps, 'gate'>) {
  return (
    <Authorization gate="created-resource" resource={resource} fallback={fallback}>
      {children}
    </Authorization>
  );
}
