<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', ContactMessage::class);

        $messages = ContactMessage::query()->latest()->paginate(15);

        return view('admin.messages.index', compact('messages'));
    }

    public function show(ContactMessage $message): View
    {
        Gate::authorize('view', $message);
        $message->markAsRead();

        return view('admin.messages.show', compact('message'));
    }

    public function markAsRead(ContactMessage $message): RedirectResponse
    {
        Gate::authorize('update', $message);
        $message->markAsRead();

        return back()->with('status', 'Message marked as read.');
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        Gate::authorize('delete', $message);
        $message->delete();

        return redirect()->route('admin.messages.index')->with('status', 'Message deleted.');
    }
}
