<?php

namespace App\Http\Controllers;

use App\Models\ContactInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'company' => ['nullable', 'string', 'max:160'],
            'service' => ['nullable', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $inquiry = ContactInquiry::create($data + ['status' => 'new']);

        $recipient = config('contact.contact_recipient', 'mail@moonshinetechnology.com.np');

        try {
            Mail::raw(
                "A new website inquiry was received.\n\n" .
                "Name: {$inquiry->name}\nPhone: {$inquiry->phone}\n" .
                "Company: " . ($inquiry->company ?: 'Not provided') . "\n" .
                "Service: " . ($inquiry->service ?: 'Not selected') . "\n\n" .
                "Message:\n{$inquiry->message}",
                function ($mail) use ($recipient) {
                    $mail->to($recipient)->subject('New website inquiry - Moonshine Technology');
                }
            );
        } catch (\Throwable $exception) {
            // Keep the inquiry in the database even if SMTP is temporarily unavailable.
            report($exception);
        }

        return back()->with('success', 'Thank you. Your inquiry has been received.');
    }
}
