<?php

namespace App\Http\Controllers;

use App\Models\ContentItem;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $products = ContentItem::published()->where('type', 'product')->get();
        $posts = ContentItem::published()->where('type', 'post')->get();
        $pages = ContentItem::published()->where('type', 'page')->get();

        return response()->view('sitemap', compact('products', 'posts', 'pages'))
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
