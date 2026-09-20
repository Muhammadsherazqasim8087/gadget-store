<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Mail\ContactFormMail;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('frontend.pages.contact');
    }

    public function store(Request $request)
    {
        // 1. Validation
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:20',
            'project' => 'nullable|string|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        // 2. Database mein record save karein
        Contact::create($validated);

        // 3. Admin ko Gmail par Email bhejen
        Mail::to('sheerazqasim15@gmail.com')->send(new ContactFormMail($validated));

        // 4. Redirect back
        return redirect()->back()->with('success', 'Aapka paigham kamyabi se bhej diya gaya hai!');
    }
}
