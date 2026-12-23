<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $names = ['samy', 'aathi', 'vignesh', 'karthik', 'praveen', 'arun', 'suresh', 'rajesh', 'kumar', 'mani'];

        foreach ($names as $i => $name) {
            User::updateOrCreate(
                ['employee_code' => 'EMP00'.($i + 1)],
                [
                    'name' => $name,
                    'email' => strtolower($name).'@test.com',
                    'mobile' => '8925167743',
                    'sanda_id' => 'S'.($i + 1),
                    'password' => Hash::make('123456'),
                ]
            );
        }
    }
}
