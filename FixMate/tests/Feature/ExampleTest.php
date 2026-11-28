<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    


    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $this->assertSame(1, substr_count($response->getContent(), 'aria-labelledby="fm-hero-title"'));
        $this->assertSame(1, substr_count($response->getContent(), '<main class="fixmate-home" id="main-content">'));
        $response->assertSee('assets/fixmate/hero.mp4');
        $this->get('/index')->assertRedirect('/');
    }
}
