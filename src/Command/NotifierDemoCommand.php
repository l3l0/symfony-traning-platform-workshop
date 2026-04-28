<?php

declare(strict_types=1);

namespace App\Command;

use App\Notification\EnrollmentConfirmationNotifier;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:notifier:demo',
    description: 'Send a demo enrollment confirmation email through Symfony Notifier.',
)]
final readonly class NotifierDemoCommand
{
    public function __construct(private EnrollmentConfirmationNotifier $confirmationNotifier)
    {
    }

    public function __invoke(
        SymfonyStyle $io,
        #[Argument(description: 'Recipient email address')]
        string $recipientEmail = 'participant@example.com',
        #[Option(description: 'Course title used in the email subject and body')]
        string $courseTitle = 'Symfony Foundations',
    ): int {
        $this->confirmationNotifier->send($recipientEmail, $courseTitle);

        $io->success(sprintf('Sent demo confirmation email to %s.', $recipientEmail));
        $io->text('Open MailCatcher: make mailcatcher-url');

        return Command::SUCCESS;
    }
}
