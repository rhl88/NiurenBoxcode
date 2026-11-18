<?php

namespace App\Apps\NiurenBoxcode\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * 盒码 · 通知邮件
 */
class NotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $userName,
        public string $title,
        public string $content,
        public string $link = '',
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[盒码] {$this->title}",
        );
    }

    public function content(): Content
    {
        $siteName = config('apps.niuren.boxcode.site_name', '盒码');
        $siteUrl = config('app.url', '');

        return new Content(
            view: 'niuren.boxcode::Mail.notification',
            with: [
                'userName' => $this->userName,
                'title'    => $this->title,
                'content'  => $this->content,
                'link'     => $this->link,
                'siteName' => $siteName,
                'siteUrl'  => $siteUrl,
            ],
        );
    }
}