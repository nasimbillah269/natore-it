<?php

namespace App\Mail;

use App\SoftwareLead;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Sent to the Mail Setting address when a visitor leaves a phone number
 * in the home page software "View Details" popup.
 */
class SoftwareLeadMail extends Mailable
{
    use Queueable, SerializesModels;

    public $lead;
    public $link;
    public $fromMail;

    public function __construct(SoftwareLead $lead, ?string $link = null, array $from = [])
    {
        $this->lead = $lead;
        $this->link = $link;
        $this->fromMail = $from + ['address' => 'info@natoreit.com', 'name' => 'Natore-IT'];
    }

    public function build()
    {
        return $this->from($this->fromMail['address'], $this->fromMail['name'])
            ->subject('New Software Lead: '.$this->lead->software.' ('.$this->lead->phone.')')
            ->view('mails.software_lead', [
                'lead' => $this->lead,
                'link' => $this->link,
                'site' => \App\General::site(),
            ]);
    }
}
