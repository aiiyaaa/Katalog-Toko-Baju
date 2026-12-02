<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Series;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    private function createSeries(string $slug = 'chic-blouse-series'): Series
    {
        return Series::create([
            'name' => 'Chic Blouse Series',
            'slug' => $slug,
            'description' => 'Koleksi blouse.',
        ]);
    }

    private function createProduct(Series $series, array $attributes = []): Product
    {
        return Product::create(array_merge([
            'series_id' => $series->id,
            'name' => 'Blouse Ruffle Putih',
            'slug' => 'blouse-ruffle-putih',
            'description' => 'Blouse putih dengan kerah ruffle.',
            'price' => 140000,
            'stock' => 5,
            'is_active' => true,
        ], $attributes));
    }

    public function test_home_page_lists_active_products_only(): void
    {
        $series = $this->createSeries();

        $this->createProduct($series);
        $this->createProduct($series, [
            'name' => 'Produk Nonaktif',
            'slug' => 'produk-nonaktif',
            'is_active' => false,
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Blouse Ruffle Putih');
        $response->assertDontSee('Produk Nonaktif');
    }

    public function test_catalog_can_filter_products_by_search(): void
    {
        $series = $this->createSeries();
        $this->createProduct($series);
        $this->createProduct($series, [
            'name' => 'Kemeja Panjang Hitam',
            'slug' => 'kemeja-panjang-hitam',
        ]);

        $response = $this->get('/katalog?search=kemeja');

        $response->assertOk();
        $response->assertSee('Kemeja Panjang Hitam');
        $response->assertDontSee('Blouse Ruffle Putih');
    }

    public function test_inactive_product_detail_is_not_accessible(): void
    {
        $series = $this->createSeries();
        $product = $this->createProduct($series, ['is_active' => false]);

        $this->get('/produk/'.$product->slug)->assertNotFound();
    }

    public function test_admin_area_requires_authentication(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }
}
