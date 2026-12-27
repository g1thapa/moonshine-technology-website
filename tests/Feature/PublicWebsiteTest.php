<?php

namespace Tests\Feature;

use App\Models\ContentItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicWebsiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_loads(): void
    {
        $this->get('/')->assertOk()->assertSee('Engineering Smart Software')->assertSee('Allow analytics');
        $this->assertDatabaseCount('page_views', 0);
    }

    public function test_contact_form_saves_an_inquiry(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Test Visitor',
            'phone' => '9800000000',
            'company' => 'Test Organization',
            'service' => 'Custom Web / Laravel Software',
            'message' => 'Please contact me about a website project.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('contact_inquiries', [
            'name' => 'Test Visitor',
            'phone' => '9800000000',
            'status' => 'new',
        ]);
    }

    public function test_all_public_pages_and_sitemap_render(): void
    {
        foreach (['/about', '/products', '/services', '/clients', '/gallery', '/blog', '/contact', '/privacy-policy'] as $path) {
            $this->get($path)->assertOk();
        }

        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function test_published_cms_pages_products_and_articles_are_public(): void
    {
        ContentItem::create(['type' => 'page', 'title' => 'Test CMS Page', 'slug' => 'test-page', 'status' => 'published', 'body' => 'A page body.']);
        ContentItem::create(['type' => 'product', 'title' => 'Test Product', 'slug' => 'test-product', 'status' => 'published', 'excerpt' => 'A product summary.']);
        ContentItem::create(['type' => 'post', 'title' => 'Test Article', 'slug' => 'test-article', 'status' => 'published', 'excerpt' => 'An article summary.']);

        $this->get('/p/test-page')->assertOk()->assertSee('Test CMS Page');
        $this->get('/products/test-product')->assertOk()->assertSee('Test Product');
        $this->get('/blog/test-article')->assertOk()->assertSee('Test Article');
        $this->get('/sitemap.xml')->assertOk()->assertSee('/p/test-page')->assertSee('/products/test-product')->assertSee('/blog/test-article');
    }
}
