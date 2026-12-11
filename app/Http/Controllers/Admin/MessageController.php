<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $messages = ContactMessage::query()
            ->when($request->string('q')->trim()->value(), fn ($q, $term) => $q->where(fn ($q) => $q
                ->where('first_name', 'like', "%{$term}%")->orWhere('last_name', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")->orWhere('message', 'like', "%{$term}%")))
            ->when($request->query('status') === 'unread', fn ($q) => $q->whereNull('read_at'))
            ->when($request->query('status') === 'read', fn ($q) => $q->whereNotNull('read_at'))
            ->when(array_key_exists($request->query('subject'), config('terra.contact_subjects')), fn ($q) => $q->where('subject', $request->query('subject')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.messages.index', compact('messages'));
    }

    public function show(ContactMessage $message): View
    {
        if (! $message->isRead()) {
            $message->forceFill(['read_at' => now()])->save();
        }

        return view('admin.messages.show', compact('message'));
    }

    public function toggleRead(ContactMessage $message): RedirectResponse
    {
        $message->forceFill(['read_at' => $message->isRead() ? null : now()])->save();

        return redirect()->route('admin.messages.index')
            ->with('status', $message->isRead() ? 'Marked as read.' : 'Marked as unread.');
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return redirect()->route('admin.messages.index')->with('status', 'Message deleted.');
    }
}
