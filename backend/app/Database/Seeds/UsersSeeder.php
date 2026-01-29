<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UsersSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name'       => 'Admin User',
                'email'      => 'admin@example.com',
                'password'   => password_hash('Admin@123', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'status'     => 1,
            ],
            [
                'name'       => 'John Doe',
                'email'      => 'john@example.com',
                'password'   => password_hash('John@123', PASSWORD_DEFAULT),
                'role'       => 'user',
                'status'     => 1,
            ],
        ];

        // Using Query Builder
        foreach ($data as $user) {
            $this->db->table('users')->insert($user);
        }
    }
}
