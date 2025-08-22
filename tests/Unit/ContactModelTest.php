<?php

namespace Tests\Unit;

use App\Models\Contact;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_belongs_to_organization(): void
    {
        // Create user
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        // Create organization
        $organization = Organization::create([
            'name' => 'Test Organization',
            'slug' => 'test-org',
            'owner_user_id' => $user->id,
        ]);

        // Create contact
        $contact = Contact::create([
            'organization_id' => $organization->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ]);

        // Test relationship
        $this->assertEquals($organization->id, $contact->organization->id);
        $this->assertEquals($organization->name, $contact->organization->name);
    }

    public function test_contact_has_full_name_attribute(): void
    {
        // Create user
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        // Create organization
        $organization = Organization::create([
            'name' => 'Test Organization',
            'slug' => 'test-org',
            'owner_user_id' => $user->id,
        ]);

        // Create contact
        $contact = Contact::create([
            'organization_id' => $organization->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ]);

        // Test full name attribute
        $this->assertEquals('John Doe', $contact->full_name);
    }

    public function test_contact_has_creator_and_updater_relationships(): void
    {
        // Create user
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        // Create organization
        $organization = Organization::create([
            'name' => 'Test Organization',
            'slug' => 'test-org',
            'owner_user_id' => $user->id,
        ]);

        // Create contact
        $contact = Contact::create([
            'organization_id' => $organization->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ]);

        // Test relationships
        $this->assertEquals($user->id, $contact->creator->id);
        $this->assertEquals($user->id, $contact->updater->id);
        $this->assertEquals($user->name, $contact->creator->name);
        $this->assertEquals($user->name, $contact->updater->name);
    }
}
