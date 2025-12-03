<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Session;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_submit_attendance(): void
    {
        $user = User::factory()->create(['role' => 'student']);
        $session = Session::factory()->create([
            'start_at' => now()->subMinutes(10),
            'end_at' => now()->addHours(2),
            'qr_mode' => 'static',
        ]);

        $token = $user->createToken('test-token')->plainTextToken;
        $qrToken = $session->qr_token;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->postJson('/api/attendance/submit', [
                'session_id' => $session->id,
                'qr_token' => $qrToken,
                'source' => 'qr',
            ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Attendance recorded successfully',
            ]);

        $this->assertDatabaseHas('attendances', [
            'session_id' => $session->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_user_cannot_submit_duplicate_attendance(): void
    {
        $user = User::factory()->create(['role' => 'student']);
        $session = Session::factory()->create([
            'start_at' => now()->subMinutes(10),
            'end_at' => now()->addHours(2),
            'qr_mode' => 'static',
        ]);

        Attendance::factory()->create([
            'session_id' => $session->id,
            'user_id' => $user->id,
        ]);

        $token = $user->createToken('test-token')->plainTextToken;
        $qrToken = $session->qr_token;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->postJson('/api/attendance/submit', [
                'session_id' => $session->id,
                'qr_token' => $qrToken,
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['session_id']);
    }

    public function test_teacher_can_view_session_attendances(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $session = Session::factory()->create();

        // Create 5 unique students for this session
        $students = User::factory(5)->create(['role' => 'student']);
        foreach ($students as $student) {
            Attendance::factory()->create([
                'session_id' => $session->id,
                'user_id' => $student->id,
            ]);
        }

        $token = $teacher->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->getJson("/api/attendance/session/{$session->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => ['id', 'user', 'status', 'checkin_at'],
                ],
            ]);
    }
}
