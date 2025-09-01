<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(TeethTableSeeder::class);
        $this->call(StatusesTableSeeder::class);
        $this->call(ServicesTableSeeder::class);
        $this->call(ServiceCategoriesTableSeeder::class);
        $this->call(ServiceOptionGroupsTableSeeder::class);
        $this->call(ServiceOptionsTableSeeder::class);
        $this->call(LabServicesTableSeeder::class);
    }
}
