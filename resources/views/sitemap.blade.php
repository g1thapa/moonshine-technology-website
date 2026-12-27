<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach (['/', '/about', '/products', '/services', '/clients', '/gallery', '/blog', '/contact', '/privacy-policy'] as $path)
    <url><loc>{{ url($path) }}</loc><changefreq>weekly</changefreq><priority>{{ $path==='/' ? '1.0' : '0.7' }}</priority></url>
    @endforeach
    @foreach ($pages as $page)
    <url><loc>{{ route('pages.show', $page->slug) }}</loc><lastmod>{{ ($page->updated_at ?? now())->toAtomString() }}</lastmod><changefreq>monthly</changefreq><priority>0.6</priority></url>
    @endforeach
    @foreach ($products as $product)
    <url><loc>{{ route('products.show', $product->slug) }}</loc><lastmod>{{ ($product->updated_at ?? now())->toAtomString() }}</lastmod><changefreq>monthly</changefreq><priority>0.8</priority></url>
    @endforeach
    @foreach ($posts as $post)
    <url><loc>{{ route('blog.show', $post->slug) }}</loc><lastmod>{{ ($post->updated_at ?? now())->toAtomString() }}</lastmod><changefreq>monthly</changefreq><priority>0.7</priority></url>
    @endforeach
</urlset>
