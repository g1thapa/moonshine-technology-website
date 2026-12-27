<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentItem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminContentController extends Controller
{
    private const TYPES = [
        'pages' => 'page',
        'products' => 'product',
        'services' => 'service',
        'clients' => 'client',
        'projects' => 'project',
        'testimonials' => 'testimonial',
        'posts' => 'post',
    ];

    private function type(string $type): string
    {
        abort_unless(isset(self::TYPES[$type]), 404);
        return self::TYPES[$type];
    }

    public function index(string $type): View
    {
        $contentType = $this->type($type);
        $items = ContentItem::where('type', $contentType)->latest()->paginate(15);

        return view('admin.content.index', compact('items', 'type', 'contentType'));
    }

    public function create(string $type): View
    {
        $this->type($type);
        return view('admin.content.form', ['item' => new ContentItem(), 'type' => $type]);
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        $contentType = $this->type($type);
        $data = $this->validated($request, $contentType);
        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('content', 'public');
        }
        $data['type'] = $contentType;
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        ContentItem::create($data);

        return redirect()->route('admin.content.index', $type)->with('success', 'Content created successfully.');
    }

    public function edit(string $type, ContentItem $item): View
    {
        $contentType = $this->type($type);
        abort_unless($item->type === $contentType, 404);
        return view('admin.content.form', compact('item', 'type'));
    }

    public function update(Request $request, string $type, ContentItem $item): RedirectResponse
    {
        $contentType = $this->type($type);
        abort_unless($item->type === $contentType, 404);
        $data = $this->validated($request, $contentType, $item);
        if ($request->hasFile('featured_image')) {
            if ($item->featured_image) Storage::disk('public')->delete($item->featured_image);
            $data['featured_image'] = $request->file('featured_image')->store('content', 'public');
        }
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $item->update($data);

        return redirect()->route('admin.content.index', $type)->with('success', 'Content updated successfully.');
    }

    public function destroy(string $type, ContentItem $item): RedirectResponse
    {
        $contentType = $this->type($type);
        abort_unless($item->type === $contentType, 404);
        if ($item->featured_image) Storage::disk('public')->delete($item->featured_image);
        $item->delete();

        return redirect()->route('admin.content.index', $type)->with('success', 'Content deleted.');
    }

    private function validated(Request $request, string $contentType, ?ContentItem $item = null): array
    {
        $request->merge(['slug' => $request->input('slug') ?: Str::slug((string) $request->input('title'))]);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'string', 'max:220', Rule::unique('content_items', 'slug')->where('type', $contentType)->ignore($item?->id)],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['nullable', 'string', 'max:50000'],
            'category' => ['nullable', 'string', 'max:120'],
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'demo_url' => ['nullable', 'url', 'max:500'],
            'features' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
            'seo_title' => ['nullable', 'string', 'max:200'],
            'seo_description' => ['nullable', 'string', 'max:320'],
            'canonical_url' => ['nullable', 'url', 'max:500'],
            'robots_index' => ['nullable', 'boolean'],
        ]);

        $data['features'] = collect(preg_split('/\\r\\n|\\r|\\n/', $data['features'] ?? ''))
            ->map(fn ($feature) => trim($feature))->filter()->values()->all();
        $data['robots_index'] = $request->boolean('robots_index');

        return $data;
    }
}
