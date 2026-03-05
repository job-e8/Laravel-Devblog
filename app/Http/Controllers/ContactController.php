<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // Show the contact form
    public function create()
    {
        return view('contactform.form');
    }

    // Handle form submission
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'subject' => 'nullable|string|max:200',
            'message' => 'required|string',
        ]);

        Contact::create($request->only('name', 'email', 'subject', 'message'));

        return redirect()->back()->with('success', 'Your message has been sent!');
    }

    // Show all contact entries (admin)
    public function index()
    {
        $contacts = Contact::latest()->paginate(10);
        return view('dashboard.contact_entries.list', compact('contacts'));
    }
}
