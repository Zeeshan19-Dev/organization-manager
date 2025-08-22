import React, { useState, useEffect } from 'react';
import { Head, useForm, Link, usePage, router } from '@inertiajs/react';
import { Button } from '@/Components/ui/button';
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/card';
import { ArrowLeft, Upload } from 'lucide-react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';

interface Contact {
  id: number;
  first_name: string;
  last_name: string;
  email: string | null;
  phone: string | null;
  avatar_path: string | null;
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
}

export default function Edit({ contact, currentOrganization }: Props) {

  
  const [avatarPreview, setAvatarPreview] = useState<string | null>(
    contact.avatar_path ? `/storage/${contact.avatar_path}` : null
  );
  
  // Track avatar file separately from useForm
  const [avatarFile, setAvatarFile] = useState<File | null>(null);
  // Track if avatar should be removed
  const [removeAvatar, setRemoveAvatar] = useState<boolean>(false);
  
  // Get server-side errors from page props
  const pageProps = usePage().props as any;
  
  // Track errors in local state for debugging
  const [localErrors, setLocalErrors] = useState(pageProps.errors || {});
  

  
  // Update local errors when page props change
  useEffect(() => {
    if (pageProps.errors) {
      setLocalErrors(pageProps.errors);
    }
  }, [pageProps.errors]);
  
  const { data, setData, processing, errors, reset } = useForm({
    first_name: contact.first_name,
    last_name: contact.last_name,
    email: contact.email || '',
    phone: contact.phone || '',
  });
  
  // Debug: Monitor form data changes
  useEffect(() => {
    console.log('Form data changed:', data);
    console.log('Form data keys:', Object.keys(data));
    console.log('Form data values:', Object.values(data));
  }, [data]);
  
  // If the contact prop changes, sync initial values (only when contact changes)
  useEffect(() => {
    console.log('Contact prop changed, syncing form data:', contact);
    setData('first_name', contact.first_name);
    setData('last_name', contact.last_name);
    setData('email', contact.email || '');
    setData('phone', contact.phone || '');
    
    // Debug: Check form data after setting
    setTimeout(() => {
      console.log('Form data after sync:', data);
    }, 100);
  }, [contact]); // Remove setData from dependencies





  const handleAvatarChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (file) {
      console.log('Setting avatar to:', file.name);
      console.log('Current form data before avatar change:', data);
      
      // Set the avatar file in separate state
      setAvatarFile(file);
      // Clear the remove flag since we're adding a new avatar
      setRemoveAvatar(false);
      
      // Note: avatar is now handled separately
      
      // Check if the avatar was set correctly
      setTimeout(() => {
        console.log('Avatar set, current form data after timeout:', data);
        console.log('Avatar in separate state:', avatarFile);
      }, 100);
      
      const reader = new FileReader();
      reader.onload = (e) => {
        setAvatarPreview(e.target?.result as string);
      };
      reader.readAsDataURL(file);
    }
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    
    // Debug: Log what's being submitted
    console.log('Submitting form data:', data);
    console.log('Form data keys:', Object.keys(data));
    console.log('Form data values:', Object.values(data));
    
    // Create FormData for proper multipart form handling
    const formData = new FormData();
    formData.append('_method', 'PUT');
    formData.append('first_name', data.first_name);
    formData.append('last_name', data.last_name);
    formData.append('email', data.email);
    formData.append('phone', data.phone);
    if (avatarFile) {
      formData.append('avatar', avatarFile);
    }
    if (removeAvatar) {
      formData.append('remove_avatar', '1');
    }
    
    console.log('FormData entries:');
    for (let [key, value] of formData.entries()) {
      console.log(`${key}: ${value}`);
    }
    
    // Use router.post with FormData for proper multipart form handling
    router.post(route('contacts.update', contact.id), formData, {
      onSuccess: () => {
        // Success - redirect to show page
        router.visit(route('contacts.show', contact.id));
      },
      onError: (errors) => {
        // Handle duplicate email error specifically
        if (errors.email && errors.email.includes('already exists')) {
          // This will be handled by the backend redirect
          console.log('Duplicate email detected, backend will handle redirect');
        }
        // Clear avatar preview on validation errors
        if (Object.keys(errors).length > 0) {
          setAvatarPreview(null);
        }
      },
      onFinish: () => {
        // Check if we have a duplicate message in the response
        // The backend handles this by redirecting to the existing contact
      }
    });
  };

  return (
    <AuthenticatedLayout
      header={
        <h2 className="text-xl font-semibold leading-tight text-black">
          Edit Contact
        </h2>
      }
    >
      <Head title={`Edit ${contact.first_name} ${contact.last_name}`} />
      
      <div className="py-12">
        <div className="mx-auto max-w-2xl sm:px-6 lg:px-8">
          <div className="px-4 py-6 sm:px-0">
            <div className="mb-6">
              <Link href={route('contacts.show', contact.id)}>
                <Button variant="ghost" size="sm">
                  <ArrowLeft className="w-4 h-4 mr-2" />
                  Back to Contact
                </Button>
              </Link>
            </div>

            <Card>
              <CardHeader>
                <CardTitle>Edit Contact</CardTitle>
              </CardHeader>
              <CardContent>
                <form onSubmit={handleSubmit} className="space-y-6" encType="multipart/form-data">
                  {/* Server Errors Display - Always show if errors exist */}
                  {localErrors && Object.keys(localErrors).length > 0 && (
                    <div className="bg-gray-100 border border-gray-300 rounded-md p-4">
                      <div className="flex">
                        <div className="ml-3">
                          <h3 className="text-sm font-medium text-black">
                            There were errors with your submission
                          </h3>
                          <div className="mt-2 text-sm text-gray-700">
                            <ul className="list-disc pl-5 space-y-1">
                              {Object.entries(localErrors).map(([field, message]) => (
                                <li key={field}><strong>{field}:</strong> {String(message)}</li>
                              ))}
                            </ul>
                          </div>
                        </div>
                      </div>
                    </div>
                  )}
                  
                  {/* Avatar Upload */}
                  <div>
                    <Label htmlFor="avatar">Profile Picture</Label>
                    <div className="mt-2 flex items-center space-x-4">
                      <div className="w-20 h-20 border-2 border-gray-300 border-dashed rounded-full flex items-center justify-center overflow-hidden">
                        {avatarPreview ? (
                          <img
                            src={avatarPreview}
                            alt="Avatar preview"
                            className="w-full h-full rounded-full object-cover"
                          />
                        ) : (
                          <Upload className="w-8 h-8 text-gray-400" />
                        )}
                      </div>
                      <div className="flex-1">
                        <div className="flex items-center space-x-2">
                          <Input
                            id="avatar"
                            type="file"
                            accept="image/*"
                            onChange={handleAvatarChange}
                            className="hidden"
                          />
                          <Button
                            type="button"
                            variant="outline"
                            onClick={() => document.getElementById('avatar')?.click()}
                          >
                            Choose File
                          </Button>
                          {avatarPreview && (
                            <Button
                              type="button"
                              variant="outline"
                              onClick={() => {
                                setAvatarPreview(null);
                                setAvatarFile(null);
                                setRemoveAvatar(true);
                              }}
                              className="text-gray-600 hover:text-gray-700"
                            >
                              Remove
                            </Button>
                          )}
                        </div>
                        {avatarFile && (
                          <p className="text-sm text-gray-500 mt-1">
                            {avatarFile.name}
                          </p>
                        )}
                        <p className="text-xs text-gray-500 mt-1">
                          Supported formats: JPEG, PNG, JPG, GIF. Max size: 2MB.
                        </p>
                        {localErrors?.avatar && (
                          <p className="text-gray-600 text-sm mt-1">{localErrors.avatar}</p>
                        )}
                      </div>
                    </div>
                  </div>

                  <div className="grid grid-cols-2 gap-4">
                    <div>
                      <Label htmlFor="first_name">First Name *</Label>
                      <Input
                        id="first_name"
                        type="text"
                        value={data.first_name}
                        onChange={(e) => {
                          console.log('Setting first_name to:', e.target.value);
                          setData('first_name', e.target.value);
                        }}
                        className="mt-1"
                        required
                      />
                      {(errors.first_name || localErrors?.first_name) && (
                        <p className="text-gray-600 text-sm mt-1">{errors.first_name || localErrors?.first_name}</p>
                      )}
                    </div>
                    <div>
                      <Label htmlFor="last_name">Last Name *</Label>
                      <Input
                        id="last_name"
                        type="text"
                        value={data.last_name}
                        onChange={(e) => {
                          console.log('Setting last_name to:', e.target.value);
                          setData('last_name', e.target.value);
                        }}
                        className="mt-1"
                        required
                      />
                      {(errors.last_name || localErrors?.last_name) && (
                        <p className="text-sm text-gray-600 mt-1">{errors.last_name || localErrors?.last_name}</p>
                      )}
                    </div>
                  </div>

                  {/* Email Field */}
                  <div>
                    <Label htmlFor="email">Email</Label>
                    <Input
                      id="email"
                      type="email"
                      value={data.email}
                      onChange={(e) => setData('email', e.target.value)}
                      className="mt-1"
                      placeholder="Enter email address"
                    />
                    {errors.email && (
                      <p className="text-gray-600 text-sm mt-1">{errors.email}</p>
                    )}
                    <p className="text-xs text-gray-500 mt-1">
                      Email must be unique within your organization. If a duplicate is detected, you'll be redirected to the existing contact.
                    </p>
                  </div>

                  <div className="grid grid-cols-2 gap-4">
                    <div>
                      <Label htmlFor="phone">Phone</Label>
                      <Input
                        id="phone"
                        type="tel"
                        value={data.phone}
                        onChange={(e) => setData('phone', e.target.value)}
                        className="mt-1"
                        placeholder="Enter phone number"
                      />
                      {errors.phone && (
                        <p className="text-gray-600 text-sm mt-1">{errors.phone}</p>
                      )}
                      <p className="text-xs text-gray-500 mt-1">
                        Format: +1234567890 or 1234567890 (7-15 digits)
                      </p>
                    </div>
                  </div>

                  <div className="flex space-x-2 pt-4">
                    <Button type="submit" disabled={processing}>
                      {processing ? 'Updating...' : 'Update Contact'}
                    </Button>
                    <Link href={route('contacts.show', contact.id)}>
                      <Button type="button" variant="outline">
                        Cancel
                      </Button>
                    </Link>
                  </div>
                </form>
              </CardContent>
            </Card>
          </div>
        </div>
      </div>
    </AuthenticatedLayout>
  );
}
