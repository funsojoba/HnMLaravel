<?php

namespace App\Mail;

use App\Models\Submission;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class FormSubmissionReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Submission $submission)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->submission->type_label.' — '.($this->submission->name ?: $this->submission->email),
            replyTo: array_values(array_filter([$this->submission->email])),
        );
    }

    public function content(): Content
    {
        $core = array_filter([
            'Name' => $this->submission->name,
            'Email' => $this->submission->email,
            'Phone' => $this->submission->phone,
        ]);

        $extra = collect($this->submission->data ?? [])
            ->reject(fn ($value) => $value === '' || $value === null || $value === [])
            ->mapWithKeys(fn ($value, $key) => [
                (string) Str::of($key)->replace('_text', '')->replace('_', ' ')->title() => is_array($value) ? implode(', ', $value) : $value,
            ])
            ->all();

        return new Content(
            view: 'emails.form-submission',
            with: ['rows' => $core + $extra],
        );
    }
}
