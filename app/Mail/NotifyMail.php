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
    public function __construct($r)
    {
        $this->data =$r;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $d =$this->data;
        return $this->from('info@natoreit.com')->subject('Customer Contact From Natore-IT')->view('mails.notify', compact('d'));
    }
}
