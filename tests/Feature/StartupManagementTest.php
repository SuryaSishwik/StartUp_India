<?php

namespace Tests\Feature;

use App\Models\Startup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StartupManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);
    }

    public function test_admin_can_create_update_and_soft_delete_startup(): void
    {
        $this->actingAs($this->admin());

        $this->post('/startups', [
            'name' => 'TestStack',
            'founder_name' => 'Test Founder',
            'contact_email' => 'founder@teststack.test',
            'recognition_id' => 'DPIIT-TEST-001',
            'sector' => 'SaaS',
            'state' => 'Karnataka',
            'city' => 'Bengaluru',
            'funding_amount' => 1000000,
            'status' => 'Under Review',
            'application_date' => '2026-04-01',
            'approval_date' => null,
            'notes' => 'Initial review.',
        ])->assertRedirect('/startups');

        $startup = Startup::where('name', 'TestStack')->firstOrFail();

        $this->put("/startups/{$startup->id}", [
            'name' => 'TestStack Labs',
            'founder_name' => 'Test Founder',
            'contact_email' => 'founder@teststack.test',
            'recognition_id' => 'DPIIT-TEST-001',
            'sector' => 'SaaS',
            'state' => 'Karnataka',
            'city' => 'Bengaluru',
            'funding_amount' => 1250000,
            'status' => 'Approved',
            'application_date' => '2026-04-01',
            'approval_date' => '2026-04-10',
            'notes' => 'Approved after review.',
        ])->assertRedirect('/startups');

        $this->assertDatabaseHas('startups', [
            'name' => 'TestStack Labs',
            'status' => 'Approved',
        ]);

        $this->delete("/startups/{$startup->id}")->assertRedirect('/startups');
        $this->assertSoftDeleted('startups', ['id' => $startup->id]);
    }

    public function test_registry_filters_by_status(): void
    {
        $this->actingAs($this->admin());

        Startup::create([
            'name' => 'Visible Startup',
            'sector' => 'FinTech',
            'state' => 'Delhi',
            'funding_amount' => 500000,
            'status' => 'Approved',
        ]);

        Startup::create([
            'name' => 'Hidden Startup',
            'sector' => 'FinTech',
            'state' => 'Delhi',
            'funding_amount' => 500000,
            'status' => 'Rejected',
        ]);

        $this->get('/startups?status=Approved')
            ->assertOk()
            ->assertSee('Visible Startup')
            ->assertDontSee('Hidden Startup');
    }

    public function test_admin_can_approve_and_reject_pending_applications(): void
    {
        $admin = $this->admin();
        $investor = User::create([
            'name' => 'Investor',
            'email' => 'investor@example.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_INVESTOR,
        ]);

        $this->actingAs($admin);

        $pending = Startup::create([
            'name' => 'Pending Startup',
            'sector' => 'HealthTech',
            'state' => 'Kerala',
            'funding_amount' => 750000,
            'status' => 'Pending',
            'application_date' => '2026-04-01',
        ]);

        $this->get('/startups')
            ->assertOk()
            ->assertSee('Approve')
            ->assertSee('Reject');

        $this->patch("/startups/{$pending->id}/approve")->assertRedirect();

        $this->assertDatabaseHas('startups', [
            'id' => $pending->id,
            'status' => 'Approved',
        ]);

        $this->assertNotNull($pending->fresh()->approval_date);
        $this->assertDatabaseHas('portal_notifications', [
            'user_id' => $investor->id,
            'title' => 'New investment opportunity',
        ]);

        $underReview = Startup::create([
            'name' => 'Review Startup',
            'sector' => 'AgriTech',
            'state' => 'Punjab',
            'funding_amount' => 650000,
            'status' => 'Under Review',
            'application_date' => '2026-04-02',
        ]);

        $this->patch("/startups/{$underReview->id}/reject")->assertRedirect();

        $this->assertDatabaseHas('startups', [
            'id' => $underReview->id,
            'status' => 'Rejected',
            'approval_date' => null,
        ]);
    }
}
