<?php

namespace Tests\Feature;

use App\Mail\ConsultationSubmission;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ConsultationSubmissionTest extends TestCase
{
    public function test_privacy_submission_is_sanitized_and_sent_to_configured_recipients(): void
    {
        Mail::fake();
        config(['contact.recipients.privacy' => ['privacy@example.com', 'intake@example.com']]);

        $this->withSession(['visitor_audience' => 'business'])
            ->post(route('consultation.store'), [
                'practice' => 'privacy',
                'name' => 'Business Client',
                'email' => 'client@example.com',
                'telephone' => '+1 617 555 0100',
                'company' => 'Example Company',
                'matter_summary' => '<p onclick="alert(1)"><strong>Privacy program</strong><script>alert(1)</script></p>',
                'active_matter' => '0',
            ])
            ->assertSessionHas('consultation_success');

        Mail::assertSent(ConsultationSubmission::class, function (ConsultationSubmission $mail): bool {
            return $mail->hasTo('privacy@example.com')
                && $mail->hasTo('intake@example.com')
                && str_contains($mail->submission['matter_summary'], '<strong>Privacy program</strong>')
                && ! str_contains($mail->submission['matter_summary'], 'onclick')
                && ! str_contains($mail->submission['matter_summary'], '<script');
        });
    }

    public function test_immigration_submission_uses_immigration_recipients(): void
    {
        Mail::fake();
        config(['contact.recipients.immigration' => ['immigration@example.com']]);

        $this->withSession(['visitor_audience' => 'individual'])
            ->post(route('consultation.store'), [
                'practice' => 'immigration',
                'name' => 'Immigration Client',
                'email' => 'client@example.com',
                'telephone' => '+1 617 555 0101',
                'matter_summary' => '<p>General family immigration question.</p>',
                'active_matter' => '0',
            ])
            ->assertSessionHas('consultation_success');

        Mail::assertSent(ConsultationSubmission::class, fn (ConsultationSubmission $mail): bool => $mail->hasTo('immigration@example.com'));
    }
}
