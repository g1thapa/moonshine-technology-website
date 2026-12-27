<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AnalyticsConsentController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['consent' => ['required', 'in:yes,no']]);

        return back()->withCookie(cookie(
            'analytics_consent',
            $data['consent'],
            0,
            '/',
            null,
            $request->isSecure(),
            true,
            false,
            'Lax'
        ));
    }
}
