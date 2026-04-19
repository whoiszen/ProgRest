<?php

namespace App\Mail;

use App\Models\WeeklyReport;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class WeeklyReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public WeeklyReport $report) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[ProgRest] Your Weekly Report — '
                . $this->report->week_start->format('M d')
                . ' to '
                . $this->report->week_end->format('M d, Y'),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.weekly-report');
    }

    public function attachments(): array
    {
        $attachments = [];
        if ($this->report->pdf_path && Storage::disk('public')->exists($this->report->pdf_path)) {
            $attachments[] = Attachment::fromStorageDisk('public', $this->report->pdf_path)
                ->as('ProgRest-Weekly-Report.pdf')
                ->withMime('application/pdf');
        }
        return $attachments;
    }
}
