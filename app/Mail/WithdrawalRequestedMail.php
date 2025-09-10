<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WithdrawalRequestedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $withdrawal;

    public function __construct($withdrawal)
    {
        $this->withdrawal = $withdrawal;
    }

    public function build()
    {
        return $this->subject('Withdrawal Request Received')
                    ->view('emails.withdrawal_requested')
                    ->with([
                        'name' => $this->withdrawal->user->name,
                        'amount' => $this->withdrawal->amount,
                        'account_number' => $this->withdrawal->account_number,
                        'bank_name' => $this->withdrawal->bank_name,
                        'account_name' => $this->withdrawal->account_name,
                    ]);
    }
}
