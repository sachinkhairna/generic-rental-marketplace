<?php

namespace App\Mail;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VendorRejectedMail extends Mailable
{
    use Queueable, SerializesModels;
    public $user;
    public $reason;
    public function __construct(User $user, $reason) {
        $this->user = $user;
        $this->reason = $reason;
    }
    public function build() {
        return $this->subject('Vendor Application Update')
                    ->view('emails.vendor.rejected');
    }
}
