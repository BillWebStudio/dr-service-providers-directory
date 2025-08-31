<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

use Database\Seeders\CategoriesSeeder;
use Database\Seeders\ServiceProvidersSeeder;

class DirectoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_index(): void
    {
        $this->seed([
            CategoriesSeeder::class,
            ServiceProvidersSeeder::class,
        ]);

        $response = $this->get(route('home'));

        //$response->assertStatus(200);
        $response->assertOk();
    }


    public function test_profile(): void
    {
        $this->seed([
            CategoriesSeeder::class,
            ServiceProvidersSeeder::class,
        ]);

        $response = $this->get(route('profile', [1]));

        //$response->assertStatus(200);
        $response->assertOk();
    }
}
