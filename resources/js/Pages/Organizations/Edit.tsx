import React from 'react';
import { Head, useForm, Link } from '@inertiajs/react';
import { Button } from '@/Components/ui/button';
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/card';
import { ArrowLeft } from 'lucide-react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';

interface Organization {
  id: number;
  name: string;
  slug: string;
}

interface Props {
  organization: Organization;
}

export default function Edit({ organization }: Props) {
  const { data, setData, processing, errors, put } = useForm({
    name: organization.name,
  });

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    put(route('organizations.update', organization.id));
  };

  return (
    <AuthenticatedLayout
      header={
        <h2 className="text-xl font-semibold leading-tight text-black">
          Edit Organization
        </h2>
      }
    >
      <Head title={`Edit ${organization.name}`} />
      
      <div className="py-12">
        <div className="mx-auto max-w-2xl sm:px-6 lg:px-8">
          <div className="px-4 py-6 sm:px-0">
            <div className="mb-6">
              <Link href={route('organizations.index')}>
                <Button variant="ghost" size="sm">
                  <ArrowLeft className="w-4 h-4 mr-2" />
                  Back to Organizations
                </Button>
              </Link>
            </div>

            <Card>
              <CardHeader>
                <CardTitle>Edit Organization</CardTitle>
              </CardHeader>
              <CardContent>
                <form onSubmit={handleSubmit} className="space-y-6">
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

                  <div className="flex space-x-3">
                    <Button type="submit" disabled={processing}>
                      {processing ? 'Updating...' : 'Update Organization'}
                    </Button>
                    <Link href={route('organizations.index')}>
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
