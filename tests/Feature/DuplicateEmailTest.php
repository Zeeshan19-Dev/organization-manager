<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\Organization;
use App\Models\User;
use App\Services\CurrentOrganization;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DuplicateEmailTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Create permissions
        $permissions = [
            'manage_organizations',
            'manage_contacts',
            'view_contacts',
            'manage_notes',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles
        $adminRole = Role::create(['name' => Organization::ROLE_ADMIN]);
        $memberRole = Role::create(['name' => Organization::ROLE_MEMBER]);

        // Assign permissions to Admin role
        $adminRole->givePermissionTo($permissions);

        // Assign permissions to Member role
        $memberRole->givePermissionTo(['view_contacts', 'manage_notes']);
    }

    public function test_duplicate_email_blocks_creation_and_returns_exact_422_payload(): void
    {
        // Create user first
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        // Assign Admin role to user
        $user->assignRole(Organization::ROLE_ADMIN);

        // Create organization
        $organization = Organization::create([
            'name' => 'Test Organization',
            'slug' => 'test-org',
            'owner_user_id' => $user->id,
        ]);

        // Add user to organization
        $organization->users()->attach($user->id, ['role' => Organization::ROLE_ADMIN]);

        // Set current organization
        $currentOrgService = app(CurrentOrganization::class);
        $currentOrgService->set($organization);

        // Create first contact
        $existingContact = Contact::create([
            'organization_id' => $organization->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ]);

        // Attempt to create duplicate contact with same email
        $this->actingAs($user);

        $response = $this->post(route('contacts.store'), [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'john@example.com', // Same email
            'phone' => '123-456-7890',
        ]);

        // Should return 422 status
        $response->assertStatus(422);

        // Should return exact payload structure
        $response->assertJson([
            'code' => 'DUPLICATE_EMAIL',
            'existing_contact_id' => $existingContact->id,
        ]);

        // Verify the contact was not created
        $this->assertDatabaseCount('contacts', 1);
    }

    public function test_duplicate_email_is_case_insensitive(): void
    {
        // Create user first
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        // Assign Admin role to user
        $user->assignRole(Organization::ROLE_ADMIN);

        // Create organization
        $organization = Organization::create([
            'name' => 'Test Organization',
            'slug' => 'test-org',
            'owner_user_id' => $user->id,
        ]);

        // Add user to organization
        $organization->users()->attach($user->id, ['role' => Organization::ROLE_ADMIN]);

        // Set current organization
        $currentOrgService = app(CurrentOrganization::class);
        $currentOrgService->set($organization);

        // Create first contact with lowercase email
        $existingContact = Contact::create([
            'organization_id' => $organization->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ]);

        // Attempt to create duplicate contact with uppercase email
        $this->actingAs($user);

        $response = $this->post(route('contacts.store'), [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'JOHN@EXAMPLE.COM', // Same email but uppercase
            'phone' => '123-456-7890',
        ]);

        // Should return 422 status
        $response->assertStatus(422);

        // Should return exact payload structure
        $response->assertJson([
            'code' => 'DUPLICATE_EMAIL',
            'existing_contact_id' => $existingContact->id,
        ]);

        // Verify the contact was not created
        $this->assertDatabaseCount('contacts', 1);
    }

    public function test_duplicate_email_logs_info_entry(): void
    {
        // Create user first
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        // Assign Admin role to user
        $user->assignRole(Organization::ROLE_ADMIN);

        // Create organization
        $organization = Organization::create([
            'name' => 'Test Organization',
            'slug' => 'test-org',
            'owner_user_id' => $user->id,
        ]);

        // Mock the Log facade
        Log::shouldReceive('info')
            ->once()
            ->with('duplicate_contact_blocked', [
                'org_id' => $organization->id,
                'email' => 'john@example.com',
                'user_id' => $user->id,
            ]);

        // Add user to organization
        $organization->users()->attach($user->id, ['role' => Organization::ROLE_ADMIN]);

        // Set current organization
        $currentOrgService = app(CurrentOrganization::class);
        $currentOrgService->set($organization);

        // Create first contact
        Contact::create([
            'organization_id' => $organization->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ]);

        // Attempt to create duplicate contact
        $this->actingAs($user);

        $this->post(route('contacts.store'), [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'phone' => '123-456-7890',
        ]);
    }

    public function test_duplicate_email_only_applies_within_same_organization(): void
    {
        // Create user first
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        // Assign Admin role to user
        $user->assignRole(Organization::ROLE_ADMIN);

        // Create two organizations
        $orgA = Organization::create([
            'name' => 'Organization A',
            'slug' => 'org-a',
            'owner_user_id' => $user->id,
        ]);

        $orgB = Organization::create([
            'name' => 'Organization B',
            'slug' => 'org-b',
            'owner_user_id' => $user->id,
        ]);

        // Add user to both organizations
        $orgA->users()->attach($user->id, ['role' => Organization::ROLE_ADMIN]);
        $orgB->users()->attach($user->id, ['role' => Organization::ROLE_ADMIN]);

        // Create contact in Org A
        Contact::create([
            'organization_id' => $orgA->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ]);

        // Set current organization to Org B
        $currentOrgService = app(CurrentOrganization::class);
        $currentOrgService->set($orgB);

        // Should be able to create contact with same email in different organization
        $this->actingAs($user);

        $response = $this->post(route('contacts.store'), [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'john@example.com', // Same email but different org
            'phone' => '123-456-7890',
        ]);

        // Should succeed
        $response->assertStatus(302); // Redirect after successful creation

        // Verify both contacts exist
        $this->assertDatabaseCount('contacts', 2);
    }
}
