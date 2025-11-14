<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Admin;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class BackofficeTest extends TestCase
{
    use RefreshDatabase, WithoutMiddleware;

    public function test_ver_la_pagina_de_login()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_iniciar_sesion_con_admin_valido()
    {
        $admin = Admin::factory()->create([
            'email' => 'uru.nacho12@gmail.com',
            'password' => bcrypt('123'),
        ]);

        $this->actingAs($admin, 'web');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_ver_el_listado_de_posts_despues_de_iniciar_sesion()
    {
        $admin = Admin::factory()->create([
            'email' => 'uru.nacho12@gmail.com',
            'password' => bcrypt('123'),
        ]);

        $this->actingAs($admin, 'web');

        Post::factory()->count(3)->create([
            'author' => 'Ignacio',
        ]);

        $response = $this->get('/posts');
        $response->assertStatus(200);
        $this->assertDatabaseCount('posts', 3);
    }

    public function test_crear_un_post_desde_el_backoffice()
    {
        $admin = Admin::factory()->create([
            'email' => 'uru.nacho12@gmail.com',
            'password' => bcrypt('123'),
        ]);

        $this->actingAs($admin, 'web');

        $this->assertDatabaseCount('posts', 0);

        $response = $this->post('/posts', [
            'title' => 'Test Post',
            'author' => 'Ignacio',
            'content' => 'Contenido de prueba',
        ]);

        $response->assertStatus(302);

        $this->assertDatabaseHas('posts', [
            'title' => 'Test Post',
            'author' => 'Ignacio',
        ]);
    }
}
