<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class General extends Model
{
    /**
     * The site settings row, loaded once per request.
     * Views read it hundreds of times per page (name, logo, meta...),
     * so this avoids running the same query again and again.
     */
    public static function site()
    {
        return once(fn () => static::latest()->first());
    }

    /** Never send the stored (encrypted) SMTP password to views or JSON. */
    protected $hidden = ['mail_password'];

    /**
     * Where contact form messages go: Mail Setting > Contact Mail,
     * else the site email, else the old fixed address.
     */
    public function contactRecipient(): string
    {
        foreach ([$this->contact_mail, $this->email] as $mail) {
            if ($mail && filter_var(trim($mail), FILTER_VALIDATE_EMAIL)) {
                return trim($mail);
            }
        }
        return 'info@natoreit.com';
    }

    /**
     * If Mail Setting is active, use its SMTP details for this request
     * instead of the .env ones. Returns the From address to use.
     */
    public function applyMailConfig(): array
    {
        $from = ['address' => 'info@natoreit.com', 'name' => $this->name ?: 'Natore-IT'];

        if (!$this->mail_status) {
            return $from;
        }

        $driver = in_array($this->mail_driver, ['smtp', 'sendmail', 'log'], true) ? $this->mail_driver : 'smtp';
        $password = null;
        if ($this->mail_password) {
            try {
                $password = \Illuminate\Support\Facades\Crypt::decryptString($this->mail_password);
            } catch (\Throwable $e) {
                $password = null;
            }
        }

        config([
            'mail.default' => $driver,
            'mail.mailers.smtp.host' => $this->mail_host,
            'mail.mailers.smtp.port' => (int) ($this->mail_port ?: 587),
            'mail.mailers.smtp.encryption' => $this->mail_encryption ?: null,
            // ssl = implicit TLS (smtps), tls/none = plain smtp with STARTTLS when offered
            'mail.mailers.smtp.scheme' => $this->mail_encryption === 'ssl' ? 'smtps' : 'smtp',
            'mail.mailers.smtp.username' => $this->mail_username,
            'mail.mailers.smtp.password' => $password,
            // give up quickly on an unreachable mail server instead of hanging the request for a minute
            'mail.mailers.smtp.timeout' => 10,
        ]);
        app('mail.manager')->purge($driver);

        if ($this->mail_from_address) {
            $from['address'] = $this->mail_from_address;
        } elseif ($this->mail_username && filter_var($this->mail_username, FILTER_VALIDATE_EMAIL)) {
            $from['address'] = $this->mail_username;
        }
        if ($this->mail_from_name) {
            $from['name'] = $this->mail_from_name;
        }
        config(['mail.from' => $from]);

        return $from;
    }
}