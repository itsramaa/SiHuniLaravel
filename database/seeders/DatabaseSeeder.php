<?php

namespace Database\Seeders;

use App\Models\Contract;
use App\Models\Invoice;
use App\Models\Merchant;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create multiple instances of each model
        User::factory(10)->create();
        Merchant::factory(10)->create();
        Property::factory(10)->create();
        Room::factory(10)->create();
        Contract::factory(10)->create();
        Tenant::factory(10)->create();
        Invoice::factory(10)->create();
        Payment::factory(10)->create();
    }
}
