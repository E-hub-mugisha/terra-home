<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('pages.contact');
    }

    public function store(Request $request): RedirectResponse
    {
        // Bots fill the hidden honeypot field; pretend success and drop the message.
        if (filled($request->input('website'))) {
            return redirect()->route('contact')->with('contact_sent', true);
        }

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\s-]+$/'],
            'subject' => ['required', Rule::in(array_keys(config('terra.contact_subjects')))],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ], [
            'phone.regex' => 'Please enter a valid phone number.',
        ]);

        $contactMessage = ContactMessage::create($data + ['ip_address' => $request->ip()]);

        // The message is already saved, so a mail failure should not lose it or break the page.
        try {
            Mail::to(config('terra.contact.inbox'))->send(new ContactMessageReceived($contactMessage));
        } catch (Throwable $e) {
            report($e);
        }

        return redirect()->to(route('contact').'#message')->with('contact_sent', true);
    }
}
