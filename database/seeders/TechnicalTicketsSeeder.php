<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TechnicalTicketsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tickets = [
            [
                'id' => (string) Str::uuid(),
                'name' => 'John Doe',
                'email' => 'john.doe@example.com',
                'issue' => 'Website not loading',
                'description' => 'The main website is showing a 500 error when I try to access it. This has been happening for the past 2 hours.',
                'department' => 'technical',
                'original_department' => null,
                'error' => null,
                'note' => null,
                'status' => 'open',
                'priority' => 'high',
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Sarah Johnson',
                'email' => 'sarah.j@example.com',
                'issue' => 'Login functionality broken',
                'description' => 'Users are unable to login to their accounts. The login button is not responding.',
                'department' => 'technical',
                'original_department' => null,
                'error' => null,
                'note' => '<div>Investigating the authentication service. Will update soon.</div>',
                'status' => 'noted',
                'priority' => 'high',
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subHours(3),
            ],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Michael Chen',
                'email' => 'michael.chen@example.com',
                'issue' => 'Mobile app crashing on startup',
                'description' => 'The mobile application crashes immediately after opening. This happens on both iOS and Android.',
                'department' => 'technical',
                'original_department' => null,
                'error' => null,
                'note' => null,
                'status' => 'open',
                'priority' => 'high',
                'created_at' => now()->subHours(6),
                'updated_at' => now()->subHours(6),
            ],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Emily Davis',
                'email' => 'emily.d@example.com',
                'issue' => 'Slow page load times',
                'description' => 'Pages are taking 10-15 seconds to load. This is affecting user experience significantly.',
                'department' => 'technical',
                'original_department' => null,
                'error' => null,
                'note' => '<div>Optimized database queries and enabled caching. Issue should be resolved.</div>',
                'status' => 'noted',
                'priority' => 'medium',
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(3),
            ],
            [
                'id' => (string) Str::uuid(),
                'name' => 'David Wilson',
                'email' => 'david.w@example.com',
                'issue' => 'API returning incorrect data',
                'description' => 'The /api/users endpoint is returning null values for some fields that should contain data.',
                'department' => 'technical',
                'original_department' => null,
                'error' => null,
                'note' => null,
                'status' => 'open',
                'priority' => 'medium',
                'created_at' => now()->subHours(12),
                'updated_at' => now()->subHours(12),
            ],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Jessica Martinez',
                'email' => 'jessica.m@example.com',
                'issue' => 'Email notifications not working',
                'description' => 'Users are not receiving email notifications for new messages or updates.',
                'department' => 'technical',
                'original_department' => null,
                'error' => null,
                'note' => '<div>SMTP configuration was incorrect. Fixed and tested.</div>',
                'status' => 'noted',
                'priority' => 'low',
                'created_at' => now()->subDays(7),
                'updated_at' => now()->subDays(6),
            ],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Robert Brown',
                'email' => 'robert.b@example.com',
                'issue' => 'Database connection timeout',
                'description' => 'Getting frequent database connection timeout errors during peak hours.',
                'department' => 'technical',
                'original_department' => null,
                'error' => null,
                'note' => null,
                'status' => 'noted',
                'priority' => 'high',
                'created_at' => now()->subHours(8),
                'updated_at' => now()->subHours(4),
            ],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Amanda Taylor',
                'email' => 'amanda.t@example.com',
                'issue' => 'Search function not returning results',
                'description' => 'The search bar is not returning any results even for queries that should match.',
                'department' => 'technical',
                'original_department' => null,
                'error' => null,
                'note' => null,
                'status' => 'noted',
                'priority' => 'medium',
                'created_at' => now()->subDays(1)->subHours(3),
                'updated_at' => now()->subDays(1)->subHours(3),
            ],
        ];

        DB::connection('technical')->table('tickets')->insert($tickets);
        
        $this->command->info('Technical department tickets seeded successfully!');
    }
}
