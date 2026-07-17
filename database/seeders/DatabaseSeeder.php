<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Division;
use App\Models\Position;
use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Divisions
        $divIT = Division::create([
            'name' => 'IT Department',
            'description' => 'Mengelola infrastruktur IT, jaringan, dan pengembangan aplikasi.'
        ]);
        $divHR = Division::create([
            'name' => 'Human Resources',
            'description' => 'Mengelola rekrutmen, kepegawaian, pelatihan, dan administrasi.'
        ]);
        $divFinance = Division::create([
            'name' => 'Finance & Accounting',
            'description' => 'Mengelola keuangan, perpajakan, anggaran, dan penggajian.'
        ]);
        $divMarketing = Division::create([
            'name' => 'Marketing',
            'description' => 'Mengelola promosi, pemasaran, dan penjualan produk.'
        ]);

        // 2. Seed Positions
        $posManager = Position::create([
            'name' => 'Manager',
            'basic_salary' => 12000000.00,
            'transportation_allowance' => 1000000.00,
            'meal_allowance' => 500000.00
        ]);
        $posSupervisor = Position::create([
            'name' => 'Supervisor',
            'basic_salary' => 8000000.00,
            'transportation_allowance' => 700000.00,
            'meal_allowance' => 400000.00
        ]);
        $posStaff = Position::create([
            'name' => 'Staff',
            'basic_salary' => 6000000.00,
            'transportation_allowance' => 500000.00,
            'meal_allowance' => 300000.00
        ]);

        // 3. Seed Admin User
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@hris.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        // 4. Seed HRD User & Employee Profile
        $userHR = User::create([
            'name' => 'HRD Officer',
            'email' => 'hrd@hris.com',
            'password' => Hash::make('password'),
            'role' => 'hrd'
        ]);
        Employee::create([
            'user_id' => $userHR->id,
            'employee_code' => 'NIPHRD001',
            'name' => 'HRD Officer',
            'email' => 'hrd@hris.com',
            'phone' => '081234567890',
            'address' => 'Jl. HRD Pratama No. 10, Jakarta',
            'gender' => 'P',
            'joining_date' => '2023-01-15',
            'status' => 'aktif',
            'division_id' => $divHR->id,
            'position_id' => $posManager->id
        ]);

        // 5. Seed Karyawan User & Employee Profile
        $userKaryawan = User::create([
            'name' => 'Ahmad Karyawan',
            'email' => 'karyawan@hris.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan'
        ]);
        Employee::create([
            'user_id' => $userKaryawan->id,
            'employee_code' => 'NIPEMP001',
            'name' => 'Ahmad Karyawan',
            'email' => 'karyawan@hris.com',
            'phone' => '089876543210',
            'address' => 'Jl. Karyawan Sukses No. 22, Bandung',
            'gender' => 'L',
            'joining_date' => '2024-06-01',
            'status' => 'aktif',
            'division_id' => $divIT->id,
            'position_id' => $posStaff->id
        ]);
    }
}
