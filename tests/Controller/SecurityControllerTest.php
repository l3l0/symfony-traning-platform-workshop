<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Security\Core\User\InMemoryUser;

final class SecurityControllerTest extends WebTestCase
{
    private const PARTICIPANT_PASSWORD_HASH = '$2y$12$Gjp.2pRYhpcf0oXaMDjfWu9gvdKNZa3PyroXRGjiX/cCWKwUpWioq';
    private const TRAINER_PASSWORD_HASH = self::PARTICIPANT_PASSWORD_HASH;

    public function testLoginPageIsReachable(): void
    {
        $client = static::createClient();
        $client->request('GET', '/login');

        self::assertResponseIsSuccessful();
        self::assertPageTitleContains('Sign in');
        self::assertSelectorExists('form');
    }

    public function testAnonymousUserIsRedirectedToLoginWhenOpeningProtectedRoute(): void
    {
        $client = static::createClient();
        $client->request('GET', '/catalog/symfony-foundations/enroll');

        self::assertResponseRedirects('/login');
    }

    public function testLoginRedirectsBackToProtectedEnrollmentRoute(): void
    {
        $client = static::createClient();
        $client->request('GET', '/catalog/symfony-foundations/enroll');
        $client->followRedirect();
        $client->submitForm('Sign in', [
            '_username' => 'participant@example.com',
            '_password' => 'symfony-demo',
        ]);

        self::assertResponseRedirects('/catalog/symfony-foundations/enroll');
        $client->followRedirect();

        self::assertResponseIsSuccessful();
        self::assertPageTitleContains('Enroll in Symfony Foundations');
        self::assertSelectorTextContains('body', 'participant@example.com');
    }

    public function testTrainerDashboardRejectsRegularUser(): void
    {
        $client = static::createClient();
        $client->loginUser(new InMemoryUser('participant@example.com', self::PARTICIPANT_PASSWORD_HASH, ['ROLE_USER']));
        $client->request('GET', '/trainer/dashboard');

        self::assertResponseStatusCodeSame(403);
    }

    public function testTrainerCanSignInAndOpenDashboard(): void
    {
        $client = static::createClient();
        $client->request('GET', '/trainer/dashboard');

        self::assertResponseRedirects('/login');
        $client->followRedirect();
        $client->submitForm('Sign in', [
            '_username' => 'trainer@example.com',
            '_password' => 'symfony-demo',
        ]);

        self::assertResponseRedirects('/trainer/dashboard');
        $client->followRedirect();

        self::assertResponseIsSuccessful();
        self::assertPageTitleContains('Trainer dashboard');
        self::assertSelectorTextContains('body', 'Renewals due in 30 days');
    }

    public function testTrainerDashboardIsReachableForTrainer(): void
    {
        $client = static::createClient();
        $client->loginUser(new InMemoryUser('trainer@example.com', self::TRAINER_PASSWORD_HASH, ['ROLE_TRAINER']));
        $client->request('GET', '/trainer/dashboard');

        self::assertResponseIsSuccessful();
        self::assertPageTitleContains('Trainer dashboard');
        self::assertSelectorTextContains('body', 'Latest enrollments');
    }
}
