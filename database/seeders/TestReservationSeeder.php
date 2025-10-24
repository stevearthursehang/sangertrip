<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Location;
use App\Models\GuestProfile;
use App\Models\Guide;
use App\Models\Hotel;
use App\Models\HotelRoomType;
use App\Models\Porter;
use App\Models\Boat;

class TestReservationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create test data for reservation form testing
        Location::firstOrCreate(['name' => 'Test Location'], ['description' => 'Test location for reservations']);
        $user = \App\Models\User::firstOrCreate(['email' => 'test@example.com'], [
            'name' => 'Test Guest',
            'password' => bcrypt('password'),
        ]);
        GuestProfile::firstOrCreate(['user_id' => $user->id], [
            'full_name' => 'Test Guest',
            'ktp_number' => '1234567890123456',
        ]);
        $guideUser = \App\Models\User::firstOrCreate(['email' => 'guide@example.com'], [
            'name' => 'Test Guide',
            'password' => bcrypt('password'),
        ]);
        Guide::firstOrCreate(['user_id' => $guideUser->id], [
            'price_per_group' => 50000,
            'max_guests' => 10,
            'is_verified' => true,
        ]);
        $hotel = Hotel::firstOrCreate(['name' => 'Test Hotel'], [
            'is_verified' => true
        ]);
        HotelRoomType::firstOrCreate(['hotel_id' => $hotel->id, 'name' => 'Standard Room'], [
            'capacity' => 2,
            'base_price' => 100000
        ]);
        Porter::firstOrCreate(['name' => 'Test Porter'], [
            'daily_rate' => 25000
        ]);
        Boat::firstOrCreate(['boat_name' => 'Test Boat'], [
            'owner_name' => 'Test Owner',
            'capacity' => 10,
            'price_per_day' => 150000,
            'is_verified' => true
        ]);
    }
}
