<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConsultationRequest;
use App\Mail\ConsultationSubmission;
use App\Models\ConsultationSubmission as ConsultationRecord;
use App\Support\SanitizesRichText;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

class ConsultationController extends Controller
{
    public function store(StoreConsultationRequest $request, SanitizesRichText $sanitizer): RedirectResponse
    {
        $submission = $request->safe()->except('website_address');
        $submission['active_matter'] = $request->boolean('active_matter');
        $submission['matter_summary'] = $sanitizer->sanitize($submission['matter_summary']);

        if (trim(strip_tags($submission['matter_summary'])) === '') {
            return back()->withErrors(['matter_summary' => 'Please provide a general matter summary.'])->withInput();
        }

        if (Schema::hasTable('consultation_submissions')) {
            ConsultationRecord::query()->create($submission);
        }

        $recipients = config("contact.recipients.{$submission['practice']}", []);

        if ($recipients === []) {
            report(new \RuntimeException("No recipients configured for {$submission['practice']} consultation submissions."));

            return back()->with('consultation_error', 'The consultation form is temporarily unavailable. Please call or email the firm.')->withInput();
        }

        Mail::to($recipients)->send(new ConsultationSubmission($submission));

        return back()->with('consultation_success', 'Thank you. Your consultation request has been sent for review.');
    }
}
