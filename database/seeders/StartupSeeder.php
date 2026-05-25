<?php

namespace Database\Seeders;

use App\Models\Startup;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class StartupSeeder extends Seeder
{
    public function run(): void
    {
        $founderUser = User::where('email', 'founder@startupindia.test')->first();

        $startups = [
            ['AarogyaLoop', 'Meera Nair', 'meera@aarogyaloop.test', 'DPIIT-2025-001', 'HealthTech', 'Karnataka', 'Bengaluru', 12500000, 'Approved', '2025-01-08'],
            ['KrishiNexa', 'Rohan Patil', 'rohan@krishinexa.test', 'DPIIT-2025-002', 'AgriTech', 'Maharashtra', 'Pune', 8500000, 'Approved', '2025-01-19'],
            ['FinBridge Labs', 'Aisha Khan', 'aisha@finbridge.test', 'DPIIT-2025-003', 'FinTech', 'Delhi', 'New Delhi', 32000000, 'Approved', '2025-02-03'],
            ['EduSpark India', 'Naveen Rao', 'naveen@eduspark.test', 'DPIIT-2025-004', 'EdTech', 'Tamil Nadu', 'Chennai', 7600000, 'Under Review', '2025-02-14'],
            ['GreenGrid Energy', 'Kavya Shah', 'kavya@greengrid.test', 'DPIIT-2025-005', 'CleanTech', 'Gujarat', 'Ahmedabad', 28400000, 'Approved', '2025-03-02'],
            ['UrbanKart', 'Irfan Ali', 'irfan@urbankart.test', 'DPIIT-2025-006', 'E-Commerce', 'Telangana', 'Hyderabad', 19000000, 'Approved', '2025-03-11'],
            ['MedNova AI', 'Diya Menon', 'diya@mednova.test', 'DPIIT-2025-007', 'HealthTech', 'Kerala', 'Kochi', 14200000, 'Pending', '2025-03-24'],
            ['CropSense', 'Harpreet Singh', 'harpreet@cropsense.test', 'DPIIT-2025-008', 'AgriTech', 'Punjab', 'Ludhiana', 6800000, 'Approved', '2025-04-06'],
            ['SkillStack', 'Priya Verma', 'priya@skillstack.test', 'DPIIT-2025-009', 'EdTech', 'Uttar Pradesh', 'Noida', 5200000, 'Approved', '2025-04-18'],
            ['PayYatra', 'Arjun Mehta', 'arjun@payyatra.test', 'DPIIT-2025-010', 'FinTech', 'Rajasthan', 'Jaipur', 21500000, 'Pending', '2025-05-01'],
            ['SolarSetu', 'Ananya Joshi', 'ananya@solarsetu.test', 'DPIIT-2025-011', 'CleanTech', 'Madhya Pradesh', 'Indore', 16400000, 'Approved', '2025-05-13'],
            ['LogiSwift', 'Kabir Bansal', 'kabir@logiswift.test', 'DPIIT-2025-012', 'Logistics', 'Haryana', 'Gurugram', 9800000, 'Rejected', '2025-06-04'],
        ];

        foreach ($startups as [$name, $founder, $email, $recognitionId, $sector, $state, $city, $funding, $status, $date]) {
            Startup::updateOrCreate(
                ['name' => $name],
                [
                    'founder_name' => $founder,
                    'founder_user_id' => $email === 'meera@aarogyaloop.test' ? $founderUser?->id : null,
                    'contact_email' => $email,
                    'recognition_id' => $recognitionId,
                    'sector' => $sector,
                    'state' => $state,
                    'city' => $city,
                    'funding_amount' => $funding,
                    'status' => $status,
                    'application_date' => Carbon::parse($date),
                    'approval_date' => $status === 'Approved' ? Carbon::parse($date)->addDays(14) : null,
                    'notes' => 'Seeded monitoring record for dashboard demos and report exports.',
                    'created_at' => Carbon::parse($date),
                    'updated_at' => Carbon::parse($date),
                ]
            );
        }
    }
}
