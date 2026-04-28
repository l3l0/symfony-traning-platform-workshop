<?php

declare(strict_types=1);

namespace App\MessageHandler;

use App\Entity\EnrollmentMessageLog;
use App\Message\EnrollmentConfirmationRequested;
use App\Notification\EnrollmentConfirmationNotifier;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class EnrollmentConfirmationRequestedHandler
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private EnrollmentConfirmationNotifier $confirmationNotifier,
    ) {
    }

    public function __invoke(EnrollmentConfirmationRequested $message): void
    {
        $this->confirmationNotifier->send($message->participantEmail, $message->courseTitle);

        $this->entityManager->persist(new EnrollmentMessageLog(
            enrollmentId: $message->enrollmentId,
            type: EnrollmentMessageLog::TYPE_CONFIRMATION,
            recipientEmail: $message->participantEmail,
            payload: [
                'courseTitle' => $message->courseTitle,
                'handledBy' => 'async',
                'notificationChannel' => 'email',
            ],
            createdAt: new \DateTimeImmutable(),
        ));
        $this->entityManager->flush();
    }
}
