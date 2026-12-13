<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifyMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public $data;
    public $fromMail;
    public function __construct($r, array $from = [])
    {
        $this->data =$r;
        $this->fromMail = $from + ['address' => 'info@natoreit.com', 'name' => 'Natore-IT'];
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $d =$this->data;
        $mail = $this->from($this->fromMail['address'], $this->fromMail['name'])
            ->subject('Customer Contact From Natore-IT: '.$d->subject)
            ->view('mails.notify', compact('d'));
        // so "Reply" in the inbox goes straight to the visitor
        if (filter_var($d->email, FILTER_VALIDATE_EMAIL)) {
            $mail->replyTo($d->email, trim($d->first_name.' '.$d->last_name));
        }
        return $mail;
    }
}
