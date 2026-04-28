<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Security\Core\User\InMemoryUser;

final class EnrollmentControllerTest extends WebTestCase
{
    private const TRAINER_PASSWORD_HASH = '$2y$12$kO.RGSDA.Vvp4VA9tlLbSOLvxuGmJL2mDlTWNuxhErvbbGi9D85M.';

    public function testEnrollmentFormPageRequiresAuthenticatedUser(): void
    {
        $client = static::createClient();
        $client->request('GET', '/catalog/symfony-foundations/enroll');

        self::assertResponseRedirects('/login');
    }

    public function testEnrollmentHappyPathDisplaysSummary(): void
    {
        $client = static::createClient();
        $this->signIn($client);
        $client->request('GET', '/catalog/symfony-foundations/enroll');
        $client->submitForm('Submit enrollment', [
            'course_enrollment[participantName]' => 'Jan Kowalski',
            'course_enrollment[participantEmail]' => 'participant@example.com',
            'course_enrollment[companyName]' => 'Acme Training',
            'course_enrollment[notes]' => 'Skupiam sie na sciezce certyfikacji backendowej.',
            'course_enrollment[acceptedTerms]' => '1',
        ]);

        self::assertResponseRedirects();
        $client->followRedirect();

        self::assertResponseIsSuccessful();
        self::assertPageTitleContains('Enrollment summary');
        self::assertMatchesRegularExpression('#^/enrollments/[a-f0-9]{32}$#', $client->getRequest()->getPathInfo());
        self::assertSelectorTextContains('body', 'Jan Kowalski');
        self::assertSelectorTextContains('body', 'participant@example.com');
        self::assertSelectorTextContains('body', 'Symfony Foundations');
        self::assertSelectorTextContains('body', 'Passed');
        self::assertSelectorTextContains('body', 'CERT-');
    }

    public function testEnrollmentValidationShowsErrors(): void
    {
        $client = static::createClient();
        $this->signIn($client);
        $client->request('GET', '/catalog/symfony-foundations/enroll');
        $client->submitForm('Submit enrollment', [
            'course_enrollment[participantName]' => '',
            'course_enrollment[participantEmail]' => 'not-an-email',
            'course_enrollment[companyName]' => '',
            'course_enrollment[notes]' => '',
        ]);

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorTextContains('body', 'Provide participant name.');
        self::assertSelectorTextContains('body', 'Provide a valid email address.');
        self::assertSelectorTextContains('body', 'Accept the enrollment rules.');
    }

    public function testEnrollmentRejectsMissingCsrfToken(): void
    {
        $client = static::createClient();
        $this->signIn($client);
        $client->request('POST', '/catalog/symfony-foundations/enroll', [
            'course_enrollment' => [
                'participantName' => 'Jan Kowalski',
                'participantEmail' => 'jan.kowalski@example.com',
                'companyName' => 'Acme Training',
                'notes' => 'Chcę przejść ścieżkę od kursu do certyfikatu.',
                'acceptedTerms' => '1',
            ],
        ]);

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorTextContains('body', 'The CSRF token is invalid.');
    }

    public function testEnrollmentSummaryIsNotAvailableForUnknownToken(): void
    {
        $client = static::createClient();
        $this->signIn($client);
        $client->request('GET', '/enrollments/not-existing-token');

        self::assertResponseStatusCodeSame(404);
    }

    public function testEnrollmentSummaryRequiresAuthenticatedUser(): void
    {
        $client = static::createClient();
        $client->request('GET', '/enrollments/not-existing-token');

        self::assertResponseRedirects('/login');
    }

    public function testParticipantCannotOpenAnotherParticipantsSummary(): void
    {
        $client = static::createClient();
        $this->signIn($client);
        $client->request('GET', '/enrollments/feedfacefeedfacefeedfacefeedface');

        self::assertResponseStatusCodeSame(403);
    }

    public function testTrainerCanOpenAnyEnrollmentSummary(): void
    {
        $client = static::createClient();
        $client->loginUser(new InMemoryUser('trainer@example.com', self::TRAINER_PASSWORD_HASH, ['ROLE_TRAINER']));
        $client->request('GET', '/enrollments/feedfacefeedfacefeedfacefeedface');

        self::assertResponseIsSuccessful();
        self::assertPageTitleContains('Enrollment summary');
        self::assertSelectorTextContains('body', 'Demo Candidate');
    }

    private function signIn(KernelBrowser $client): void
    {
        $client->request('GET', '/login');
        $client->submitForm('Sign in', [
            '_username' => 'participant@example.com',
            '_password' => 'symfony-demo',
        ]);
        $client->followRedirect();
    }
}
