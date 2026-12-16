<?php
namespace App\Mail;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VendorApprovedMail extends Mailable
{
    use Queueable, SerializesModels;
    public $user;
    public $adminName;
    public function __construct(User $user, $adminName) {
        $this->user = $user;
        $this->adminName = $adminName;
    }
    public function build() {
        return $this->subject('Your Vendor Account Has Been Approved!')
                    ->view('emails.vendor.approved');
    }
}
