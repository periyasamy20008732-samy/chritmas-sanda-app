<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $names = ['Arun', 'Bala', 'Charan', 'Deepa', 'Eswar'];

        foreach ($names as $i => $name) {
            User::create([
                'name' => $name,
                'email' => strtolower($name).'@test.com',
                'employee_code' => 'EMP00'.($i + 1),
                'sanda_id' => 'S'.($i + 1),
                'password' => Hash::make('password'),
            ]);
        }
    }
}
