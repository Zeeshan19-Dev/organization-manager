import React, { useState } from 'react';
import { Head, useForm, router, usePage, Link } from '@inertiajs/react';
import { Button } from '@/Components/ui/button';
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/card';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { ArrowLeft, Plus, Edit, Trash2, ArrowRight } from 'lucide-react';
import { CardDescription } from '@/Components/ui/card';

interface Organization {
  id: number;
  name: string;
  slug: string;
  owner: {
    id: number;
    name: string;
  };
  pivot: {
    role: string;
  };
}

interface Props {
  organizations: Organization[];
  currentOrganization?: Organization;
  success?: string;
  error?: string;
}

export default function Index({ organizations, currentOrganization, success, error }: Props) {
  const [showCreateForm, setShowCreateForm] = useState(false);
  
  const { data, setData, post, processing, errors, reset } = useForm({
    name: '',
  });

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    post(route('organizations.store'), {
      onSuccess: () => {
        setShowCreateForm(false);
        reset();
      },
    });
  };

  const handleSwitch = (organizationId: number) => {
    // Use Inertia's post method instead of window.location.href for POST routes
    router.post(route('organizations.switch', organizationId));
  };

  const handleDelete = (organizationId: number) => {
    if (confirm(`Are you sure you want to delete "${organizations.find(org => org.id === organizationId)?.name}"? This will permanently delete the organization and all its contacts, notes, and custom fields.`)) {
      router.delete(route('organizations.destroy', organizationId));
    }
  };

  const safeOrganizations = organizations || [];
  const safeCurrentOrganization = currentOrganization;
  const safeSuccess = success;
  const safeError = error;
  
  // Get current user ID from page props
  const pageProps = usePage().props as any;
  const currentUserId = pageProps.auth?.user?.id;
  

  return (
    <AuthenticatedLayout
      header={
        <h2 className="text-xl font-semibold leading-tight text-black">
          Organizations
        </h2>
      }
    >
      <Head title="Organizations" />
      
      <div className="py-12">
        <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
          <div className="px-4 py-6 sm:px-0">
            <div className="mb-6">
              <Link href={route('dashboard')}>
                <Button variant="ghost" size="sm">
                  <ArrowLeft className="w-4 h-4 mr-2" />
                  Back to Dashboard
                </Button>
              </Link>
            </div>

            {/* Create Organization Button - Only for users who can create */}
            <div className="flex justify-between items-center mb-6">
                <h1 className="text-3xl font-bold text-black">Organizations</h1>
                {/* Only show Create button for users who are admins of at least one organization */}
                {safeCurrentOrganization && safeCurrentOrganization.pivot?.role === 'Admin' && (
                    <Button onClick={() => setShowCreateForm(true)}>
                        <Plus className="w-4 h-4 mr-2" />
                        New Organization
                    </Button>
                )}
            </div>

            {/* Success/Error Messages */}
            {safeSuccess && (
                <div className="mb-4 p-4 bg-gray-100 border border-gray-300 rounded-md">
                    <p className="text-black">{safeSuccess}</p>
                </div>
            )}
            {safeError && (
                <div className="mb-4 p-4 bg-gray-100 border border-gray-300 rounded-md">
                    <p className="text-black">{safeError}</p>
                </div>
            )}

            {/* Create Organization Form */}
            {showCreateForm && (
                <Card className="mb-6">
                    <CardHeader>
                        <CardTitle>Create New Organization</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <form onSubmit={handleSubmit} className="space-y-4">
                            <div>
                                <Label htmlFor="name">Organization Name</Label>
                                <Input
                                    id="name"
                                    type="text"
                                    value={data.name}
                                    onChange={(e) => setData('name', e.target.value)}
                                    className="mt-1"
                                    placeholder="Enter organization name"
                                    required
                                />
                                {errors.name && (
                                    <p className="text-gray-600 text-sm mt-1">{errors.name}</p>
                                )}
                            </div>
                            <div className="flex space-x-2">
                                <Button type="submit" disabled={processing}>
                                    {processing ? 'Creating...' : 'Create Organization'}
                                </Button>
                                <Button
                                    type="button"
                                    variant="outline"
                                    onClick={() => {
                                        setShowCreateForm(false);
                                        reset();
                                    }}
                                >
                                    Cancel
                                </Button>
                            </div>
                        </form>
                    </CardContent>
                </Card>
            )}

            {/* Current Organization */}
            {safeCurrentOrganization && (
              <div className="mb-8 p-6 bg-gray-50 border border-gray-200 rounded-lg">
                <h3 className="text-lg font-semibold">{safeCurrentOrganization.name}</h3>
                <p className="text-gray-600">Role: {safeCurrentOrganization.pivot.role}</p>
                <p className="text-sm text-gray-500 mt-2">
                  This is your currently active organization. All contacts and notes will be scoped to this organization.
                </p>
                <div className="flex justify-end mt-4">
                  <Link href={route('contacts.index')}>
                    <Button variant="outline" size="sm">
                      View Contacts
                      <ArrowRight className="ml-2 h-4 w-4" />
                    </Button>
                  </Link>
                </div>
              </div>
            )}

            {/* Organizations List */}
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              {safeOrganizations.map((org) => (
                <Card key={org.id} className="relative">
                  <CardHeader>
                    <CardTitle className="flex items-center justify-between">
                      <span className="truncate">{org.name}</span>
                      {org.id === safeCurrentOrganization?.id && (
                        <span className="text-xs bg-black text-white px-2 py-1 rounded-full">
                          Current
                        </span>
                      )}
                    </CardTitle>
                    <CardDescription>
                      Role: {org.pivot.role}
                    </CardDescription>
                  </CardHeader>
                  <CardContent>
                    <div className="space-y-3">
                      <div className="flex space-x-2">
                        <Button
                          variant="outline"
                          size="sm"
                          onClick={() => handleSwitch(org.id)}
                          disabled={org.id === safeCurrentOrganization?.id}
                          className="flex-1"
                        >
                          {org.id === safeCurrentOrganization?.id ? 'Current' : 'Switch To'}
                        </Button>
                        {/* Only show Edit button for Admins */}
                        {org.pivot.role === 'Admin' && (
                          <Link href={route('organizations.edit', org.id)}>
                            <Button variant="outline" size="sm">
                              <Edit className="w-4 h-4" />
                            </Button>
                          </Link>
                        )}
                      </div>
                      {org.pivot.role === 'Admin' && (
                        <Button
                          variant="outline"
                          size="sm"
                          onClick={() => handleDelete(org.id)}
                          className="text-gray-600 hover:text-gray-700 border-gray-300 hover:border-gray-400"
                        >
                          <Trash2 className="w-4 h-4 mr-2" />
                          Delete
                        </Button>
                      )}
                    </div>
                  </CardContent>
                </Card>
              ))}
            </div>

            {safeOrganizations.length === 0 && (
              <Card>
                <CardContent className="text-center py-12">
                  <p className="text-gray-500">No organizations found.</p>
                  <p className="text-gray-400 text-sm mt-2">
                    Create your first organization to get started.
                  </p>
                </CardContent>
              </Card>
            )}
          </div>
        </div>
      </div>
    </AuthenticatedLayout>
  );
}
