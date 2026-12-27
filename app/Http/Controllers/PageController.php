<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View { return view('pages.home'); }
    public function about(): View { return view('pages.about'); }
    public function products(): View { return view('pages.products'); }
    public function services(): View { return view('pages.services'); }
    public function clients(): View { return view('pages.clients'); }
    public function gallery(): View { return view('pages.gallery'); }
    public function blog(): View { return view('pages.blog'); }
    public function contact(): View { return view('pages.contact'); }
    public function privacy(): View { return view('pages.privacy-policy'); }
}
