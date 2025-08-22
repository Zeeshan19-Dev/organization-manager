<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\ContactMeta;
use App\Models\ContactNote;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create demo admin user
        $adminUser = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        // Create demo member user
        $memberUser = User::create([
            'name' => 'Member User',
            'email' => 'member@example.com',
            'password' => Hash::make('password'),
        ]);

        // Assign roles
        $adminUser->assignRole(Organization::ROLE_ADMIN);
        $memberUser->assignRole(Organization::ROLE_MEMBER);

        // Create demo organization
        $organization = Organization::create([
            'name' => 'Demo Organization',
            'slug' => 'demo-organization',
            'owner_user_id' => $adminUser->id,
        ]);

        // Add users to organization with appropriate roles
        $organization->users()->attach($adminUser->id, ['role' => Organization::ROLE_ADMIN]);
        $organization->users()->attach($memberUser->id, ['role' => Organization::ROLE_MEMBER]);

        // Create demo contacts
        $contact1 = Contact::create([
            'organization_id' => $organization->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john.doe@example.com',
            'phone' => '+1-555-0123',
            'created_by' => $adminUser->id,
            'updated_by' => $adminUser->id,
        ]);

        $contact2 = Contact::create([
            'organization_id' => $organization->id,
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'email' => 'jane.smith@example.com',
            'phone' => '+1-555-0456',
            'created_by' => $adminUser->id,
            'updated_by' => $adminUser->id,
        ]);

        // Create demo notes (mix of admin and member notes)
        ContactNote::create([
            'contact_id' => $contact1->id,
            'user_id' => $adminUser->id,
            'body' => 'Met at the conference. Very interested in our services.',
        ]);

        ContactNote::create([
            'contact_id' => $contact1->id,
            'user_id' => $memberUser->id,
            'body' => 'Follow up call scheduled for next week.',
        ]);

        ContactNote::create([
            'contact_id' => $contact2->id,
            'user_id' => $memberUser->id,
            'body' => 'Follow up scheduled for next week.',
        ]);

        // Create demo meta fields
        ContactMeta::create([
            'contact_id' => $contact1->id,
            'key' => 'Company',
            'value' => 'Tech Corp',
        ]);

        ContactMeta::create([
            'contact_id' => $contact1->id,
            'key' => 'Position',
            'value' => 'Senior Developer',
        ]);

        ContactMeta::create([
            'contact_id' => $contact2->id,
            'key' => 'Company',
            'value' => 'Design Studio',
        ]);

        ContactMeta::create([
            'contact_id' => $contact2->id,
            'key' => 'Position',
            'value' => 'Creative Director',
        ]);
    }
}
