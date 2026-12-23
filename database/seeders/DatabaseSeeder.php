<?php

namespace Database\Seeders;

use App\Models\Sanda;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Sanda::truncate();

        $names = ['samqueen7202', 'aathi'];
        $emails = ['samqueen7202@gmail.com', 'claudeuse2000@gmail.com'];
        // $mobiles = ['8925167743', '8925167744', '8925167745', '8925167746', '8925167747', '8925167748', '8925167749', '8925167750', '8925167751', '8925167752'];

        foreach ($names as $i => $name) {
            User::updateOrCreate(
                ['employee_code' => 'EMP00'.($i + 1)],
                [
                    'name' => $name,
                    'email' => $emails[$i],
                    'mobile' => '8925167743',
                    'sanda_id' => 'S'.($i + 1),
                    'password' => Hash::make('123456'),
                ]
            );
        }
    }
}
