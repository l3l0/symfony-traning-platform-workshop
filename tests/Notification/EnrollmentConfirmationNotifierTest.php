<?php

declare(strict_types=1);

namespace App\Tests\Notification;

use App\Notification\EnrollmentConfirmationNotification;
use App\Notification\EnrollmentConfirmationNotifier;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Notifier\Recipient\EmailRecipientInterface;

final class EnrollmentConfirmationNotifierTest extends TestCase
{
    public function testSendsEmailNotificationToParticipant(): void
    {
        $spyNotifier = new SpyNotifier();
        $confirmationNotifier = new EnrollmentConfirmationNotifier($spyNotifier);

        $confirmationNotifier->send('student@example.com', 'Symfony Foundations');

        self::assertSame(1, $spyNotifier->sendCount);
        self::assertNotNull($spyNotifier->notification);
        self::assertInstanceOf(EnrollmentConfirmationNotification::class, $spyNotifier->notification);
        self::assertStringContainsString('Symfony Foundations', $spyNotifier->notification->getSubject());
        self::assertStringContainsString('Symfony Foundations', $spyNotifier->notification->getContent());
        self::assertCount(1, $spyNotifier->recipients);

        $recipient = $spyNotifier->recipients[0];
        self::assertInstanceOf(EmailRecipientInterface::class, $recipient);
        self::assertSame('student@example.com', $recipient->getEmail());
        self::assertSame(['email'], $spyNotifier->notification->getChannels($recipient));
    }
}
