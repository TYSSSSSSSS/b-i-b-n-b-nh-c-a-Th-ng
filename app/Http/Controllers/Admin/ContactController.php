<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contacts = \App\Models\Contact::orderBy('created_at', 'desc')->get();
        return view('admin.contacts.index', compact('contacts'));
    }

    public function show(\App\Models\Contact $contact)
    {
        return view('admin.contacts.show', compact('contact'));
    }

    public function update(Request $request, \App\Models\Contact $contact)
    {
        $request->validate([
            'reply' => 'required|string',
        ]);

        $contact->update([
            'reply' => $request->reply,
            'status' => 'đã liên hệ',
        ]);

        // In a real app, logic to send email reply would go here.

        return redirect()->route('admin.contacts.index')->with('success', 'Đã phản hồi liên hệ thành công!');
    }

    public function destroy(\App\Models\Contact $contact)
    {
        $contact->delete();
        return redirect()->route('admin.contacts.index')->with('success', 'Xóa liên hệ thành công!');
    }
}
