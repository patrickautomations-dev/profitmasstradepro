<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_marketing_pages_include_social_preview_metadata_and_favicon(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('property="og:image"', false)
            ->assertSee('images/profitmasstradepro-share.png', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('favicon.ico', false);
    }

    public function test_the_homepage_navbar_shows_a_signed_in_user_menu(): void
    {
        $this->withSession([
            'profitmasstradepro_user' => [
                'name' => 'Jane Doe',
                'email' => 'jane@example.com',
            ],
        ])
            ->get('/')
            ->assertOk()
            ->assertSee('Signed in')
            ->assertSee('Jane')
            ->assertSee('Log out');
    }

    public function test_unknown_routes_render_the_dedicated_404_page(): void
    {
        $this->get('/this-page-does-not-exist')
            ->assertNotFound()
            ->assertSee('This page drifted out of Profit Mass Trade Pro.');
    }
}
