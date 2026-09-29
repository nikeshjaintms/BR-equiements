<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;

class MailController extends Controller
{
    public function sendEmail(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:30',
            'subject' => 'nullable|string|max:255',
            'msg' => 'required|string|max:5000',
        ], [
            'name.required' => 'Please enter your name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'msg.required' => 'Please enter your project / equipment inquiry message.',
        ]);

        $emailData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? '',
            'subject' => $validated['subject'] ?? 'Website Inquiry',
            'msg' => $validated['msg'],
        ];

        try {
            Mail::to('dishapateltechomax@gmail.com')->send(new WelcomeEmail($emailData));
            return redirect()->route('contact_us')->with('success', 'Thank you! Your inquiry has been sent successfully. Our team will contact you shortly.');
        } catch (\Exception $e) {
            return redirect()->route('contact_us')->with('danger', 'Unable to send message at this moment. Please call our direct hotline: +91 98790 28266.');
        }
    }
}
