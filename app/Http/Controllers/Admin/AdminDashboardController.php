<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use App\Models\ContactInquiry;
use App\Models\ContentItem;
use App\Models\GalleryItem;
use App\Models\PageView;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $admin = AdminUser::find($request->session()->get('admin_user_id'));

        return view('admin.dashboard', [
            'admin' => $admin,
            'inquiries' => ContactInquiry::latest()->limit(8)->get(),
            'stats' => [
                'inquiries' => ContactInquiry::count(),
                'unread' => ContactInquiry::where('status', 'new')->count(),
                'content' => ContentItem::count(),
                'published' => ContentItem::where('status', 'published')->count(),
                'gallery' => GalleryItem::count(),
                'views' => PageView::where('viewed_at', '>=', now()->subDays(30))->count(),
            ],
        ]);
    }
}
