<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
 use App\Mail\ContactFormMail; // Uncomment when you create the Mailable

class ContactController extends Controller
{
    /**
     * Store a newly created contact message.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            // Made subject optional since it's not in your HTML form
            'subject' => 'nullable|string|max:255', 
            'message' => 'required|string|max:5000',
        ]);

        // If no subject is provided, create a default one
        if (empty($validated['subject'])) {
            $validated['subject'] = 'Portfolio Inquiry from ' . $validated['name'];
        }

        // Save to database
        $contact = Contact::create($validated);

        // Success Response
        return redirect()->back()->with('success', 'Thank you for your message! I will get back to you soon.');
    }

    /**
     * Display a listing (Admin Panel).
     */
    public function index()
    {
        $contacts = Contact::latest()->paginate(20);
        // Note: Ensure you have a 'scopeUnread' in your Contact Model
        $unreadCount = Contact::where('is_read', false)->count(); 
        
        return view('admin.contact.index', compact('contacts', 'unreadCount'));
    }

    /**
     * Display the specified message.
     */
    public function show(Contact $contact)
    {
        if (!$contact->is_read) {
            $contact->update(['is_read' => true]);
        }

        return view('admin.contact.show', compact('contact'));
    }

    /**
     * Remove the message.
     */
    public function destroy(Contact $contact)
    {
        $contact->delete();

        return redirect()->route('admin.contact.index')
            ->with('success', 'Message deleted successfully.');
    }
}