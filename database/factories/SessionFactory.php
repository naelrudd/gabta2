<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Session>
 */
class SessionFactory extends Factory
{
    public function definition(): array
    {
        $startAt = fake()->dateTimeBetween('now', '+1 month');
        $endAt = (clone $startAt)->modify('+2 hours');
        $qrMode = fake()->randomElement(['static', 'dynamic', 'location', 'wifi', 'combined']);

        $data = [
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'course_code' => 'CS' . fake()->numberBetween(100, 999),
            'location' => 'Room ' . fake()->randomElement(['A', 'B', 'C']) . fake()->numberBetween(100, 999),
            'start_at' => $startAt,
            'end_at' => $endAt,
            'qr_mode' => $qrMode,
            'qr_token' => Str::random(32),
            'qr_refresh_interval' => fake()->randomElement([30, 60, 120, 300]),
            'created_by' => User::where('role', 'teacher')->inRandomOrder()->first()?->id ?? User::factory()->create(['role' => 'teacher'])->id,
        ];

        // Add location data for location-based modes
        if (in_array($qrMode, ['location', 'combined'])) {
            $data['location_lat'] = fake()->latitude(-6.5, -6.0); // Jakarta area
            $data['location_lng'] = fake()->longitude(106.5, 107.0);
            $data['location_radius'] = fake()->randomElement([25, 50, 100]);
        }

        // Add WiFi data for wifi-based modes
        if (in_array($qrMode, ['wifi', 'combined'])) {
            $data['allowed_wifi_ssids'] = fake()->randomElements([
                'GABTA-WiFi',
                'Campus-Network',
                'University-WiFi',
                'Lab-A301',
            ], fake()->numberBetween(1, 3));
        }

        return $data;
    }
}
