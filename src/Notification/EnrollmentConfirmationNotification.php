<?php

declare(strict_types=1);

namespace App\Notification;

use Symfony\Component\Mime\Email;
use Symfony\Component\Notifier\Message\EmailMessage;
use Symfony\Component\Notifier\Notification\EmailNotificationInterface;
use Symfony\Component\Notifier\Notification\Notification;
use Symfony\Component\Notifier\Recipient\EmailRecipientInterface;

final class EnrollmentConfirmationNotification extends Notification implements EmailNotificationInterface
{
    public function __construct(private readonly string $courseTitle)
    {
        parent::__construct(sprintf('Potwierdzenie zapisu: %s', $courseTitle), ['email']);

        $this
            ->content(sprintf(
                "Dziekujemy za zapis na szkolenie \"%s\".\n\nTo jest wiadomosc demo wyslana przez Symfony Notifier.",
                $courseTitle,
            ))
            ->importance(self::IMPORTANCE_HIGH);
    }

    public function asEmailMessage(EmailRecipientInterface $recipient, ?string $transport = null): EmailMessage
    {
        $message = new EmailMessage((new Email())
            ->to($recipient->getEmail())
            ->subject($this->getSubject())
            ->text($this->getContent()));

        return $message->transport($transport);
    }

    public function getCourseTitle(): string
    {
        return $this->courseTitle;
    }
}
