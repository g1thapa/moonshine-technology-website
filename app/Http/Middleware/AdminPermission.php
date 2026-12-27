<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminPermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $admin = $request->attributes->get('currentAdmin');
        $permissions = $admin?->permissions ?? [];

        if ($permission === 'users.manage' && $admin?->role !== 'super_admin') {
            abort(403, 'Only a super administrator can manage administrator accounts.');
        }

        if ($admin && ($admin->role === 'super_admin' || in_array('*', $permissions, true) || in_array($permission, $permissions, true))) {
            return $next($request);
        }

        abort(403, 'You do not have permission to perform this action.');
    }
}
