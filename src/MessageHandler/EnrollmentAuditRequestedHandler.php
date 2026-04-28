<?php

declare(strict_types=1);

namespace App\MessageHandler;

use App\Entity\EnrollmentMessageLog;
use App\Message\EnrollmentAuditRequested;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class EnrollmentAuditRequestedHandler
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function __invoke(EnrollmentAuditRequested $message): void
    {
        $this->entityManager->persist(new EnrollmentMessageLog(
            enrollmentId: $message->enrollmentId,
            type: EnrollmentMessageLog::TYPE_AUDIT,
            recipientEmail: $message->participantEmail,
            payload: [
                'courseTitle' => $message->courseTitle,
                'handledBy' => 'sync',
            ],
            createdAt: new \DateTimeImmutable(),
        ));
        $this->entityManager->flush();
    }
}
