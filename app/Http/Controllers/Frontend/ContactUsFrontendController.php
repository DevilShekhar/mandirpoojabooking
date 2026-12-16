<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ContactEnquiry;
use Illuminate\Http\Request;

class ContactUsFrontendController extends Controller
{
    /**
     * Display Contact Us Page
     */
    public function index()
    {
        return view('frontend.contactus.index');
    }

    /**
     * Store Contact Enquiry
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'booking_id' => 'nullable|string|max:100',

            'subject' => [
                'required',
                'string',
                'in:New Booking Enquiry,Existing Booking,Payment Related,Cancellation and Refund,Darshan,Pooja and Pandit,Online Pooja,Complaints and Feedback',
            ],

            'message' => 'required|string|max:5000',
        ]);

        ContactEnquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'booking_id' => $validated['booking_id'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'pending',
            'submitted_at' => now(),
        ]);

        return redirect()
            ->route('frontend.contact-us')
            ->with('success', 'Your enquiry has been submitted successfully. Our support team will contact you soon.');
    }
}