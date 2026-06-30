<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_products()
    {
        $user = User::factory()->create();

        Product::factory()->count(5)->create();

        $response = $this->actingAs($user)
            ->get('/products');

        $response->assertStatus(200);
    }

    public function test_guest_redirected_to_login()
    {
        $response = $this->get('/products');

        $response->assertRedirect('/login');
    }

    public function test_can_create_product()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->post('/products', [
                'name' => 'Laptop Asus',
                'description' => 'Gaming',
                'price' => 15000000,
                'stock' => 5,
                'category' => 'Elektronik',
            ]);

        $response->assertRedirect('/products');

        $this->assertDatabaseHas('products', [
            'name' => 'Laptop Asus',
        ]);
    }

    public function test_validation_required_name()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->post('/products', [
                'name' => '',
                'price' => 1000,
                'stock' => 5,
                'category' => 'Elektronik',
            ]);

        $response->assertSessionHasErrors('name');
    }
}
