<?php

namespace Tests\Feature;

use Tests\TestCase;

class SommeTest extends TestCase
{
    public function test_calculer_somme(): void
    {
        $response = $this->get('/Somme/3/5');

        $response->assertStatus(200);

        $response->assertSee('8');
    }
}