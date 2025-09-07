<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    /**
     * Display the contact page.
     */
    public function show()
    {
        return view('contact');
    }

    /**
     * Handle the contact form submission.
     */
    public function submit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Here you would typically send an email
            // For now, we'll just flash a success message
            // You can implement email sending later based on your requirements
            
            // Example email sending (uncomment when ready):
            // Mail::send('emails.contact', $request->all(), function ($message) use ($request) {
            //     $message->to(config('mail.contact_email', 'admin@matrixpress.com'))
            //             ->subject('Contact Form: ' . $request->subject)
            //             ->replyTo($request->email, $request->name);
            // });

            return back()->with('success', 'Thank you for your message! We\'ll get back to you soon.');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Sorry, there was an error sending your message. Please try again.')
                ->withInput();
        }
    }
}
