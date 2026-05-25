<?php

namespace Tests\Feature;

use App\Models\Startup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ReportsAndSettingsTest extends TestCase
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

    public function test_reports_page_and_csv_export_work(): void
    {
        $this->actingAs($this->admin());

        Startup::create([
            'name' => 'Reportable Startup',
            'sector' => 'CleanTech',
            'state' => 'Gujarat',
            'funding_amount' => 800000,
            'status' => 'Approved',
        ]);

        $this->get('/reports')->assertOk()->assertSee('Export Center');

        $response = $this->get('/reports/startups.csv')
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $this->assertStringContainsString('Reportable Startup', $response->streamedContent());
    }

    public function test_admin_can_update_profile_and_password(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin);

        $this->put('/settings/profile', [
            'name' => 'Updated Admin',
            'email' => 'updated@example.test',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'name' => 'Updated Admin',
            'email' => 'updated@example.test',
        ]);

        $this->put('/settings/password', [
            'current_password' => 'password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertRedirect();

        $this->assertTrue(Hash::check('new-password', $admin->fresh()->password));
    }
}
