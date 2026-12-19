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
        $names = ['sai', 'nandhini', 'sai'];

        foreach ($names as $i => $name) {
            User::updateOrCreate(
                ['employee_code' => 'EMP00'.($i + 1)],
                [
                    'name' => $name,
                    'email' => strtolower($name).'@test.com',
                    'sanda_id' => 'S'.($i + 1),
                    'password' => Hash::make('123456'),
                ]
            );
        }
    }
}
