<?php

namespace App\Http\Controllers;

use App\Models\ContentItem;
use App\Models\GalleryItem;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $products = ContentItem::published()->where('type', 'product')->latest()->limit(4)->get();

        if ($products->isEmpty()) {
            $products = collect([
                (object) ['title' => 'Digital Nagarik Wadapatra', 'category' => 'E-Governance', 'excerpt' => 'Multi-municipality cloud portal and Android TV/Kiosk app with service fee directories, Nepali audio-video guides, representative profiles, scrolling notices, offline caching and QR mobile viewing.'],
                (object) ['title' => 'Hospital Medicine Rate & Stock Display', 'category' => 'Healthcare', 'excerpt' => 'Digital pharmacy display for medicine stock, MRP, hospital discounted rates, automated discount percentages and QR lookup on waiting screens.'],
                (object) ['title' => 'Transport & Fleet Accounting ERP', 'category' => 'Transport & ERP', 'excerpt' => 'Trip-wise and truck-wise profit tracking, freight billing, diesel mileage logs, driver advances, party ledgers, cheque clearing and EMI reports.'],
                (object) ['title' => 'Digital MRP & Thermal Label System', 'category' => 'Retail & Signage', 'excerpt' => 'Broadcast live product price lists to store displays and customer smartphones via QR codes, with thermal MRP barcode sticker printing.'],
            ]);
        }

        return view('pages.home', [
            'products' => $products,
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

    public function page(string $slug): View
    {
        $item = ContentItem::published()->where('type', 'page')->where('slug', $slug)->firstOrFail();
        return view('pages.content-detail', ['item' => $item, 'kind' => 'Page']);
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
