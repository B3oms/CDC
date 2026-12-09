<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Seed the roles and admin user.
     */
    public function run(): void
    {
        $roles = [
            'Admin' => 'System Administrator — full access',
            'Staff' => 'Relief Operations Staff — can add households, manage events',
            'Barangay Partner' => 'Barangay Officials — portal access, evacuee submission',
            'Beneficiary' => 'Relief Recipient — view own records, submit feedback',
            'Volunteer' => 'Volunteer worker — limited operational access',
        ];

        foreach ($roles as $name => $description) {
            Role::updateOrCreate(['name' => $name], ['description' => $description]);
        }

        $adminRole = Role::where('name', 'Admin')->firstOrFail();

        User::updateOrCreate(
            ['email' => 'admin@spup.edu.ph'],
            [
                'role_id' => $adminRole->id,
                'barangay_id' => null,
                'first_name' => 'Admin',
                'last_name' => 'User',
                'contact_number' => '09000000000',
                'position' => 'Chairman',
                'organization' => 'CDC',
                'status' => 'active',
                'password' => Hash::make('Admin@12345'),
            ]
        );
    }
}
