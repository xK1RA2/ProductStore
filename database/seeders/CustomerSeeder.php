<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 30; $i++) {
            Customer::create([
                'name' => "Customer $i",
                'email' => "customer$i@example.com",
                'username' => "customer$i",
                'password' => Hash::make('password'), // All will have the same default password
            ]);
        }
    }
}
