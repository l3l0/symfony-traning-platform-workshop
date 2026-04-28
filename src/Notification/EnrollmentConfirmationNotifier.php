<?php

declare(strict_types=1);

namespace App\Notification;

use Symfony\Component\Notifier\NotifierInterface;
use Symfony\Component\Notifier\Recipient\Recipient;

final readonly class EnrollmentConfirmationNotifier
{
    public function __construct(private NotifierInterface $notifier)
    {
    }

    public function send(string $participantEmail, string $courseTitle): void
    {
        $this->notifier->send(new EnrollmentConfirmationNotification($courseTitle), new Recipient($participantEmail));
    }
}
