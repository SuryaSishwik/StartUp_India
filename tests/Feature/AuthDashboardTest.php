<?php

namespace Tests\Feature;

use App\Models\Startup;
use App\Models\InvestorInterest;
use App\Models\PortalNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_admin_can_login_and_view_dashboard(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);

        $this->post('/login', [
            'email' => 'admin@example.test',
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Total Startups')
            ->assertSee('Pending Application Queue')
            ->assertSee('Recent Activity')
            ->assertSee('Approval Rate');
    }

    public function test_non_admin_cannot_access_dashboard(): void
    {
        $user = User::create([
            'name' => 'Viewer',
            'email' => 'viewer@example.test',
            'password' => Hash::make('password'),
            'is_admin' => false,
        ]);

        $this->actingAs($user)->get('/dashboard')->assertForbidden();
    }

    public function test_founder_login_redirects_to_founder_portal(): void
    {
        User::create([
            'name' => 'Founder',
            'email' => 'founder@example.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_FOUNDER,
        ]);

        $this->post('/login', [
            'email' => 'founder@example.test',
            'password' => 'password',
        ])->assertRedirect('/founder/dashboard');

        $this->get('/founder/dashboard')
            ->assertOk()
            ->assertSee('Founder Portal');
    }

    public function test_investor_login_redirects_to_investor_portal(): void
    {
        User::create([
            'name' => 'Investor',
            'email' => 'investor@example.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_INVESTOR,
        ]);

        $this->post('/login', [
            'email' => 'investor@example.test',
            'password' => 'password',
        ])->assertRedirect('/investor/dashboard');

        $this->get('/investor/dashboard')
            ->assertOk()
            ->assertSee('Investor Portal');
    }

    public function test_new_founder_can_register_from_portal(): void
    {
        $this->post('/register', [
            'name' => 'New Founder',
            'email' => 'new-founder@example.test',
            'role' => User::ROLE_FOUNDER,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/founder/dashboard');

        $this->assertDatabaseHas('users', [
            'email' => 'new-founder@example.test',
            'role' => User::ROLE_FOUNDER,
            'is_admin' => false,
        ]);
    }

    public function test_new_investor_can_register_from_portal(): void
    {
        $this->post('/register', [
            'name' => 'New Investor',
            'email' => 'new-investor@example.test',
            'role' => User::ROLE_INVESTOR,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/investor/dashboard');

        $this->assertDatabaseHas('users', [
            'email' => 'new-investor@example.test',
            'role' => User::ROLE_INVESTOR,
            'is_admin' => false,
        ]);
    }

    public function test_new_user_cannot_register_as_admin(): void
    {
        $this->from('/register')->post('/register', [
            'name' => 'Fake Admin',
            'email' => 'fake-admin@example.test',
            'role' => User::ROLE_ADMIN,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/register');

        $this->assertDatabaseMissing('users', [
            'email' => 'fake-admin@example.test',
        ]);
    }

    public function test_founder_can_submit_application_for_admin_review(): void
    {
        $founder = User::create([
            'name' => 'Founder',
            'email' => 'founder@example.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_FOUNDER,
        ]);

        $this->actingAs($founder)->post('/founder/applications', [
            'name' => 'Role Based Startup',
            'sector' => 'SaaS',
            'state' => 'Karnataka',
            'city' => 'Bengaluru',
            'funding_amount' => 2500000,
            'minimum_investment' => 100000,
            'equity_offered' => 8,
            'pitch_summary' => 'A SaaS platform for role-based startup operations.',
            'use_of_funds' => 'Product development, sales hiring, and compliance readiness.',
        ])->assertRedirect('/founder/applications');

        $this->assertDatabaseHas('startups', [
            'name' => 'Role Based Startup',
            'founder_user_id' => $founder->id,
            'status' => 'Pending',
        ]);
    }

    public function test_authenticated_user_can_view_notifications(): void
    {
        $user = User::create([
            'name' => 'Founder',
            'email' => 'founder@example.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_FOUNDER,
        ]);

        PortalNotification::create([
            'user_id' => $user->id,
            'title' => 'Application update',
            'message' => 'Your application moved to review.',
        ]);

        $this->actingAs($user)
            ->get('/notifications')
            ->assertOk()
            ->assertSee('Notification Center')
            ->assertSee('Application update');
    }

    public function test_investor_can_save_approved_startup_to_watchlist(): void
    {
        $investor = User::create([
            'name' => 'Investor',
            'email' => 'investor@example.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_INVESTOR,
        ]);

        $startup = Startup::create([
            'name' => 'Investable Startup',
            'sector' => 'FinTech',
            'state' => 'Delhi',
            'funding_amount' => 3000000,
            'minimum_investment' => 250000,
            'status' => 'Approved',
            'pitch_summary' => 'A verified funding opportunity.',
            'use_of_funds' => 'Growth and product expansion.',
        ]);

        $this->actingAs($investor)
            ->post("/investor/opportunities/{$startup->id}/interest", [
                'committed_amount' => 300000,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('investor_interests', [
            'user_id' => $investor->id,
            'startup_id' => $startup->id,
            'committed_amount' => 300000,
        ]);

        $this->assertDatabaseHas('portal_notifications', [
            'user_id' => $investor->id,
            'title' => 'Investment pledge saved',
        ]);

        $this->actingAs($investor)
            ->get('/investor/watchlist')
            ->assertOk()
            ->assertSee('Investable Startup');
    }

    public function test_investor_cannot_see_or_invest_in_unapproved_startups(): void
    {
        $investor = User::create([
            'name' => 'Investor',
            'email' => 'investor@example.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_INVESTOR,
        ]);

        $pending = Startup::create([
            'name' => 'Pending Funding Startup',
            'sector' => 'CleanTech',
            'state' => 'Gujarat',
            'funding_amount' => 5000000,
            'minimum_investment' => 100000,
            'status' => 'Pending',
            'pitch_summary' => 'Pending admin verification.',
            'use_of_funds' => 'Manufacturing expansion.',
        ]);

        $this->actingAs($investor)
            ->get('/investor/opportunities')
            ->assertOk()
            ->assertDontSee('Pending Funding Startup');

        $this->actingAs($investor)
            ->post("/investor/opportunities/{$pending->id}/interest", [
                'committed_amount' => 100000,
            ])
            ->assertForbidden();
    }

    public function test_admin_can_view_investment_pledge_ledger(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
            'is_admin' => true,
        ]);

        $investor = User::create([
            'name' => 'Investor',
            'email' => 'investor@example.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_INVESTOR,
        ]);

        $startup = Startup::create([
            'name' => 'Ledger Startup',
            'sector' => 'SaaS',
            'state' => 'Karnataka',
            'funding_amount' => 1000000,
            'status' => 'Approved',
        ]);

        InvestorInterest::create([
            'user_id' => $investor->id,
            'startup_id' => $startup->id,
            'committed_amount' => 250000,
            'status' => 'pledged',
        ]);

        $this->actingAs($admin)
            ->get('/admin/investments')
            ->assertOk()
            ->assertSee('Investment Pledges')
            ->assertSee('Ledger Startup')
            ->assertSee('Investor');
    }

    public function test_dashboard_filters_and_pending_actions_are_visible(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);

        Startup::create([
            'name' => 'Filtered Health Startup',
            'sector' => 'HealthTech',
            'state' => 'Kerala',
            'funding_amount' => 1000000,
            'status' => 'Pending',
            'application_date' => '2026-04-01',
        ]);

        Startup::create([
            'name' => 'Other Startup',
            'sector' => 'FinTech',
            'state' => 'Delhi',
            'funding_amount' => 2000000,
            'status' => 'Approved',
            'application_date' => '2026-04-01',
            'approval_date' => '2026-04-10',
        ]);

        $this->actingAs($admin)
            ->get('/dashboard?sector=HealthTech')
            ->assertOk()
            ->assertSee('Filtered Health Startup')
            ->assertSee('Approve')
            ->assertSee('Reject')
            ->assertDontSee('Other Startup');
    }

    public function test_founder_can_view_startup_details_page(): void
    {
        $founder = User::create([
            'name' => 'Founder',
            'email' => 'founder@example.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_FOUNDER,
        ]);

        $startup = Startup::create([
            'name' => 'My Secret Startup',
            'sector' => 'FinTech',
            'state' => 'Delhi',
            'funding_amount' => 3000000,
            'status' => 'Pending',
            'founder_user_id' => $founder->id,
        ]);

        $this->actingAs($founder)
            ->get("/founder/applications/{$startup->id}")
            ->assertOk()
            ->assertSee('My Secret Startup')
            ->assertSee('Application Details');
    }

    public function test_founder_can_accept_pledge(): void
    {
        $founder = User::create([
            'name' => 'Founder',
            'email' => 'founder@example.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_FOUNDER,
        ]);

        $investor = User::create([
            'name' => 'Investor',
            'email' => 'investor@example.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_INVESTOR,
        ]);

        $startup = Startup::create([
            'name' => 'My Secret Startup',
            'sector' => 'FinTech',
            'state' => 'Delhi',
            'funding_amount' => 3000000,
            'status' => 'Approved',
            'founder_user_id' => $founder->id,
        ]);

        $pledge = InvestorInterest::create([
            'user_id' => $investor->id,
            'startup_id' => $startup->id,
            'committed_amount' => 500000,
            'status' => 'pledged',
        ]);

        $this->actingAs($founder)
            ->post("/founder/pledges/{$pledge->id}/accept")
            ->assertRedirect();

        $this->assertDatabaseHas('investor_interests', [
            'id' => $pledge->id,
            'status' => 'accepted',
        ]);

        $this->assertDatabaseHas('portal_notifications', [
            'user_id' => $investor->id,
            'title' => 'Investment pledge accepted',
        ]);
    }

    public function test_founder_can_reject_pledge(): void
    {
        $founder = User::create([
            'name' => 'Founder',
            'email' => 'founder@example.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_FOUNDER,
        ]);

        $investor = User::create([
            'name' => 'Investor',
            'email' => 'investor@example.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_INVESTOR,
        ]);

        $startup = Startup::create([
            'name' => 'My Secret Startup',
            'sector' => 'FinTech',
            'state' => 'Delhi',
            'funding_amount' => 3000000,
            'status' => 'Approved',
            'founder_user_id' => $founder->id,
        ]);

        $pledge = InvestorInterest::create([
            'user_id' => $investor->id,
            'startup_id' => $startup->id,
            'committed_amount' => 500000,
            'status' => 'pledged',
        ]);

        $this->actingAs($founder)
            ->post("/founder/pledges/{$pledge->id}/reject")
            ->assertRedirect();

        $this->assertDatabaseHas('investor_interests', [
            'id' => $pledge->id,
            'status' => 'declined',
        ]);

        $this->assertDatabaseHas('portal_notifications', [
            'user_id' => $investor->id,
            'title' => 'Investment pledge declined',
        ]);
    }

    public function test_investor_dashboard_receives_chart_variables(): void
    {
        $investor = User::create([
            'name' => 'Investor',
            'email' => 'investor@example.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_INVESTOR,
        ]);

        $this->actingAs($investor)
            ->get('/investor/dashboard')
            ->assertOk()
            ->assertViewHas('portfolioGrowth')
            ->assertViewHas('portfolioSectors');
    }
}
