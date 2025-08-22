import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, usePage } from '@inertiajs/react';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Components/ui/card';
import { Button } from '@/Components/ui/button';
import { Building2, Users, Plus, ArrowRight } from 'lucide-react';

export default function Dashboard() {
    // Get current user and organization info for role-based UI
    const pageProps = usePage().props as any;
    const currentUser = pageProps.auth?.user;
    const currentOrganization = pageProps.currentOrganization;
    
    // Check if current user is admin of current organization
    const isAdmin = currentOrganization && currentUser && 
        currentOrganization.pivot?.role === 'Admin';

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-semibold leading-tight text-black">
                    Dashboard
                </h2>
            }
        >
            <Head title="Dashboard" />

            <div className="py-12">
                <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
                    <div className="mb-8">
                        <h3 className="text-lg font-medium text-black mb-4">
                            Welcome to Multi-Organization Contacts Manager
                        </h3>
                        <p className="text-gray-600">
                            Manage organizations, contacts, and notes with full data isolation between organizations.
                        </p>
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {/* Organizations Management */}
                        <Card>
                            <CardHeader>
                                <CardTitle className="flex items-center gap-2">
                                    <Building2 className="h-5 w-5" />
                                    Organizations
                                </CardTitle>
                                <CardDescription>
                                    {isAdmin 
                                        ? 'Create and manage multiple organizations. Switch between them to access different contact databases.'
                                        : 'View and switch between organizations you belong to.'
                                    }
                                </CardDescription>
                            </CardHeader>
                            <CardContent className="space-y-4">
                                <div className="flex items-center justify-between">
                                    <span className="text-sm text-gray-600">
                                        {isAdmin 
                                            ? 'Manage organizations and switch between them'
                                            : 'Switch between your organizations'
                                        }
                                    </span>
                                    <Link href={route('organizations.index')}>
                                        <Button variant="outline" size="sm">
                                            {isAdmin ? 'Manage Organizations' : 'View Organizations'}
                                            <ArrowRight className="ml-2 h-4 w-4" />
                                        </Button>
                                    </Link>
                                </div>
                            </CardContent>
                        </Card>

                        {/* Contacts Management */}
                        <Card>
                            <CardHeader>
                                <CardTitle className="flex items-center gap-2">
                                    <Users className="h-5 w-5" />
                                    Contacts
                                </CardTitle>
                                <CardDescription>
                                    {isAdmin 
                                        ? 'Manage contacts within current organization. Add notes, custom fields, and avatars.'
                                        : 'View contacts and manage your own notes within the current organization.'
                                    }
                                </CardDescription>
                            </CardHeader>
                            <CardContent className="space-y-4">
                                <div className="flex items-center justify-between">
                                    <span className="text-sm text-gray-600">
                                        {isAdmin 
                                            ? 'View, create, and manage your contacts'
                                            : 'View contacts and manage your notes'
                                        }
                                    </span>
                                    <div className="flex gap-2">
                                        <Link href={route('contacts.index')}>
                                            <Button variant="outline" size="sm">
                                                View Contacts
                                                <ArrowRight className="ml-2 h-4 w-4" />
                                            </Button>
                                        </Link>
                                        {/* Only show New Contact button for Admins */}
                                        {isAdmin && (
                                            <Link href={route('contacts.create')}>
                                                <Button size="sm">
                                                    <Plus className="mr-2 h-4 w-4" />
                                                    New Contact
                                                </Button>
                                            </Link>
                                        )}
                                    </div>
                                </div>
                            </CardContent>
                        </Card>
                    </div>

                    {/* Quick Actions */}
                    <div className="mt-8">
                        <h4 className="text-md font-medium text-black mb-4">Quick Actions</h4>
                        <div className="flex flex-wrap gap-3">
                            <Link href={route('organizations.index')}>
                                <Button variant="outline">
                                    <Building2 className="mr-2 h-4 w-4" />
                                    Switch Organization
                                </Button>
                            </Link>
                            {/* Only show Add New Contact button for Admins */}
                            {isAdmin && (
                                <Link href={route('contacts.create')}>
                                    <Button variant="outline">
                                        <Plus className="mr-2 h-4 w-4" />
                                        Add New Contact
                                    </Button>
                                </Link>
                            )}
                            <Link href={route('contacts.index')}>
                                <Button variant="outline">
                                    <Users className="mr-2 h-4 w-4" />
                                    Browse Contacts
                                </Button>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
