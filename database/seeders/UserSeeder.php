<?php

namespace Database\Seeders;

use App\Models\User;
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
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $userRole = Role::firstOrCreate(['name' => 'user']);

        $admin = User::updateOrCreate(
            ['email' => 'admin@lokalhub.id'],
            [
                'name' => 'Administrator LokalHub',
                'password' => Hash::make('password'),
            ]
        );
        $admin->assignRole($adminRole);

        $user = User::updateOrCreate(
            ['email' => 'user@lokalhub.id'],
            [
                'name' => 'Warga Lokal',
                'password' => Hash::make('password'),
            ]
        );
        $user->assignRole($userRole);
    }
}
