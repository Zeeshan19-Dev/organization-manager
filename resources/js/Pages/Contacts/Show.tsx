import React, { useState } from 'react';
import { Head, Link, useForm, router, usePage } from '@inertiajs/react';
import { Button } from '@/Components/ui/button';
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/card';
import { ArrowLeft, Edit, Trash2, Copy, Plus, Edit as EditIcon, X } from 'lucide-react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';

interface ContactNote {
  id: number;
  body: string;
  user: {
    id: number;
    name: string;
  };
  created_at: string;
}

interface ContactMeta {
  id: number;
  key: string;
  value: string;
}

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
  notes: ContactNote[];
  meta: ContactMeta[];
  created_at: string;
  updated_at: string;
}

interface Props {
  contact: Contact;
  currentOrganization?: {
    id: number;
    name: string;
    slug: string;
    pivot?: {
      role: string;
    };
  };
  flash?: {
    duplicateMessage?: string;
    success?: string;
    error?: string;
  };
}

export default function Show({ contact, currentOrganization, flash }: Props) {
  const [showNoteForm, setShowNoteForm] = useState(false);
  const [showMetaForm, setShowMetaForm] = useState(false);
  const [editingNote, setEditingNote] = useState<ContactNote | null>(null);
  
  const { data: noteData, setData: setNoteData, post: postNote, processing: noteProcessing, reset: resetNote } = useForm({
    body: '',
  });

  const { data: metaData, setData: setMetaData, post: postMeta, processing: metaProcessing, reset: resetMeta } = useForm({
    key: '',
    value: '',
  });

  const { delete: destroyNote } = useForm();
  const { delete: destroyMeta } = useForm();
  const { delete: destroyContact } = useForm();

  // Get current user info for role-based UI
  const pageProps = usePage().props as any;
  const currentUser = pageProps.auth?.user;
  
  // Check if current user is admin of current organization
  const isAdmin = currentOrganization && currentUser && 
    currentOrganization.pivot?.role === 'Admin';

  const handleNoteSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (editingNote) {
      // Update existing note
      router.put(route('notes.update', editingNote.id), {
        body: noteData.body,
      }, {
        onSuccess: () => {
          resetNote();
          setShowNoteForm(false);
          setEditingNote(null);
        },
      });
    } else {
      // Create new note
      postNote(route('notes.store', contact.id), {
        onSuccess: () => {
          resetNote();
          setShowNoteForm(false);
        },
      });
    }
  };

  const handleEditNote = (note: ContactNote) => {
    setEditingNote(note);
    setNoteData({ body: note.body });
    setShowNoteForm(true);
  };

  const handleCancelEdit = () => {
    setEditingNote(null);
    resetNote();
    setShowNoteForm(false);
  };

  const handleMetaSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    postMeta(route('meta.store', contact.id), {
      onSuccess: () => {
        resetMeta();
        setShowMetaForm(false);
      },
    });
  };

  const handleDeleteNote = (noteId: number) => {
    if (confirm('Are you sure you want to delete this note?')) {
      destroyNote(route('notes.destroy', noteId));
    }
  };

  const handleDeleteMeta = (metaId: number) => {
    if (confirm('Are you sure you want to delete this custom field?')) {
      destroyMeta(route('meta.destroy', metaId));
    }
  };

  const handleDelete = (contactId: number) => {
    if (confirm('Are you sure you want to delete this contact? This action cannot be undone.')) {
      destroyContact(route('contacts.destroy', contactId));
    }
  };

  const handleDuplicate = () => {
    router.post(route('contacts.duplicate', contact.id));
  };

  return (
    <AuthenticatedLayout
      header={
        <h2 className="text-xl font-semibold leading-tight text-black">
          Contact Details
        </h2>
      }
    >
      <Head title={`${contact.first_name} ${contact.last_name}`} />
      
      <div className="py-12">
        <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
          <div className="px-4 py-6 sm:px-0">
            <div className="mb-6">
              <Link href={route('contacts.index')}>
                <Button variant="ghost" size="sm">
                  <ArrowLeft className="w-4 h-4 mr-2" />
                  Back to Contacts
                </Button>
              </Link>
            </div>

            {/* Duplicate Message */}
            {flash?.duplicateMessage && (
              <div className="mb-6 p-4 bg-gray-100 border border-gray-300 rounded-md">
                <p className="text-black font-medium">{flash.duplicateMessage}</p>
              </div>
            )}

            {/* Success Message */}
            {flash?.success && (
              <div className="mb-6 p-4 bg-green-50 border border-green-300 rounded-md">
                <p className="text-green-800 font-medium">{flash.success}</p>
              </div>
            )}

            {/* Error Message */}
            {flash?.error && (
              <div className="mb-6 p-4 bg-red-50 border border-red-300 rounded-md">
                <p className="text-red-800 font-medium">{flash.error}</p>
              </div>
            )}

            {/* Contact Header */}
            <div className="flex items-center justify-between mb-8">
              <div className="flex items-center space-x-6">
                <div className="w-24 h-24 rounded-full bg-gray-200 flex items-center justify-center overflow-hidden">
                  {contact.avatar_path ? (
                    <img
                      src={`/storage/${contact.avatar_path}`}
                      alt={`${contact.first_name} ${contact.last_name}`}
                      className="w-full h-full object-cover"
                    />
                  ) : (
                    <span className="text-gray-500 text-2xl font-medium">
                      {contact.first_name.charAt(0)}{contact.last_name.charAt(0)}
                    </span>
                  )}
                </div>
                <div>
                  <h1 className="text-4xl font-bold text-black">
                    {contact.first_name} {contact.last_name}
                  </h1>
                  <div className="mt-2 space-y-1">
                    {contact.email && (
                      <p className="text-lg text-gray-600">{contact.email}</p>
                    )}
                    {contact.phone && (
                      <p className="text-lg text-gray-600">📞 {contact.phone}</p>
                    )}
                  </div>
                </div>
              </div>
              
              <div className="flex space-x-3">
                {/* Only show Edit button for Admins */}
                {isAdmin && (
                  <Link href={route('contacts.edit', contact.id)}>
                    <Button variant="outline">
                      <Edit className="w-4 h-4 mr-2" />
                      Edit
                    </Button>
                  </Link>
                )}
                {/* Only show Duplicate button for Admins */}
                {isAdmin && (
                  <Button variant="outline" onClick={handleDuplicate}>
                    <Copy className="w-4 h-4 mr-2" />
                    Duplicate
                  </Button>
                )}
                {/* Only show Delete button for Admins */}
                {isAdmin && (
                  <Button
                    variant="outline"
                    onClick={() => handleDelete(contact.id)}
                    className="text-gray-600 hover:text-gray-700"
                  >
                    <Trash2 className="w-4 h-4 mr-2" />
                    Delete
                  </Button>
                )}
              </div>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
              {/* Contact Information */}
              <div className="lg:col-span-2 space-y-6">
                {/* Basic Info */}
                <Card>
                  <CardHeader>
                    <CardTitle>Contact Information</CardTitle>
                  </CardHeader>
                  <CardContent className="space-y-4">
                    <div className="grid grid-cols-2 gap-4">
                      <div>
                        <Label className="text-sm font-medium text-gray-600">First Name</Label>
                        <p className="mt-1">{contact.first_name}</p>
                      </div>
                      <div>
                        <Label className="text-sm font-medium text-gray-600">Last Name</Label>
                        <p className="mt-1">{contact.last_name}</p>
                      </div>
                    </div>
                    {contact.email && (
                      <div>
                        <Label className="text-sm font-medium text-gray-600">Email</Label>
                        <p className="mt-1">{contact.email}</p>
                      </div>
                    )}
                    {contact.phone && (
                      <div>
                        <Label className="text-sm font-medium text-gray-600">Phone</Label>
                        <p className="mt-1">{contact.phone}</p>
                      </div>
                    )}
                    <div className="grid grid-cols-2 gap-4 text-sm">
                      <div>
                        <span className="font-medium text-gray-500">Created by:</span>
                        <p>{contact.creator?.name || 'Unknown'}</p>
                      </div>
                      <div>
                        <span className="font-medium text-gray-500">Last updated by:</span>
                        <p>{contact.updater?.name || 'Unknown'}</p>
                      </div>
                    </div>
                  </CardContent>
                </Card>

                {/* Notes */}
                <Card>
                  <CardHeader>
                    <div className="flex items-center justify-between">
                      <CardTitle>Notes</CardTitle>
                      <Button
                        variant="outline"
                        size="sm"
                        onClick={() => setShowNoteForm(true)}
                      >
                        <Plus className="w-4 h-4 mr-2" />
                        Add Note
                      </Button>
                    </div>
                  </CardHeader>
                  <CardContent>
                    {showNoteForm && (
                      <div className="mb-6 p-4 border rounded-lg bg-gray-50">
                        <form onSubmit={handleNoteSubmit} className="space-y-4">
                          <div>
                            <Label htmlFor="note-body">
                              {editingNote ? 'Edit Note' : 'Add Note'}
                            </Label>
                            <textarea
                              id="note-body"
                              value={noteData.body}
                              onChange={(e) => setNoteData('body', e.target.value)}
                              className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500"
                              rows={3}
                              placeholder="Enter your note here..."
                              required
                            />
                          </div>
                          <div className="flex space-x-2">
                            <Button type="submit" disabled={noteProcessing}>
                              {noteProcessing 
                                ? (editingNote ? 'Updating...' : 'Adding...') 
                                : (editingNote ? 'Update Note' : 'Add Note')
                              }
                            </Button>
                            <Button
                              type="button"
                              variant="outline"
                              onClick={editingNote ? handleCancelEdit : () => {
                                setShowNoteForm(false);
                                resetNote();
                              }}
                            >
                              {editingNote ? 'Cancel Edit' : 'Cancel'}
                            </Button>
                          </div>
                        </form>
                      </div>
                    )}

                    <div className="space-y-4">
                      {contact.notes.map((note) => (
                        <div key={note.id} className="p-4 border rounded-lg">
                          <div className="flex items-start justify-between">
                            <div className="flex-1">
                              <p className="text-sm text-gray-600">{note.body}</p>
                              <p className="text-xs text-gray-400 mt-1">
                                {note.user?.name || 'Unknown User'} • {new Date(note.created_at).toLocaleDateString()}
                              </p>
                            </div>
                            <Button
                              variant="outline"
                              size="sm"
                              onClick={() => handleEditNote(note)}
                              className="text-blue-600 hover:text-blue-700"
                            >
                              <Edit className="w-4 h-4" />
                            </Button>
                            <Button
                              variant="outline"
                              size="sm"
                              onClick={() => handleDeleteNote(note.id)}
                              className="text-red-600 hover:text-red-700"
                            >
                              <Trash2 className="w-4 h-4" />
                            </Button>
                          </div>
                        </div>
                      ))}
                      
                      {contact.notes.length === 0 && (
                        <p className="text-gray-500 text-center py-8">
                          No notes yet. Add your first note above.
                        </p>
                      )}
                    </div>
                  </CardContent>
                </Card>
              </div>

              {/* Custom Fields */}
              <div className="space-y-6">
                <Card>
                  <CardHeader>
                    <div className="flex items-center justify-between">
                      <CardTitle>Custom Fields</CardTitle>
                      {/* Only show Add Field button for Admins */}
                      {isAdmin && (
                        <Button
                          variant="outline"
                          size="sm"
                          onClick={() => setShowMetaForm(true)}
                          disabled={contact.meta.length >= 5}
                        >
                          <Plus className="w-4 h-4 mr-2" />
                          Add Field
                        </Button>
                      )}
                    </div>
                  </CardHeader>
                  <CardContent>
                    {showMetaForm && (
                      <div className="mb-6 p-4 border rounded-lg bg-gray-50">
                        <form onSubmit={handleMetaSubmit} className="space-y-4">
                          <div>
                            <Label htmlFor="key">Field Name</Label>
                            <Input
                              id="key"
                              type="text"
                              value={metaData.key}
                              onChange={(e) => setMetaData('key', e.target.value)}
                              className="mt-1"
                              placeholder="e.g., Department"
                              required
                            />
                          </div>
                          <div>
                            <Label htmlFor="value">Value</Label>
                            <Input
                              id="value"
                              type="text"
                              value={metaData.value}
                              onChange={(e) => setMetaData('value', e.target.value)}
                              className="mt-1"
                              placeholder="e.g., Engineering"
                              required
                            />
                          </div>
                          <div className="flex space-x-2">
                            <Button type="submit" disabled={metaProcessing}>
                              {metaProcessing ? 'Adding...' : 'Add Field'}
                            </Button>
                            <Button
                              type="button"
                              variant="outline"
                              onClick={() => {
                                setShowMetaForm(false);
                                resetMeta();
                              }}
                            >
                              Cancel
                            </Button>
                          </div>
                        </form>
                      </div>
                    )}

                    <div className="space-y-3">
                      {contact.meta.map((meta) => (
                        <div key={meta.id} className="flex items-center justify-between p-3 border rounded-lg">
                          <div>
                            <p className="font-medium text-sm">{meta.key}</p>
                            <p className="text-sm text-gray-600">{meta.value}</p>
                          </div>
                          {/* Only show delete button for Admins */}
                          {isAdmin && (
                            <Button
                              variant="outline"
                              size="sm"
                              onClick={() => handleDeleteMeta(meta.id)}
                              className="text-gray-600 hover:text-gray-700"
                            >
                              <X className="w-4 h-4" />
                            </Button>
                          )}
                        </div>
                      ))}
                      
                      {contact.meta.length === 0 && (
                        <p className="text-gray-500 text-center py-8">
                          No custom fields yet. Add up to 5 custom fields above.
                        </p>
                      )}
                      
                      {contact.meta.length >= 5 && (
                        <p className="text-xs text-gray-400 text-center">
                          Maximum of 5 custom fields reached.
                        </p>
                      )}
                    </div>
                  </CardContent>
                </Card>
              </div>
            </div>
          </div>
        </div>
      </div>
    </AuthenticatedLayout>
  );
}
