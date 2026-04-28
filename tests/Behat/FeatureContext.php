<?php

declare(strict_types=1);

namespace App\Tests\Behat;

use Behat\Behat\Context\Context;
use Behat\Step\Given;
use Behat\Step\Then;
use Behat\Step\When;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\HttpKernel\KernelInterface;

final class FeatureContext implements Context
{
    private KernelBrowser $client;
    private ?Crawler $crawler = null;

    public function __construct(KernelInterface $kernel)
    {
        $this->client = new KernelBrowser($kernel);
    }

    #[Given('uczestnik :email jest zalogowany')]
    public function participantIsLoggedIn(string $email): void
    {
        $this->crawler = $this->client->request('GET', '/catalog/symfony-foundations/enroll');
        $this->assertRedirectPath('/login');
        $this->crawler = $this->client->followRedirect();
        $this->client->submitForm('Sign in', [
            '_username' => $email,
            '_password' => 'symfony-demo',
        ]);
        $this->crawler = $this->client->followRedirect();

        $this->assertSuccessfulResponse();
        $this->assertCurrentPath('/catalog/symfony-foundations/enroll');
        $this->assertPageContains($email);
    }

    #[When('zapisuje sie na kurs :courseSlug jako :participantName')]
    public function participantEnrollsInCourse(string $courseSlug, string $participantName): void
    {
        $this->crawler = $this->client->request('GET', sprintf('/catalog/%s/enroll', $courseSlug));
        $this->assertSuccessfulResponse();

        $this->client->submitForm('Submit enrollment', [
            'course_enrollment[participantName]' => $participantName,
            'course_enrollment[participantEmail]' => 'participant@example.com',
            'course_enrollment[companyName]' => 'Behat Academy',
            'course_enrollment[notes]' => 'Acceptance criteria smoke test.',
            'course_enrollment[acceptedTerms]' => '1',
        ]);

        $this->assertRedirect();
        $this->crawler = $this->client->followRedirect();
    }

    #[When('anonimowy uzytkownik otwiera formularz zapisu :courseSlug')]
    public function anonymousUserOpensEnrollmentForm(string $courseSlug): void
    {
        $this->crawler = $this->client->request('GET', sprintf('/catalog/%s/enroll', $courseSlug));
    }

    #[Then('widzi podsumowanie zapisu dla :participantName')]
    public function participantSeesEnrollmentSummary(string $participantName): void
    {
        $this->assertSuccessfulResponse();
        $this->assertCrawlerIsAvailable();
        $this->assertCurrentPathStartsWith('/enrollments/');
        $this->assertPageContains($participantName);
    }

    #[Then('podsumowanie zawiera certyfikat')]
    public function summaryContainsCertificate(): void
    {
        $this->assertCrawlerIsAvailable();
        $this->assertPageContains('CERT-');
    }

    #[Then('zostaje przekierowany do logowania')]
    public function userIsRedirectedToLogin(): void
    {
        $this->assertRedirectPath('/login');
    }

    private function assertSuccessfulResponse(): void
    {
        $response = $this->client->getResponse();

        if (!$response->isSuccessful()) {
            throw new \RuntimeException(sprintf('Expected successful response, got HTTP %d.', $response->getStatusCode()));
        }
    }

    private function assertRedirect(): void
    {
        $response = $this->client->getResponse();

        if (!$response->isRedirect()) {
            throw new \RuntimeException(sprintf('Expected redirect response, got HTTP %d.', $response->getStatusCode()));
        }
    }

    private function assertRedirectPath(string $expectedPath): void
    {
        $this->assertRedirect();

        $location = (string) $this->client->getResponse()->headers->get('Location');
        $actualPath = parse_url($location, PHP_URL_PATH);

        if ($actualPath !== $expectedPath) {
            throw new \RuntimeException(sprintf('Expected redirect to "%s", got "%s".', $expectedPath, $location));
        }
    }

    private function assertCurrentPath(string $expectedPath): void
    {
        $actualPath = $this->client->getRequest()->getPathInfo();

        if ($actualPath !== $expectedPath) {
            throw new \RuntimeException(sprintf('Expected path "%s", got "%s".', $expectedPath, $actualPath));
        }
    }

    private function assertCurrentPathStartsWith(string $expectedPrefix): void
    {
        $actualPath = $this->client->getRequest()->getPathInfo();

        if (!str_starts_with($actualPath, $expectedPrefix)) {
            throw new \RuntimeException(sprintf('Expected path starting with "%s", got "%s".', $expectedPrefix, $actualPath));
        }
    }

    private function assertPageContains(string $expectedText): void
    {
        $this->assertCrawlerIsAvailable();

        if (!str_contains($this->crawler->filter('body')->text(), $expectedText)) {
            throw new \RuntimeException(sprintf('Expected page to contain "%s".', $expectedText));
        }
    }

    private function assertCrawlerIsAvailable(): void
    {
        if (!$this->crawler instanceof Crawler) {
            throw new \RuntimeException('No crawler is available for the current Behat step.');
        }
    }
}
