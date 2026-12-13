<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_cannot_login_to_or_access_admin_area(): void
    {
        $participant = User::factory()->create([
            'role' => 'participant',
            'password' => 'CorrectPassword123',
        ]);

        $this->post(route('admin.login.store'), [
            'email' => $participant->email,
            'password' => 'CorrectPassword123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->actingAs($participant)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_login_and_open_all_admin_modules(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'password' => 'CorrectPassword123',
        ]);

        $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'CorrectPassword123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        foreach ([
            'admin.dashboard',
            'admin.users.index',
            'admin.courses.index',
            'admin.sessions.index',
            'admin.materials.index',
            'admin.enrollments.index',
        ] as $route) {
            $this->get(route($route))->assertOk();
        }
    }

    public function test_admin_can_create_teacher_course_session_and_youtube_material(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $this->post(route('admin.users.store'), [
            'name' => 'Raka Pratama',
            'email' => 'raka@example.test',
            'role' => 'teacher',
            'password' => 'SecurePass12345',
            'password_confirmation' => 'SecurePass12345',
        ])->assertRedirect(route('admin.users.index'));

        $teacher = User::where('email', 'raka@example.test')->firstOrFail();
        $this->assertSame('teacher', $teacher->role);

        $this->post(route('admin.courses.store'), [
            'title' => 'Fundamental Data Analytics',
            'teacher_id' => $teacher->id,
            'summary' => 'Dasar analisis data.',
        ])->assertRedirect(route('admin.courses.index'));

        $course = Course::where('title', 'Fundamental Data Analytics')->firstOrFail();

        $this->post(route('admin.sessions.store'), [
            'course_id' => $course->id,
            'title' => 'Session Pagi',
            'scheduled_at' => '2030-01-10T09:00',
        ])->assertRedirect(route('admin.sessions.index'));

        $this->post(route('admin.materials.store'), [
            'course_id' => $course->id,
            'title' => 'Pengantar video',
            'provider' => 'youtube',
            'embed_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        ])->assertRedirect(route('admin.materials.index'));

        $this->assertDatabaseHas('course_materials', [
            'course_id' => $course->id,
            'provider' => 'youtube',
            'embed_url' => 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ',
        ]);
    }

    public function test_teacher_assigned_to_a_course_cannot_be_downgraded(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $teacher = User::factory()->create(['role' => 'teacher']);
        Course::create([
            'teacher_id' => $teacher->id,
            'title' => 'Course Terikat',
            'slug' => 'course-terikat',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.users.update', $teacher), [
                'name' => $teacher->name,
                'email' => $teacher->email,
                'role' => 'participant',
            ])
            ->assertSessionHasErrors('role');

        $this->assertDatabaseHas('users', ['id' => $teacher->id, 'role' => 'teacher']);
    }
}