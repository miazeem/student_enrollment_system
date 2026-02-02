<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_page_redirects_to_login_when_not_authenticated()
    {
        $response = $this->get('/students');

        $response->assertRedirect('/login');
    }

    public function test_students_page_is_accessible_when_authenticated()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/students');

        $response->assertStatus(200);
    }

    public function test_enrollments_create_page_redirects_to_login()
    {
        $response = $this->get('/enrollments/create');

        $response->assertRedirect('/login');
    }
}
