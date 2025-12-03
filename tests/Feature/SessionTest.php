<?php

namespace Tests\Feature;

use App\Models\Session;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_list_sessions(): void
    {
        Session::factory(5)->create();
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->getJson('/api/sessions');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data',
                'meta',
            ]);
    }

    public function test_teacher_can_create_session(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $token = $teacher->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->postJson('/api/sessions', [
                'session_name' => 'Session 1',
                'title' => 'Test Session',
                'description' => 'Test Description',
                'course_code' => 'CS101',
                'location' => 'Room A301',
                'start_at' => now()->addHours(1)->toISOString(),
                'end_at' => now()->addHours(3)->toISOString(),
            ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Session created successfully',
            ]);

        $this->assertDatabaseHas('class_sessions', [
            'title' => 'Test Session',
            'course_code' => 'CS101',
        ]);
    }

    public function test_student_cannot_create_session(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $token = $student->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->postJson('/api/sessions', [
                'title' => 'Test Session',
                'start_at' => now()->addHours(1)->toISOString(),
                'end_at' => now()->addHours(3)->toISOString(),
            ]);

        $response->assertStatus(403);
    }

    public function test_admin_can_delete_session(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $session = Session::factory()->create();
        $token = $admin->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->deleteJson("/api/sessions/{$session->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Session deleted successfully',
            ]);

        $this->assertDatabaseMissing('class_sessions', [
            'id' => $session->id,
        ]);
    }
}
