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
        // $emails = ['samqueen7202@gmail.com', 'samqueen7202@gmail.com', 'vignesh@test.com', 'karthik@test.com', 'praveen@test.com', 'arun@test.com', 'suresh@test.com', 'rajesh@test.com', 'kumar@test.com', 'mani@test.com'];
        // $mobiles = ['8925167743', '8925167744', '8925167745', '8925167746', '8925167747', '8925167748', '8925167749', '8925167750', '8925167751', '8925167752'];

        foreach ($names as $i => $name) {
            User::updateOrCreate(
                ['employee_code' => 'EMP00'.($i + 1)],
                [
                    'name' => $name,
                    'email' => 'samqueen7202@gmail.com',
                    'mobile' => '8925167743',
                    'sanda_id' => 'S'.($i + 1),
                    'password' => Hash::make('123456'),
                ]
            );
        }
    }
}
