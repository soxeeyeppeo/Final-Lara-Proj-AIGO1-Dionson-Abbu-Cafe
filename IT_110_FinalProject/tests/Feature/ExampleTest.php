<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_home_page_opens_the_login_page(): void
    {
        $this->get('/')->assertRedirect('/login');

        $this->followingRedirects()
            ->get('/')
            ->assertOk()
            ->assertSee('LearningCommons')
            ->assertSee('Library Management System')
            ->assertSee(route('register'));
    }

    public function test_logged_in_users_are_sent_to_the_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->followingRedirects()
            ->get('/')
            ->assertOk()
            ->assertSee('Dashboard');
    }
}
