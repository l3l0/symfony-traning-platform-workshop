<?php

declare(strict_types=1);

namespace App\Command;

use App\Entity\Enrollment;
use App\Message\EnrollmentAuditRequested;
use App\Message\EnrollmentConfirmationRequested;
use App\Repository\EnrollmentRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsCommand(
    name: 'app:messenger:demo',
    description: 'Dispatch demo sync and async Messenger messages for the latest enrollment.',
)]
final class MessengerDemoCommand
{
    public function __construct(
        private readonly EnrollmentRepository $enrollmentRepository,
        private readonly MessageBusInterface $messageBus,
    ) {
    }

    public function __invoke(SymfonyStyle $io): int
    {
        $enrollment = $this->findLatestEnrollment();

        if (!$enrollment instanceof Enrollment || null === $enrollment->getId()) {
            $io->error('No enrollment found. Run make db-init first.');

            return Command::FAILURE;
        }

        $this->messageBus->dispatch(new EnrollmentAuditRequested(
            enrollmentId: $enrollment->getId(),
            participantEmail: $enrollment->getParticipantEmail(),
            courseTitle: $enrollment->getCourse()->getTitle(),
        ));
        $this->messageBus->dispatch(new EnrollmentConfirmationRequested(
            enrollmentId: $enrollment->getId(),
            participantEmail: $enrollment->getParticipantEmail(),
            courseTitle: $enrollment->getCourse()->getTitle(),
        ));

        $io->success(sprintf(
            'Dispatched sync audit and queued async confirmation for enrollment #%d.',
            $enrollment->getId(),
        ));
        $io->text('Run make messenger-consume to handle one queued async message.');

        return Command::SUCCESS;
    }

    private function findLatestEnrollment(): ?Enrollment
    {
        return $this->enrollmentRepository->findLatest(1)[0] ?? null;
    }
}
