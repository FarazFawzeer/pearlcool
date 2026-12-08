<?php

namespace Database\Seeders;

use App\Models\PriceItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Creates the owner login and a starter price list.
     * Login: owner@pearlcool.lk / pearlcool123  — change it in Settings after the first login.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'owner@pearlcool.lk'],
            ['name' => 'Risman', 'password' => 'pearlcool123', 'email_verified_at' => now()]
        );

        if (PriceItem::count() === 0) {
            foreach ([
                ['12000btu Ac installation with service', 12000, null],
                ['18000btu Ac installation with service', 14000, null],
                ['24000btu Ac installation with service', 15000, null],
                ['Extra copper pipe with insulation and wire', 6000, 'Meter'],
                ['Outdoor bracket', 2500, null],
                ['Ac full service', 3500, null],
                ['Gas refill (top up)', 6500, null],
                ['Indoor PCB repair', null, null],
            ] as [$name, $price, $unit]) {
                PriceItem::create(compact('name', 'price', 'unit'));
            }
        }
    }
}
