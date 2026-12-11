<?php
namespace App\Notifications;
use Illuminate\Bus\Queueable;use Illuminate\Notifications\Messages\MailMessage;use Illuminate\Notifications\Notification;
class EmailVerificationCodeNotification extends Notification {
 use Queueable; public function __construct(public string $code){}
 public function via(object $notifiable): array{return ['mail'];}
 public function toMail(object $notifiable): MailMessage{return (new MailMessage)->subject('Your KotobaNest verification code')->greeting('Welcome to KotobaNest!')->line('Use this 6-digit code to verify your email:')->line($this->code)->line('The code expires in 15 minutes.')->line('If you did not create this account, you can ignore this email.');}
}
