<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class SecurityControllerTest extends WebTestCase
{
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

    public function testLoginRejectsInvalidLdapPassword(): void
    {
        $client = static::createClient();
        $client->request('GET', '/login');
        $client->submitForm('Sign in', [
            '_username' => 'participant@example.com',
            '_password' => 'not-the-ldap-password',
        ]);

        self::assertResponseRedirects('/login');
        $client->followRedirect();

        self::assertResponseStatusCodeSame(401);
        self::assertSelectorExists('form');
    }

    public function testTrainerDashboardRejectsRegularUser(): void
    {
        $client = static::createClient();
        $this->signIn($client, 'participant@example.com');
        $client->request('GET', '/trainer/dashboard');

        self::assertResponseStatusCodeSame(403);
    }

    public function testTrainerDashboardIsReachableForTrainer(): void
    {
        $client = static::createClient();
        $this->signIn($client, 'trainer@example.com');
        $client->request('GET', '/trainer/dashboard');

        self::assertResponseIsSuccessful();
        self::assertPageTitleContains('Trainer dashboard');
        self::assertSelectorTextContains('body', 'Latest enrollments');
    }

    private function signIn(KernelBrowser $client, string $username): void
    {
        $client->request('GET', '/login');
        $client->submitForm('Sign in', [
            '_username' => $username,
            '_password' => 'symfony-demo',
        ]);

        self::assertResponseRedirects();
        $client->followRedirect();
    }
}
