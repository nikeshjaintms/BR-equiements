<?php

namespace App\Http\Controllers;

use App\Jobs\SendMailMergeJob;
use App\Mail\MailMergeEmail;
use App\Models\MailContact;
use App\Models\MailTemplate;
use App\Services\ExcelReader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MailMergeController extends Controller
{
    public function index(Request $request)
    {
        $templates = MailTemplate::latest()->get();
        $selectedTemplate = null;
        $draft = [];

        if ($request->filled('template_id')) {
            $selectedTemplate = MailTemplate::find($request->input('template_id'));
            session()->forget('mail_merge_draft');
        } elseif ($request->boolean('back')) {
            $draft = session('mail_merge_draft', []);
            if (!empty($draft['template_id'])) {
                $selectedTemplate = MailTemplate::find($draft['template_id']);
            }
        } else {
            session()->forget('mail_merge_draft');
        }

        $savedContactsCount = MailContact::count();
        return view('admin.mail_merge', compact('templates', 'selectedTemplate', 'savedContactsCount', 'draft'));
    }

    public function deleteTemplate(MailTemplate $template)
    {
        if (!empty($template->image) && file_exists(public_path('mail_merge_images/' . $template->image))) {
            @unlink(public_path('mail_merge_images/' . $template->image));
        }
        $template->delete();
        return redirect()->route('mail_merge.index')->with('success', 'Template deleted successfully.');
    }

    public function preview(Request $request)
    {
        $request->validate([
            'excel_file' => 'nullable|file|mimes:xlsx,csv,txt|max:10240',
            'email_column' => 'nullable|string|max:100',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'content_order' => 'nullable|in:details_first,image_first',
        ], [
            'excel_file.mimes' => 'Please upload a valid .xlsx or .csv file.',
        ]);

        $emailCol = trim($request->input('email_column') ?: 'email');
        $excelFileName = null;

        if ($request->hasFile('excel_file')) {
            $file = $request->file('excel_file');
            $excelFileName = $file->getClientOriginalName();
            $ext = strtolower($file->getClientOriginalExtension());
            if ($ext === 'txt') {
                $ext = 'csv';
            }

            try {
                $parsed = ExcelReader::parse($file->getRealPath(), $ext);
            } catch (\Throwable $e) {
                return back()->withInput()->with('error', 'Failed to read Excel file: ' . $e->getMessage());
            }

            $headers = $parsed['headers'];
            $rows = $parsed['rows'];

            if (empty($rows)) {
                return back()->withInput()->with('error', 'The uploaded file has no data rows.');
            }

            if (!in_array($emailCol, $headers, true)) {
                return back()->withInput()->with('error', "Column '{$emailCol}' was not found in the Excel headers: " . implode(', ', $headers));
            }

            if ($request->boolean('save_contacts')) {
                foreach ($rows as $row) {
                    $toEmail = strtolower(trim($row[$emailCol] ?? ''));
                    if (filter_var($toEmail, FILTER_VALIDATE_EMAIL) && !MailContact::where('email', $toEmail)->exists()) {
                        MailContact::create([
                            'name' => $row['name'] ?? ($row['Name'] ?? null),
                            'email' => $toEmail,
                            'phone' => $row['phone'] ?? ($row['Phone'] ?? null),
                            'company' => $row['company'] ?? ($row['Company'] ?? null),
                            'city' => $row['city'] ?? ($row['City'] ?? null),
                            'product' => $row['product'] ?? ($row['Product'] ?? null),
                            'extra_data' => $row,
                        ]);
                    }
                }
            }
        } elseif ($request->boolean('use_saved_contacts')) {
            $contacts = MailContact::all();
            if ($contacts->isEmpty()) {
                return back()->withInput()->with('error', 'No saved contacts found in database.');
            }
            $headers = ['name', 'email', 'phone', 'company', 'city', 'product'];
            $rows = $contacts->map(function ($c) {
                return array_merge($c->extra_data ?? [], [
                    'name' => $c->name ?? '',
                    'email' => $c->email,
                    'phone' => $c->phone ?? '',
                    'company' => $c->company ?? '',
                    'city' => $c->city ?? '',
                    'product' => $c->product ?? '',
                ]);
            })->toArray();
            $emailCol = 'email';
        } elseif ($request->boolean('keep_previous_excel') && !empty(session('mail_merge_draft.excel_rows'))) {
            $headers = session('mail_merge_draft.excel_headers', []);
            $rows = session('mail_merge_draft.excel_rows', []);
            $excelFileName = session('mail_merge_draft.excel_file_name');

            if (!in_array($emailCol, $headers, true)) {
                return back()->withInput()->with('error', "Column '{$emailCol}' was not found in the Excel headers: " . implode(', ', $headers));
            }
        } else {
            $headers = ['name', 'email', 'phone', 'company', 'city', 'product'];
            $rows = [[
                'name' => 'Guest',
                'email' => 'guest@example.com',
                'phone' => '9876543210',
                'company' => 'Guest Company',
                'city' => 'Mumbai',
                'product' => 'Sample Product',
            ]];
            $emailCol = 'email';
        }

        $subjectTemplate = $request->input('subject');
        $bodyTemplate = $request->input('body');

        $previews = [];
        $skipped = 0;

        foreach ($rows as $row) {
            $toEmail = trim($row[$emailCol] ?? '');
            if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
                $skipped++;
                continue;
            }

            $renderedSubject = $this->renderTemplate($subjectTemplate, $row);
            $renderedBody = nl2br(e($this->renderTemplate($bodyTemplate, $row)));

            $previews[] = [
                'to' => $toEmail,
                'subject' => $renderedSubject,
                'body' => $renderedBody,
                'row' => $row,
            ];
        }

        if (empty($previews)) {
            return back()->withInput()->with('error', "No valid email addresses found in column '{$emailCol}'.");
        }

        $imageUrl = null;
        $imagePath = null;
        $savedImageName = $request->input('existing_image');

        if ($request->hasFile('image')) {
            if (!file_exists(public_path('mail_merge_images'))) {
                mkdir(public_path('mail_merge_images'), 0755, true);
            }
            $imgName = 'mm_' . time() . '_' . rand(1000, 9999) . '.' . $request->file('image')->extension();
            $request->file('image')->move(public_path('mail_merge_images/'), $imgName);
            $imagePath = public_path('mail_merge_images/' . $imgName);
            $imageUrl = asset('mail_merge_images/' . $imgName);
            $savedImageName = $imgName;
        } elseif (!empty($savedImageName) && file_exists(public_path('mail_merge_images/' . $savedImageName))) {
            $imagePath = public_path('mail_merge_images/' . $savedImageName);
            $imageUrl = asset('mail_merge_images/' . $savedImageName);
        }

        $contentOrder = $request->input('content_order', 'details_first');

        if ($request->boolean('save_template') && $request->filled('template_name')) {
            $templateData = [
                'name' => trim($request->input('template_name')),
                'subject' => $subjectTemplate,
                'body' => $bodyTemplate,
                'image' => $savedImageName,
                'content_order' => $contentOrder,
            ];
            if ($request->filled('template_id')) {
                MailTemplate::where('id', $request->input('template_id'))->update($templateData);
            } else {
                MailTemplate::create($templateData);
            }
        }

        session([
            'mail_merge_queue' => $previews,
            'mail_merge_image_path' => $imagePath,
            'mail_merge_content_order' => $contentOrder,
            'mail_merge_draft' => [
                'template_id' => $request->input('template_id'),
                'existing_image' => $savedImageName,
                'email_column' => $emailCol,
                'save_contacts' => $request->boolean('save_contacts'),
                'use_saved_contacts' => $request->boolean('use_saved_contacts'),
                'subject' => $subjectTemplate,
                'body' => $bodyTemplate,
                'content_order' => $contentOrder,
                'save_template' => $request->boolean('save_template'),
                'template_name' => $request->input('template_name'),
                'excel_file_name' => $excelFileName,
                'excel_headers' => $excelFileName ? $headers : [],
                'excel_rows' => $excelFileName ? $rows : [],
            ],
        ]);

        $ccEmails = array_values(array_filter(
            array_map('trim', explode(',', (string) $request->input('cc_emails', ''))),
            fn($e) => filter_var($e, FILTER_VALIDATE_EMAIL)
        ));
        $bccEmails = array_values(array_filter(
            array_map('trim', explode(',', (string) $request->input('bcc_emails', ''))),
            fn($e) => filter_var($e, FILTER_VALIDATE_EMAIL)
        ));

        session([
            'mail_merge_queue' => $previews,
            'mail_merge_image_path' => $imagePath,
            'mail_merge_cc' => $ccEmails,
            'mail_merge_bcc' => $bccEmails,
        ]);

        return view('admin.mail_merge_preview', [
            'previews' => $previews,
            'skipped' => $skipped,
            'headers' => $headers,
            'imageUrl' => $imageUrl,
            'contentOrder' => $contentOrder,
            'ccEmails' => $ccEmails,
            'bccEmails' => $bccEmails,
        ]);
    }

    public function send(Request $request)
    {
        $queue = session('mail_merge_queue', []);
        $imagePath = session('mail_merge_image_path');
        $contentOrder = session('mail_merge_content_order', 'details_first');
        $ccEmails = session('mail_merge_cc', []);
        $bccEmails = session('mail_merge_bcc', []);
        if (empty($queue)) {
            return redirect()->route('mail_merge.index')->with('error', 'No pending mail merge batch found. Please upload and preview again.');
        }

        $batchSize = 10;
        $chunks = array_chunk($queue, $batchSize);

        foreach ($chunks as $index => $chunk) {
            $delayMinutes = $index * 5;
            SendMailMergeJob::dispatch($chunk, $imagePath, $ccEmails, $bccEmails)
                ->delay(now()->addMinutes($delayMinutes));
        }

        session()->forget(['mail_merge_queue', 'mail_merge_image_path', 'mail_merge_content_order', 'mail_merge_draft', 'mail_merge_cc', 'mail_merge_bcc']);

        $total = count($queue);
        $batches = count($chunks);

        return redirect()->route('mail_merge.index')->with(
            'success',
            "Mail merge queued: {$total} email(s) scheduled across {$batches} batch(es) (10 emails every 5 minutes)."
        );
    }

    private function renderTemplate(string $template, array $row): string
    {
        return preg_replace_callback('/\{\{\s*([a-zA-Z0-9_\-\s]+)\s*\}\}/', function ($matches) use ($row) {
            $key = trim($matches[1]);
            return $row[$key] ?? '';
        }, $template);
    }
}
