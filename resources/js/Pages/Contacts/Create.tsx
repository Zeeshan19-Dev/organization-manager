import React, { useState } from 'react';
import { Head, Link, useForm, router } from '@inertiajs/react';
import { Button } from '@/Components/ui/button';
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/card';
import { ArrowLeft, Upload } from 'lucide-react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';

interface Props {
  currentOrganization?: {
    id: number;
    name: string;
    slug: string;
  };
}

export default function Create({ currentOrganization }: Props) {
  const [avatarPreview, setAvatarPreview] = useState<string | null>(null);
  
  const { data, setData, post, processing, errors, reset } = useForm({
    first_name: '',
    last_name: '',
    email: '',
    phone: '',
    avatar: null as File | null,
  });

  const handleAvatarChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (file) {
      setData('avatar', file);
      const reader = new FileReader();
      reader.onload = (e) => {
        setAvatarPreview(e.target?.result as string);
      };
      reader.readAsDataURL(file);
    }
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    
    const formData = new FormData();
    formData.append('first_name', data.first_name);
    formData.append('last_name', data.last_name);
    formData.append('email', data.email);
    formData.append('phone', data.phone);
    if (data.avatar) {
      formData.append('avatar', data.avatar);
    }

    post(route('contacts.store'), {
      onSuccess: () => {
        reset();
        setAvatarPreview(null);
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
    <>
      <Head title="Create Contact" />
      
      <div className="min-h-screen bg-gray-50">
        <div className="max-w-2xl mx-auto py-6 sm:px-6 lg:px-8">
          <div className="px-4 py-6 sm:px-0">
            <div className="mb-6">
              <Link href={route('contacts.index')}>
                <Button variant="ghost" size="sm">
                  <ArrowLeft className="w-4 h-4 mr-2" />
                  Back to Contacts
                </Button>
              </Link>
            </div>

            <Card>
              <CardHeader>
                <CardTitle>Create New Contact</CardTitle>
              </CardHeader>
              <CardContent>
                <form onSubmit={handleSubmit} className="space-y-6">
                  {/* Avatar Upload */}
                  <div>
                    <Label htmlFor="avatar">Avatar (Optional)</Label>
                    <div className="mt-2 flex items-center space-x-4">
                      <div className="w-20 h-20 border-2 border-gray-300 border-dashed rounded-full flex items-center justify-center">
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
                      <div>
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
                        {data.avatar && (
                          <p className="text-sm text-gray-500 mt-1">
                            {data.avatar.name}
                          </p>
                        )}
                      </div>
                    </div>
                    <p className="text-xs text-gray-500 mt-1">
                      Supported formats: JPEG, PNG, JPG, GIF. Max size: 2MB.
                    </p>
                    {errors.avatar && (
                      <p className="text-gray-600 text-sm mt-1">{errors.avatar}</p>
                    )}
                  </div>

                  {/* Name Fields */}
                  <div className="grid grid-cols-2 gap-4">
                    <div>
                      <Label htmlFor="first_name">First Name *</Label>
                      <Input
                        id="first_name"
                        type="text"
                        value={data.first_name}
                        onChange={(e) => setData('first_name', e.target.value)}
                        className="mt-1"
                        placeholder="Enter first name"
                        required
                      />
                      {errors.first_name && (
                        <p className="text-gray-600 text-sm mt-1">{errors.first_name}</p>
                      )}
                    </div>
                    <div>
                      <Label htmlFor="last_name">Last Name *</Label>
                      <Input
                        id="last_name"
                        type="text"
                        value={data.last_name}
                        onChange={(e) => setData('last_name', e.target.value)}
                        className="mt-1"
                        placeholder="Enter last name"
                        required
                      />
                      {errors.last_name && (
                        <p className="text-gray-600 text-sm mt-1">{errors.last_name}</p>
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

                  {/* Phone Field */}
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

                  {/* Submit Button */}
                  <div className="flex justify-end space-x-3">
                    <Link href={route('contacts.index')}>
                      <Button type="button" variant="outline">
                        Cancel
                      </Button>
                    </Link>
                    <Button type="submit" disabled={processing}>
                      {processing ? 'Creating...' : 'Create Contact'}
                    </Button>
                  </div>
                </form>
              </CardContent>
            </Card>
          </div>
        </div>
      </div>
    </>
  );
}
