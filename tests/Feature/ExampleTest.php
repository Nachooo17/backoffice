<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function la_pagina_de_login_responde_ok()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }
}
