<?php

namespace Database\Seeders;

use App\Models\Sanda;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Sanda::truncate();
        Schema::enableForeignKeyConstraints();
    }
}
