<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ProductShowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    #[Test]
    public function softopharma_product_links_to_the_live_product_website(): void
    {
        $product = Product::query()->where('slug', 'pharmacy-management-system')->firstOrFail();

        $this->assertSame('SoftoPharma', $product->name);
        $this->assertSame('https://softopharma.digiprosoft.com/', $product->website_url);

        $this->get('/products/pharmacy-management-system')
            ->assertOk()
            ->assertSee('SoftoPharma')
            ->assertSee('https://softopharma.digiprosoft.com/', false)
            ->assertSee('Visit SoftoPharma')
            ->assertSee('Live product website')
            ->assertSee('Request a Demo');
    }

    #[Test]
    public function products_without_a_website_url_keep_the_standard_demo_cta(): void
    {
        $product = Product::query()->where('slug', 'hotel-management-system')->firstOrFail();

        $this->assertNull($product->website_url);

        $this->get('/products/hotel-management-system')
            ->assertOk()
            ->assertSee('Request a Demo')
            ->assertSee('Get a Quote')
            ->assertDontSee('Visit '.$product->name);
    }

    #[Test]
    public function the_ecommerce_presentation_runs_under_the_content_security_policy(): void
    {
        $this->get('/products/ecommerce-platform')
            ->assertOk()
            ->assertSee(route('presentations.ecommerce-platform'), false)
            ->assertSee('View presentation');

        $response = $this->get(route('presentations.ecommerce-platform'))
            ->assertOk()
            ->assertSee('Steadfast ও Pathao কুরিয়ার')
            ->assertSee('noindex,follow', false);

        preg_match("/'nonce-([^']+)'/", (string) $response->headers->get('Content-Security-Policy'), $nonce);

        $this->assertNotEmpty($nonce);
        $response->assertSee('<script nonce="'.$nonce[1].'">', false);
    }

    #[Test]
    public function products_without_a_presentation_do_not_link_to_one(): void
    {
        $this->get('/products/hotel-management-system')
            ->assertOk()
            ->assertDontSee('View presentation');
    }

    #[Test]
    public function bangla_visitors_see_the_translated_product_content(): void
    {
        $this->withSession(['locale' => 'bn'])
            ->get('/products/ecommerce-platform')
            ->assertOk()
            ->assertSee('ই-কমার্স প্ল্যাটফর্ম')
            ->assertSee('Steadfast ও Pathao কুরিয়ার বুকিং')
            ->assertSee('কোন কোন কুরিয়ার সাপোর্ট করে?')
            ->assertSee('সমস্যা আর আমাদের সমাধান')
            ->assertDontSee('Steadfast & Pathao courier booking');
    }

    #[Test]
    public function english_visitors_keep_the_english_product_content(): void
    {
        $this->withSession(['locale' => 'en'])
            ->get('/products/ecommerce-platform')
            ->assertOk()
            ->assertSee('Steadfast & Pathao courier booking')
            ->assertDontSee('ই-কমার্স প্ল্যাটফর্ম');
    }

    #[Test]
    public function blank_bangla_fields_fall_back_to_english(): void
    {
        $product = Product::query()->where('slug', 'hotel-management-system')->firstOrFail();
        $product->update(['translations' => ['bn' => ['name' => 'হোটেল ম্যানেজমেন্ট সিস্টেম', 'tagline' => '']]]);

        $this->withSession(['locale' => 'bn'])
            ->get('/products/hotel-management-system')
            ->assertOk()
            ->assertSee('হোটেল ম্যানেজমেন্ট সিস্টেম')
            ->assertSee($product->tagline)
            ->assertSee($product->short_description);

        $this->assertSame('Hotel Management System', $product->fresh()->name);
    }
}
