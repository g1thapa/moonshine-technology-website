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
        $permissions = $admin?->permissions ?? [];
        $isSuperAdmin = $admin?->role === 'super_admin';
        $canInquiries = $isSuperAdmin || in_array('*', $permissions, true) || in_array('inquiries.manage', $permissions, true);
        $canAnalytics = $isSuperAdmin || in_array('*', $permissions, true) || in_array('analytics.view', $permissions, true);
        $canContent = $isSuperAdmin || in_array('*', $permissions, true) || in_array('content.manage', $permissions, true);
        $canGallery = $isSuperAdmin || in_array('*', $permissions, true) || in_array('gallery.manage', $permissions, true);

        return view('admin.dashboard', [
            'admin' => $admin,
            'canInquiries' => $canInquiries,
            'inquiries' => $canInquiries ? ContactInquiry::latest()->limit(8)->get() : collect(),
            'stats' => [
                'inquiries' => $canInquiries ? ContactInquiry::count() : null,
                'unread' => $canInquiries ? ContactInquiry::where('status', 'new')->count() : null,
                'content' => $canContent ? ContentItem::count() : null,
                'published' => $canContent ? ContentItem::where('status', 'published')->count() : null,
                'gallery' => $canGallery ? GalleryItem::count() : null,
                'views' => $canAnalytics ? PageView::where('viewed_at', '>=', now()->subDays(30))->count() : null,
            ],
        ]);
    }
}
