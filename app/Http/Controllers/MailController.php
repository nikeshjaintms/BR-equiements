<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Mail\WelcomeEmail;
use App\Models\Inquiry;

class MailController extends Controller
{
    public function sendEmail(Request $request)
    {
        // Check honeypot field for bot protection
        if (!empty($request->input('website_hp'))) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Thank you! Your inquiry has been sent successfully.'
                ]);
            }
            return redirect()->route('contact_us')->with('success', 'Thank you! Your inquiry has been sent successfully.');
        }

        $validator = Validator::make($request->all(), [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:100',
                'regex:/^[a-zA-Z\s\.\'-]+$/',
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:150',
            ],
            'phone' => [
                'nullable',
                'string',
                'min:10',
                'max:16',
                function ($attribute, $value, $fail) {
                    if ($value === null || trim((string) $value) === '') {
                        return;
                    }
                    $cleaned = preg_replace('/[\s\-\(\)]/', '', $value);
                    if (!preg_match('/^(?:(?:\+?91)|0)?[6-9]\d{9}$/', $cleaned)) {
                        $fail('Please enter a valid 10-digit mobile number starting with 6, 7, 8, or 9 (e.g. +91 98790 28266 or 9879028266).');
                    }
                },
            ],
            'subject' => [
                'nullable',
                'string',
                'max:150',
            ],
            'msg' => [
                'required',
                'string',
                'min:10',
                'max:3000',
            ],
        ], [
            'name.required' => 'Please enter your full name.',
            'name.min' => 'Full name must be at least 2 characters.',
            'name.max' => 'Full name cannot exceed 100 characters.',
            'name.regex' => 'Full name should only contain letters and spaces.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address (e.g. name@company.com).',
            'email.max' => 'Email address cannot exceed 150 characters.',
            'phone.min' => 'Mobile number must contain at least 10 digits.',
            'phone.max' => 'Mobile number cannot exceed 16 characters.',
            'subject.max' => 'Requirement / Lift Type cannot exceed 150 characters.',
            'msg.required' => 'Please enter your project / equipment specifications.',
            'msg.min' => 'Project specifications must be at least 10 characters long.',
            'msg.max' => 'Project specifications cannot exceed 3000 characters.',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please check the entered details and correct any errors.',
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();

        $emailData = [
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'phone' => !empty($validated['phone']) ? trim($validated['phone']) : '',
            'subject' => !empty($validated['subject']) ? trim($validated['subject']) : 'Website Inquiry',
            'msg' => trim($validated['msg']),
        ];

        // 1. Save inquiry to database so inquiries are never lost
        $inquirySaved = false;
        try {
            Inquiry::create([
                'name' => $emailData['name'],
                'email' => $emailData['email'],
                'phone' => $emailData['phone'],
                'subject' => $emailData['subject'],
                'message' => $emailData['msg'],
                'ip_address' => $request->ip(),
                'status' => 'unread',
            ]);
            $inquirySaved = true;
        } catch (\Throwable $e) {
            Log::error('Failed to save inquiry to database: ' . $e->getMessage());
        }

        // 2. Dispatch email notification
        $mailSent = false;
        try {
            Mail::to('info@brequipments.com')->send(new WelcomeEmail($emailData));
            $mailSent = true;
        } catch (\Throwable $e) {
            Log::error('Inquiry Mail delivery failed: ' . $e->getMessage(), [
                'recipient' => 'info@brequipments.com',
                'data' => $emailData,
            ]);
        }

        if (!$mailSent) {
            $errorMsg = $inquirySaved
                ? 'Your inquiry was saved, but the notification email could not be sent at this moment. Please call our direct hotline: +91 98790 28266.'
                : 'Unable to send your inquiry at this moment. Please call our direct hotline: +91 98790 28266.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMsg,
                    'mail_sent' => false,
                    'db_saved' => $inquirySaved,
                ], 500);
            }

            return redirect()->back()->with('danger', $errorMsg)->withInput();
        }

        $successMsg = 'Thank you, ' . $emailData['name'] . '! Your inquiry has been received and recorded. Our team will get in touch with you shortly.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $successMsg,
                'mail_sent' => true,
                'db_saved' => $inquirySaved,
            ]);
        }

        return redirect()->route('contact_us')->with('success', $successMsg);
    }
}



