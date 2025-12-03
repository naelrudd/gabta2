<?php

namespace Database\Factories;

use App\Models\Session;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attendance>
 */
class AttendanceFactory extends Factory
{
    private static $usedCombinations = [];

    public function definition(): array
    {
        // Get all sessions and users
        $sessions = Session::all();
        $users = User::where('role', 'student')->get();

        if ($sessions->isEmpty()) {
            $sessions = collect([Session::factory()->create()]);
        }

        if ($users->isEmpty()) {
            $users = collect([User::factory()->create(['role' => 'student'])]);
        }

        // Find unique combination
        $attempts = 0;
        do {
            $session = $sessions->random();
            $user = $users->random();
            $key = "{$session->id}-{$user->id}";
            $attempts++;

            if ($attempts > 1000) {
                // Reset if too many attempts (prevents infinite loop)
                self::$usedCombinations = [];
                break;
            }
        } while (isset(self::$usedCombinations[$key]));

        self::$usedCombinations[$key] = true;
        $checkinAt = fake()->dateTimeBetween($session->start_at, $session->end_at);

        return [
            'session_id' => $session->id,
            'user_id' => $user->id,
            'status' => fake()->randomElement(['present', 'late']),
            'checkin_at' => $checkinAt,
            'source' => 'qr',
            'location_lat' => fake()->latitude(),
            'location_lng' => fake()->longitude(),
            'metadata' => null,
        ];
    }
}
