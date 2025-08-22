<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\Organization;
use App\Models\User;
use App\Services\CurrentOrganization;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CrossOrgIsolationTest extends TestCase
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

    public function test_organization_a_cannot_access_organization_b_contacts(): void
    {
        // Create users first
        $userA = User::create([
            'name' => 'User A',
            'email' => 'usera@example.com',
            'password' => bcrypt('password'),
        ]);

        $userB = User::create([
            'name' => 'User B',
            'email' => 'userb@example.com',
            'password' => bcrypt('password'),
        ]);

        // Assign Admin roles to users
        $userA->assignRole(Organization::ROLE_ADMIN);
        $userB->assignRole(Organization::ROLE_ADMIN);

        // Create two organizations
        $orgA = Organization::create([
            'name' => 'Organization A',
            'slug' => 'org-a',
            'owner_user_id' => $userA->id,
        ]);

        $orgB = Organization::create([
            'name' => 'Organization B',
            'slug' => 'org-b',
            'owner_user_id' => $userB->id,
        ]);

        // Add users to organizations
        $orgA->users()->attach($userA->id, ['role' => Organization::ROLE_ADMIN]);
        $orgB->users()->attach($userB->id, ['role' => Organization::ROLE_ADMIN]);

        // Create contacts in each organization
        $contactA = Contact::create([
            'organization_id' => $orgA->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@orga.com',
            'created_by' => $userA->id,
            'updated_by' => $userA->id,
        ]);

        $contactB = Contact::create([
            'organization_id' => $orgB->id,
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'email' => 'jane@orgb.com',
            'created_by' => $userB->id,
            'updated_by' => $userB->id,
        ]);

        // Set current organization to Org A
        $currentOrgService = app(CurrentOrganization::class);
        $currentOrgService->setById($orgA->id);

        // User A should be able to see their own contact
        $this->actingAs($userA);
        $response = $this->get(route('contacts.show', $contactA->id));
        $response->assertStatus(200);

        // User A should NOT be able to see Org B's contact
        $response = $this->get(route('contacts.show', $contactB->id));
        $response->assertStatus(404);
    }

    public function test_contacts_are_scoped_to_current_organization(): void
    {
        // Create a user first
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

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

        // Create contacts in each organization
        Contact::create([
            'organization_id' => $orgA->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@orga.com',
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ]);

        Contact::create([
            'organization_id' => $orgB->id,
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'email' => 'jane@orgb.com',
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ]);

        // Test that the BelongsToOrganization trait properly scopes queries
        // Set current organization to Org A
        $currentOrgService = app(CurrentOrganization::class);
        $currentOrgService->setById($orgA->id);

        // Authenticate as the user to ensure the trait can access auth()->user()
        $this->actingAs($user);

        // Query contacts - should only get Org A contacts due to global scope
        $contacts = Contact::all();
        $this->assertCount(1, $contacts);
        $this->assertEquals('John Doe', $contacts->first()->full_name);

        // Switch to Org B
        $currentOrgService->setById($orgB->id);

        // Query contacts again - should only get Org B contacts
        $contacts = Contact::all();
        $this->assertCount(1, $contacts);
        $this->assertEquals('Jane Smith', $contacts->first()->full_name);
    }
}
