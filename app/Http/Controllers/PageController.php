<?php

namespace App\Http\Controllers;

use App\Models\ContentItem;
use App\Models\GalleryItem;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'products' => ContentItem::published()->where('type', 'product')->latest()->limit(4)->get(),
            'services' => ContentItem::published()->where('type', 'service')->latest()->limit(6)->get(),
        ]);
    }

    public function about(): View
    {
        $page = ContentItem::published()->where('type', 'page')->where('slug', 'about')->first();
        return view('pages.about', compact('page'));
    }

    public function products(): View
    {
        $products = ContentItem::published()->where('type', 'product')->orderBy('created_at')->get();
        return view('pages.products', compact('products'));
    }

    public function product(string $slug): View
    {
        $item = ContentItem::published()->where('type', 'product')->where('slug', $slug)->firstOrFail();
        return view('pages.content-detail', ['item' => $item, 'kind' => 'Product']);
    }

    public function post(string $slug): View
    {
        $item = ContentItem::published()->where('type', 'post')->where('slug', $slug)->firstOrFail();
        return view('pages.content-detail', ['item' => $item, 'kind' => 'Article']);
    }

    public function services(): View
    {
        $services = ContentItem::published()->where('type', 'service')->orderBy('created_at')->get();
        return view('pages.services', compact('services'));
    }

    public function clients(): View
    {
        $clients = ContentItem::published()->where('type', 'client')->orderBy('created_at')->get();
        $projects = ContentItem::published()->where('type', 'project')->orderBy('created_at')->get();
        return view('pages.clients', compact('clients', 'projects'));
    }

    public function gallery(): View
    {
        $gallery = GalleryItem::where('is_published', true)->orderBy('sort_order')->latest()->paginate(24);
        return view('pages.gallery', compact('gallery'));
    }

    public function blog(): View
    {
        $posts = ContentItem::published()->where('type', 'post')->latest('published_at')->paginate(12);
        return view('pages.blog', compact('posts'));
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function privacy(): View
    {
        return view('pages.privacy-policy');
    }
}
