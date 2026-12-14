<?php

namespace Database\Seeders;

use App\Models\NgoAdministrator;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class NgoAdminSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::create([
            'name' => 'Dr. Siti Nurhaliza (NGO Admin)',
            'email' => 'admin@auticomm.test',
            'password' => Hash::make('Admin1234'),
            'role' => 'NGO Administrator',
            'account_status' => 'Active',
        ]);

        NgoAdministrator::create([
            'user_id' => $adminUser->id,
            'full_name' => 'Dr. Siti Nurhaliza Binti Rahman',
            'staff_no' => 'NGO-2026-001',
            'ngo_organization' => 'AutiComm Early Intervention NGO',
            'mobile_no' => '012-3456789',
            'department' => 'Early Screening & Clinical Support',
        ]);
    }
}