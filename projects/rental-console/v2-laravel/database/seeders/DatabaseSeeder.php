<?php
// Entry point for demo data. Run only after importing the existing rental schema.
namespace Database\Seeders;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RentalDemoSeeder::class);
    }
}