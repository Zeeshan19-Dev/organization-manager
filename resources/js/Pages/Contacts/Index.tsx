import React, { useState } from 'react';
import { Head, Link, useForm, router } from '@inertiajs/react';
import { Button } from '@/Components/ui/button';
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/card';
import { ArrowLeft, Edit, Trash2, Copy, Plus, Search, Eye, SortAsc, SortDesc } from 'lucide-react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { usePage } from '@inertiajs/react';

interface Contact {
  id: number;
  first_name: string;
  last_name: string;
  email: string | null;
  phone: string | null;
  avatar_path: string | null;
  creator: {
    id: number;
    name: string;
  };
  updater: {
    id: number;
    name: string;
  };
  created_at: string;
}

interface Props {
  contacts: {
    data: Contact[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
  };
  search?: string;
  sort?: string;
  direction?: string;
  currentOrganization?: {
    id: number;
    name: string;
    slug: string;
    pivot?: {
      role: string;
    };
  };
  flash?: {
    success?: string;
    error?: string;
  };
}

export default function Index({ contacts, search, sort, direction, currentOrganization, flash }: Props) {
  const [showSearch, setShowSearch] = useState(false);
  const [searchTerm, setSearchTerm] = useState(search || '');
  
  // Get current user info for role-based UI
  const pageProps = usePage().props as any;
  const currentUser = pageProps.auth?.user;
  
  // Check if current user is admin of current organization
  const isAdmin = currentOrganization && currentUser && 
    currentOrganization.pivot?.role === 'Admin';
  const [sortField, setSortField] = useState<'name' | 'email' | 'created_at'>(
    sort === 'first_name' ? 'name' : sort as 'name' | 'email' | 'created_at'
  );
  const [sortDirection, setSortDirection] = useState<'asc' | 'desc'>(
    direction as 'asc' | 'desc'
  );
  
  const { delete: destroy } = useForm();

  const handleSearch = (e: React.FormEvent) => {
    e.preventDefault();
    router.visit(route('contacts.index', { search: searchTerm }));
  };

  const handleDelete = (contactId: number) => {
    if (confirm('Are you sure you want to delete this contact?')) {
      destroy(route('contacts.destroy', contactId));
    }
  };

  const handleDuplicate = (contactId: number) => {
    router.post(route('contacts.duplicate', contactId));
  };

  const handleSort = (field: 'name' | 'email' | 'created_at') => {
    if (sortField === field) {
      setSortDirection(sortDirection === 'asc' ? 'desc' : 'asc');
    } else {
      setSortField(field);
      setSortDirection('asc');
    }
    
    // Map frontend field names to backend field names
    const backendField = field === 'name' ? 'first_name' : field;
    const newDirection = sortField === field ? (sortDirection === 'asc' ? 'desc' : 'asc') : 'asc';
    
    // Navigate with sort parameters
    router.visit(route('contacts.index', { 
      search: searchTerm || undefined,
      sort: backendField,
      direction: newDirection
    }));
  };

  const getSortIcon = (field: 'name' | 'email' | 'created_at') => {
    if (sortField !== field) return null;
    return sortDirection === 'asc' ? <SortAsc className="w-4 h-4" /> : <SortDesc className="w-4 h-4" />;
  };

  return (
    <AuthenticatedLayout
      header={
        <h2 className="text-xl font-semibold leading-tight text-black">
          Contacts
        </h2>
      }
    >
      <Head title="Contacts" />
      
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

            <div className="flex items-center justify-between mb-8">
              <h1 className="text-3xl font-bold text-black">Contacts</h1>
              {/* Only show Create button for Admins */}
              {isAdmin && (
                  <Link href={route('contacts.create')}>
                      <Button>
                          <Plus className="w-4 h-4 mr-2" />
                          New Contact
                      </Button>
                  </Link>
              )}
            </div>

            {/* Flash Messages */}
            {flash?.success && (
              <div className="mb-6 p-4 bg-green-50 border border-green-300 rounded-md">
                <p className="text-green-800 font-medium">{flash.success}</p>
              </div>
            )}
            {flash?.error && (
              <div className="mb-6 p-4 bg-red-50 border border-red-300 rounded-md">
                <p className="text-red-800 font-medium">{flash.error}</p>
              </div>
            )}

            {/* Search and Sort */}
            <div className="mb-6">
              <form onSubmit={handleSearch} className="flex gap-4 items-end">
                <div className="flex-1">
                  <Label htmlFor="search">Search</Label>
                  <Input
                    id="search"
                    type="text"
                    value={searchTerm}
                    onChange={(e) => setSearchTerm(e.target.value)}
                    placeholder="Search by name or email..."
                    className="mt-1"
                  />
                </div>
                <Button type="submit" variant="outline">
                  <Search className="w-4 h-4 mr-2" />
                  Search
                </Button>
              </form>
            </div>

            {/* Sort Controls */}
            <div className="mb-6 flex gap-2">
              <Button
                variant="outline"
                size="sm"
                onClick={() => handleSort('name')}
                className="flex items-center space-x-1 hover:text-gray-700 transition-colors"
              >
                <span>Name</span>
                {getSortIcon('name')}
              </Button>
              <Button
                variant="outline"
                size="sm"
                onClick={() => handleSort('email')}
                className="flex items-center space-x-1 hover:text-gray-700 transition-colors"
              >
                <span>Email</span>
                {getSortIcon('email')}
              </Button>
              <Button
                variant="outline"
                size="sm"
                onClick={() => handleSort('created_at')}
                className="flex items-center space-x-1 hover:text-gray-700 transition-colors"
              >
                <span>Created</span>
                {getSortIcon('created_at')}
              </Button>
            </div>

            {/* Contacts Table */}
            <Card>
              <CardContent className="p-0">
                <table className="w-full">
                  <thead>
                    <tr className="border-b border-gray-200">
                      <th className="text-left py-3 px-4 font-medium text-black">Contact</th>
                      <th className="text-left py-3 px-4 font-medium text-black">
                        <Button
                          variant="ghost"
                          size="sm"
                          onClick={() => handleSort('email')}
                          className="flex items-center space-x-1 hover:text-gray-700 transition-colors"
                        >
                          <span>Email</span>
                          {getSortIcon('email')}
                        </Button>
                      </th>
                      <th className="text-left py-3 px-4 font-medium text-black">Phone</th>
                      <th className="text-left py-3 px-4 font-medium text-black">
                        <Button
                          variant="ghost"
                          size="sm"
                          onClick={() => handleSort('created_at')}
                          className="flex items-center space-x-1 hover:text-gray-700 transition-colors"
                        >
                          <span>Created</span>
                          {getSortIcon('created_at')}
                        </Button>
                      </th>
                      <th className="text-left py-3 px-4 font-medium text-black">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    {contacts.data.map((contact) => (
                      <tr key={contact.id} className="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                        <td className="py-3 px-4">
                          <div className="flex items-center space-x-3">
                            <div className="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center overflow-hidden flex-shrink-0">
                              {contact.avatar_path ? (
                                <img
                                  src={`/storage/${contact.avatar_path}`}
                                  alt={`${contact.first_name} ${contact.last_name}`}
                                  className="w-full h-full object-cover"
                                />
                              ) : (
                                <span className="text-gray-500 font-medium text-sm">
                                  {contact.first_name.charAt(0)}{contact.last_name.charAt(0)}
                                </span>
                              )}
                            </div>
                            <div>
                              <div className="font-medium text-black">
                                {contact.first_name} {contact.last_name}
                              </div>
                              <div className="text-sm text-gray-500">
                                Created by {contact.creator.name}
                              </div>
                            </div>
                          </div>
                        </td>
                        <td className="py-3 px-4">
                          {contact.email ? (
                            <span className="text-black">{contact.email}</span>
                          ) : (
                            <span className="text-gray-400 italic">No email</span>
                          )}
                        </td>
                        <td className="py-3 px-4">
                          {contact.phone ? (
                            <span className="text-black">{contact.phone}</span>
                          ) : (
                            <span className="text-gray-400 italic">No phone</span>
                          )}
                        </td>
                        <td className="py-3 px-4">
                          <span className="text-sm text-gray-500">
                            {new Date(contact.created_at).toLocaleDateString()}
                          </span>
                        </td>
                        <td className="py-3 px-4">
                            <div className="flex space-x-2">
                                <Link href={route('contacts.show', contact.id)}>
                                    <Button variant="ghost" size="sm">
                                        <Eye className="w-4 h-4" />
                                    </Button>
                                </Link>
                                {/* Only show Edit button for Admins */}
                                {isAdmin && (
                                    <Link href={route('contacts.edit', contact.id)}>
                                        <Button variant="ghost" size="sm">
                                            <Edit className="w-4 h-4" />
                                        </Button>
                                    </Link>
                                )}
                                {/* Only show Duplicate button for Admins */}
                                {isAdmin && (
                                    <Button
                                        variant="ghost"
                                        size="sm"
                                        onClick={() => handleDuplicate(contact.id)}
                                    >
                                        <Copy className="w-4 h-4" />
                                    </Button>
                                )}
                                {/* Only show Delete button for Admins */}
                                {isAdmin && (
                                    <Button
                                        variant="ghost"
                                        size="sm"
                                        onClick={() => handleDelete(contact.id)}
                                        className="text-gray-600 hover:text-gray-700"
                                    >
                                        <Trash2 className="w-4 h-4" />
                                    </Button>
                                )}
                            </div>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>

                {contacts.data.length === 0 && (
                  <div className="text-center py-12">
                    <p className="text-gray-500">No contacts found.</p>
                    <p className="text-gray-400 text-sm mt-2">
                      {search ? 'Try adjusting your search terms.' : 'Create your first contact to get started.'}
                    </p>
                  </div>
                )}
              </CardContent>
            </Card>

            {/* Pagination */}
            {contacts.last_page > 1 && (
              <div className="mt-6 flex justify-center">
                <div className="flex space-x-2">
                  {contacts.current_page > 1 && (
                    <Link
                      href={route('contacts.index', {
                        page: contacts.current_page - 1,
                        search: search || undefined,
                        sort,
                        direction,
                      })}
                    >
                      <Button variant="outline" size="sm">
                        Previous
                      </Button>
                    </Link>
                  )}
                  
                  {contacts.current_page < contacts.last_page && (
                    <Link
                      href={route('contacts.index', {
                        page: contacts.current_page + 1,
                        search: search || undefined,
                        sort,
                        direction,
                      })}
                    >
                      <Button variant="outline" size="sm">
                        Next
                      </Button>
                    </Link>
                  )}
                </div>
              </div>
            )}
          </div>
        </div>
      </div>
    </AuthenticatedLayout>
  );
}
