<?php

namespace App\Http\Controllers;

use App\Models\ContentItem;
use Illuminate\Contracts\View\View;

class SitemapController extends Controller
{
    public function __invoke(): View
    {
        $products = ContentItem::published()->where('type', 'product')->get();
        $posts = ContentItem::published()->where('type', 'post')->get();

        return response()->view('sitemap', compact('products', 'posts'))
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
