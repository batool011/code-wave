<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\ContactMessage;
use App\Models\Service;

class ContactController extends Controller
{
    public function create()
    {
        return view('pages.contact', [
            'services' => Service::active()->ordered()->get(),
        ]);
    }

    public function store(ContactRequest $request)
    {
        // Honeypot: bots fill the hidden "website" field, humans don't.
        if ($request->filled('website')) {
            return back()->with('success', 'Thanks! Your message has been sent.');
        }

        ContactMessage::create($request->validated() + [
            'ip' => $request->ip(),
        ]);

        // Optional: notify yourself by email
        // Mail::to(setting('contact.email'))->send(new \App\Mail\NewContactMessage($message));

        return back()->with('success', 'Thanks! Your message has been sent — we\'ll get back to you within one business day.');
    }
}
