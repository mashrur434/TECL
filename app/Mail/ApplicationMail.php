<?php

namespace App\Mail;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApplicationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $application;

    /**
     * Create a new message instance.
     */
    public function __construct(Application $application)
    {
        $this->application = $application;
    }

    /**
     * Build the message.
     */
    public function build()
{
    return $this
        ->from(
            config('mail.from.address'),
            $this->application->name
        )
        ->replyTo(
            $this->application->email,
            $this->application->name
        )
        ->subject('New Application from ' . $this->application->name)
        ->view('emails.application')
        ->attach(
            storage_path(
                'app/public/' . $this->application->pdf_file
            )
        );
}
}
