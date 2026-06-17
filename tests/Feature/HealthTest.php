<?php

namespace Tests\Feature;

use Tests\TestCase;

class HealthTest extends TestCase
{
    public function test_health_endpoint_returns_ok(): void
    {
        $response = $this->getJson('/api/v1/health');

        $response->assertOk()
            ->assertJsonStructure(['status']);
    }

    public function test_mood_options_are_public(): void
    {
        $response = $this->getJson('/api/v1/config/mood-options');

        $response->assertOk()
            ->assertJsonStructure(['categories']);
    }
}
