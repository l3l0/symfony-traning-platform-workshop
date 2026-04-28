<?php

declare(strict_types=1);

namespace App\Tests\Messenger;

use App\Entity\EnrollmentMessageLog;
use App\Message\EnrollmentConfirmationRequested;
use App\MessageHandler\EnrollmentConfirmationRequestedHandler;
use App\Notification\EnrollmentConfirmationNotifier;
use App\Tests\Notification\SpyNotifier;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Messenger\Transport\InMemory\InMemoryTransport;

final class EnrollmentMessengerTest extends WebTestCase
{
    public function testEnrollmentDispatchesSyncAuditAndQueuesAsyncConfirmation(): void
    {
        $client = static::createClient();
        $client->disableReboot();

        $container = static::getContainer();
        $transport = $container->get('messenger.transport.async');

        self::assertInstanceOf(InMemoryTransport::class, $transport);
        $transport->reset();

        $client->request('GET', '/login');
        $client->submitForm('Sign in', [
            '_username' => 'participant@example.com',
            '_password' => 'symfony-demo',
        ]);
        $client->followRedirect();

        $client->request('GET', '/catalog/symfony-foundations/enroll');
        $client->submitForm('Submit enrollment', [
            'course_enrollment[participantName]' => 'Messenger Candidate',
            'course_enrollment[participantEmail]' => 'participant@example.com',
            'course_enrollment[companyName]' => 'Acme Training',
            'course_enrollment[notes]' => 'Sprawdzam wiadomosci sync i async.',
            'course_enrollment[acceptedTerms]' => '1',
        ]);

        self::assertResponseRedirects();

        $container = static::getContainer();

        /** @var EntityManagerInterface $entityManager */
        $entityManager = $container->get(EntityManagerInterface::class);
        $auditLogs = $entityManager->getRepository(EnrollmentMessageLog::class)->findBy([
            'type' => EnrollmentMessageLog::TYPE_AUDIT,
            'recipientEmail' => 'participant@example.com',
        ]);
        $confirmationLogsBeforeWorker = $entityManager->getRepository(EnrollmentMessageLog::class)->findBy([
            'type' => EnrollmentMessageLog::TYPE_CONFIRMATION,
            'recipientEmail' => 'participant@example.com',
        ]);

        self::assertNotEmpty($auditLogs);
        self::assertSame([], $confirmationLogsBeforeWorker);
        self::assertCount(1, $transport->get());

        $message = $transport->get()[0]->getMessage();
        self::assertInstanceOf(EnrollmentConfirmationRequested::class, $message);
        self::assertSame('participant@example.com', $message->participantEmail);
    }

    public function testAsyncConfirmationHandlerCreatesLogWhenWorkerHandlesMessage(): void
    {
        self::bootKernel();
        $container = static::getContainer();

        /** @var EntityManagerInterface $entityManager */
        $entityManager = $container->get(EntityManagerInterface::class);
        $spyNotifier = new SpyNotifier();
        $handler = new EnrollmentConfirmationRequestedHandler(
            $entityManager,
            new EnrollmentConfirmationNotifier($spyNotifier),
        );
        $handler(new EnrollmentConfirmationRequested(
            enrollmentId: 999,
            participantEmail: 'worker@example.com',
            courseTitle: 'Messenger Worker Demo',
        ));

        $logs = $entityManager->getRepository(EnrollmentMessageLog::class)->findBy([
            'type' => EnrollmentMessageLog::TYPE_CONFIRMATION,
            'recipientEmail' => 'worker@example.com',
        ]);

        self::assertNotEmpty($logs);
        self::assertSame('async', $logs[0]->getPayload()['handledBy'] ?? null);
        self::assertSame('email', $logs[0]->getPayload()['notificationChannel'] ?? null);
        self::assertSame(1, $spyNotifier->sendCount);
    }
}
