<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class ShareEmail extends Mailable
{
    use Queueable, SerializesModels;
    public $user_name;
    public $ads;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($user_name,$ads)
    {
        $this->user_name=$user_name;
        $this->ads=$ads;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('mail.share-email')->subject('از طرف دوست شما');
    }
}
