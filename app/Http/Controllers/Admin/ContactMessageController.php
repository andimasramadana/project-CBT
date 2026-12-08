<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;

class ContactMessageController extends Controller
{
    public function index()
    {
        $messages = ContactMessage::query()->latest()->paginate(25);

        return view('admin.contact-messages.index', compact('messages'));
    }

    public function update(ContactMessage $contactMessage)
    {
        $contactMessage->update(['read_at' => now()]);

        return to_route('admin.contact-messages.index')->with('status', 'Pesan ditandai telah dibaca.');
    }

    public function destroy(ContactMessage $contactMessage)
    {
        $contactMessage->delete();

        return to_route('admin.contact-messages.index')->with('status', 'Pesan dihapus.');
    }
}
