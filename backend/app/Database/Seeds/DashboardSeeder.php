<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DashboardSeeder extends Seeder
{
    public function run()
    {
        /** ------------------------
         * Companies
         * -----------------------*/
        $companies = [
            [
                'name' => 'TechGlobal Inc.',
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'BevCo Ltd.',
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Internal',
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('companies')->insertBatch($companies);

        /** ------------------------
         * Users
         * -----------------------*/
        $users = [];
        for ($i = 1; $i <= 1240; $i++) {
            $users[] = [
                'name' => "User {$i}",
                'email' => "user{$i}@example.com",
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
            ];
        }

        $this->db->table('users')->insertBatch($users);

        /** ------------------------
         * Surveys
         * -----------------------*/
        $surveys = [
            [
                'title' => 'Global Software Usage',
                'survey_code' => 'SUR-2026-01',
                'company_id' => 1, // TechGlobal
                'target_responses' => 1000,
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'Beverage Preferences',
                'survey_code' => 'SUR-2026-02',
                'company_id' => 2, // BevCo
                'target_responses' => 100,
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'Q4 Employee Satisfaction',
                'survey_code' => 'SUR-2026-03',
                'company_id' => 3, // Internal
                'target_responses' => 500,
                'status' => 'draft',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('surveys')->insertBatch($surveys);

        /** ------------------------
         * Survey Responses
         * -----------------------*/
        $responses = [];

        // Survey 1 → 750 responses
        for ($i = 1; $i <= 750; $i++) {
            $responses[] = [
                'survey_id' => 1,
                'user_id' => rand(1, 1240),
                'submitted_at' => date('Y-m-d H:i:s'),
            ];
        }

        // Survey 2 → 20 responses
        for ($i = 1; $i <= 20; $i++) {
            $responses[] = [
                'survey_id' => 2,
                'user_id' => rand(1, 1240),
                'submitted_at' => date('Y-m-d H:i:s'),
            ];
        }

        $this->db->table('survey_responses')->insertBatch($responses);
    }
}
