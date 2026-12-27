<?php

namespace Tests\Feature;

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
}
