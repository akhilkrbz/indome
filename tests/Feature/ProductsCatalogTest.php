<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProductsCatalogTest extends TestCase
{
    public function test_products_catalog_page_loads_with_the_pdf(): void
    {
        $response = $this->get('/products-catalog');

        $response->assertOk();
        $response->assertSee('products-catalog/indome-furnitures-products.pdf');
    }
}
