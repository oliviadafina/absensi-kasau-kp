<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure Roles exist
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $staffRole = Role::firstOrCreate(['name' => 'staff']);
        $resepsionisRole = Role::firstOrCreate(['name' => 'resepsionis']); // Restore Resepsionis Role
        
        // 1. Create Admin (Essential)
        $admin = User::updateOrCreate([
            'email' => 'admin@gmail.com'
        ], [
            'name' => 'Admin',
            'position' => 'Admin',
            'department' => 'IT',
            'password' => Hash::make('admin@kasau'),
            'gaji_pokok' => 0,
            'tunjangan' => 0,
        ]);
        $admin->syncRoles($adminRole);

        // 2. Create Dummy Employees for Demo
        $employees = [
            ['name' => 'Resepsionis', 'email' => 'resepsionis@gmail.com', 'dept' => 'Sec', 'pass' => 'resepsionis@kasau', 'role' => 'resepsionis', 'gaji' => 100000, 'tunjangan' => 20000],
            ['name' => 'Olivia', 'email' => 'olivia@gmail.com', 'dept' => 'Staff', 'pass' => 'olivia@kasau', 'role' => 'staff', 'gaji' => 100000, 'tunjangan' => 20000],
        ];

        foreach ($employees as $emp) {
            $user = User::updateOrCreate([
                'email' => $emp['email']
            ], [
                'name' => $emp['name'],
                'position' => isset($emp['role']) && $emp['role'] == 'resepsionis' ? 'Resepsionis' : 'Karyawan',
                'department' => $emp['dept'],
                'password' => Hash::make($emp['pass']),
                'gaji_pokok' => $emp['gaji'],
                'tunjangan' => $emp['tunjangan'],
            ]);
            
            $roleName = $emp['role'] ?? 'staff';
            $user->syncRoles($roleName);
        }

        $this->command->info('Seed completed: Admin + Resepsionis + Olivia created.');
    }
}