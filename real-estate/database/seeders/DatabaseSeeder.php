<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Sample demonstration data is only seeded in local/testing environments.
     */
    public function run(): void
    {
        if (app()->environment('local', 'testing')) {
            $this->call(SamplePropertySeeder::class);
        }
    }
}
