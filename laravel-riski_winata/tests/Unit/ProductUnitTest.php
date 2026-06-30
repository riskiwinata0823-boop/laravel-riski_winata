<?php

namespace Tests\Unit;

use App\Models\Product;
use PHPUnit\Framework\TestCase;

class ProductUnitTest extends TestCase
{
    public function test_product_has_name()
    {
        $product = new Product([
            'name' => 'Laptop',
        ]);

        $this->assertEquals('Laptop', $product->name);
    }

    public function test_stock_is_integer()
    {
        $product = new Product([
            'stock' => 10,
        ]);

        $this->assertIsInt($product->stock);
    }
}
