<?php

namespace Tests\Feature;

use Tests\TestCase;

class SommeTest extends TestCase
{
    public function test_somme(): void
    {
        // Arrange
        $x = 3;
        $y = 5;

        // Act
        $response = $this->get('/somme/' . $x . '/' . $y);

        // Assert
        $response->assertStatus(200);
        $response->assertSee('8');
    }
}