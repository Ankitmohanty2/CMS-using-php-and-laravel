<?php

namespace App\Services;

use App\Models\EmailHistory;
use App\Models\EmailTemplate;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;
use Throwable;

class EmailService
{
    public function __construct(
        protected ActivityLogger $activityLogger,
    ) {
    }

    /**
     * @param  array<int, string>  $cc
     * @param  array<int, string>  $bcc
     */
    public function send(
        string $to,
        string $subject,
        string $body,
        array $cc = [],
        array $bcc = [],
        ?EmailTemplate $template = null,
        ?Model $emailable = null
    ): EmailHistory {
        $history = EmailHistory::query()->create([
            'user_id' => auth()->id(),
            'email_template_id' => $template?->id,
            'to_email' => $to,
            'cc' => $cc !== [] ? implode(',', $cc) : null,
            'bcc' => $bcc !== [] ? implode(',', $bcc) : null,
            'subject' => $subject,
            'body' => $body,
            'status' => 'queued',
            'emailable_type' => $emailable?->getMorphClass(),
            'emailable_id' => $emailable?->getKey(),
        ]);

        try {
            Mail::html($body, function ($message) use ($to, $subject, $cc, $bcc): void {
                $message->to($to)->subject($subject);

                if ($cc !== []) {
                    $message->cc($cc);
                }

                if ($bcc !== []) {
                    $message->bcc($bcc);
                }
            });

            $history->update([
                'status' => 'sent',
                'sent_at' => now(),
                'error_message' => null,
            ]);

            $this->activityLogger->log(
                'sent',
                'emails',
                "Email sent to {$to}",
                $emailable,
                ['email_history_id' => $history->id, 'subject' => $subject]
            );
        } catch (Throwable $exception) {
            $history->update([
                'status' => 'failed',
                'error_message' => $exception->getMessage(),
            ]);

            $this->activityLogger->log(
                'failed',
                'emails',
                "Failed to send email to {$to}",
                $emailable,
                ['email_history_id' => $history->id, 'error' => $exception->getMessage()]
            );
        }

        return $history->fresh();
    }

    /**
     * @param  array<int, array{to: string, subject?: string, body?: string, cc?: array<int, string>, bcc?: array<int, string>}>  $recipients
     * @return Collection<int, EmailHistory>
     */
    public function sendBulk(
        array $recipients,
        string $subject,
        string $body,
        ?EmailTemplate $template = null,
        ?Model $emailable = null
    ): Collection {
        $results = collect();

        foreach ($recipients as $recipient) {
            $results->push($this->send(
                to: $recipient['to'],
                subject: $recipient['subject'] ?? $subject,
                body: $recipient['body'] ?? $body,
                cc: $recipient['cc'] ?? [],
                bcc: $recipient['bcc'] ?? [],
                template: $template,
                emailable: $emailable
            ));
        }

        return $results;
    }
}
