<?php

namespace App\Http\Middleware;

use App\Models\AdminUser;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuthenticate
{
    public function handle(Request $request, Closure $next): Response
    {
        $id = $request->session()->get('admin_user_id');
        $admin = $id ? AdminUser::query()->whereKey($id)->where('is_active', true)->first() : null;

        if (!$admin) {
            $request->session()->forget('admin_user_id');
            return redirect()->route('admin.login')->with('error', 'Please sign in to access the dashboard.');
        }

        $request->attributes->set('currentAdmin', $admin);
        return $next($request);
    }
}
