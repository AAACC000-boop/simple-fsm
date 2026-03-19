<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\Engineer;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default admin account
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Create sample customers
        Customer::create([
            'name' => 'ABC Company',
            'location' => '123 Main St, City A',
            'contact_person' => 'John Doe',
            'contact_info' => '123-456-7890',
        ]);

        Customer::create([
            'name' => 'XYZ Corporation',
            'location' => '456 Oak Ave, City B',
            'contact_person' => 'Jane Smith',
            'contact_info' => '987-654-3210',
        ]);

        Customer::create([
            'name' => 'Tech Solutions Inc.',
            'location' => '789 Pine Rd, City C',
            'contact_person' => 'Mike Johnson',
            'contact_info' => '555-123-4567',
        ]);

        // Create sample engineers with user accounts
        $engineersData = [
            ['name' => 'Engineer One', 'level' => 1, 'email' => 'engineer1@example.com'],
            ['name' => 'Engineer Two', 'level' => 2, 'email' => 'engineer2@example.com'],
            ['name' => 'Engineer Three', 'level' => 3, 'email' => 'engineer3@example.com'],
            ['name' => 'Engineer Four', 'level' => 4, 'email' => 'engineer4@example.com'],
            ['name' => 'Engineer Five', 'level' => 5, 'email' => 'engineer5@example.com'],
        ];

        foreach ($engineersData as $engineerData) {
            $user = User::create([
                'name' => $engineerData['name'],
                'email' => $engineerData['email'],
                'password' => Hash::make('password123'),
                'role' => 'engineer',
            ]);

            Engineer::create([
                'user_id' => $user->id,
                'name' => $engineerData['name'],
                'level' => $engineerData['level'],
                'contact_info' => $engineerData['email'],
            ]);
        }

        // Create sample tickets
        Ticket::create([
            'customer_id' => 1,
            'engineer_id' => 1,
            'title' => 'Printer Not Working',
            'content' => 'The office printer is not printing documents correctly.',
            'required_level' => 1,
            'status' => 'pending',
        ]);

        Ticket::create([
            'customer_id' => 2,
            'engineer_id' => 2,
            'title' => 'Network Connectivity Issue',
            'content' => 'Several computers are experiencing intermittent network connectivity.',
            'required_level' => 2,
            'status' => 'in_progress',
            'start_time' => now(),
        ]);

        Ticket::create([
            'customer_id' => 3,
            'engineer_id' => 3,
            'title' => 'Software Installation',
            'content' => 'Need to install new software on 10 workstations.',
            'required_level' => 3,
            'status' => 'completed',
            'start_time' => now()->subHours(2),
            'end_time' => now(),
            'solution' => 'Successfully installed the software on all workstations. Tested and verified functionality.',
        ]);
    }
}
