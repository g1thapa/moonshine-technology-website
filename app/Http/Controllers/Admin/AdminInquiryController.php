<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminInquiryController extends Controller
{
    public function index(Request $request): View
    {
        $query = ContactInquiry::latest();
        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }
        $inquiries = $query->paginate(20)->withQueryString();
        return view('admin.inquiries.index', compact('inquiries'));
    }

    public function show(ContactInquiry $inquiry): View
    {
        return view('admin.inquiries.show', compact('inquiry'));
    }

    public function updateStatus(Request $request, ContactInquiry $inquiry): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(['new', 'in_progress', 'replied', 'closed'])]]);
        $inquiry->update($data);
        return back()->with('success', 'Inquiry status updated.');
    }
}
