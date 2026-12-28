<?php

namespace App\Notifications;

use App\Channel\SmsChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SMSNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $mobile;
    protected $message;
    protected $url;
    protected $isMail;
    protected $is_flash;
    protected $pattern_code;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($mobile_number,$message,$is_flash=true,$pattern_code='mo8sahld41',$url=null,$email=false)
    {
        $this->mobile=$mobile_number;
        $this->message=$message;
        $this->url=$url;
        $this->isMail=$email;
        $this->is_flash=$is_flash;
        $this->pattern_code=$pattern_code;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return $this->isMail ? ['mail',SmsChannel::class] : [SmsChannel::class];
    }
    public function toSms($notifiable)
    {
        return [
            'mobile_number' => $this->mobile,
            'message'       => $this->message,
            'is_flash'      => $this->is_flash,
            'pattern_code'  => $this->pattern_code,
        ];
    }
    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->line('The introduction to the notification.')
            ->action('Notification Action', url('/'))
            ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
