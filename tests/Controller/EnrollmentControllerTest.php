<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class EnrollmentControllerTest extends WebTestCase
{
    public function testEnrollmentFormPageIsReachable(): void
    {
        $client = static::createClient();
        $client->request('GET', '/catalog/symfony-foundations/enroll');

        self::assertResponseIsSuccessful();
        self::assertPageTitleContains('Enroll in Symfony Foundations');
        self::assertSelectorExists('form');
        self::assertSelectorExists('[data-symfony--ux-autocomplete--autocomplete-url-value="/autocomplete/course_autocomplete_field"]');
        self::assertSelectorExists('[data-controller="address-collection"]');
        self::assertSelectorExists('[data-address-collection-prototype-value*="__name__"]');
        self::assertSelectorExists('select[name="course_enrollment[trainingAddresses][0][province]"]');
        self::assertSelectorExists('option[value="mazowieckie:warszawa"][data-province="mazowieckie"]');
        self::assertSelectorTextContains('body', 'Follow-up course');
        self::assertSelectorTextContains('body', 'Training addresses');
        self::assertSelectorTextContains('body', 'Submit enrollment');
    }

    public function testCourseAutocompleteEndpointSearchesCourses(): void
    {
        $client = static::createClient();
        $client->request('GET', '/autocomplete/course_autocomplete_field?query=sym');

        self::assertResponseIsSuccessful();

        /** @var array{results: list<array{text: string, value: string}>, next_page: string|null} $payload */
        $payload = json_decode((string) $client->getResponse()->getContent(), true, flags: JSON_THROW_ON_ERROR);

        self::assertSame('Symfony Foundations', $payload['results'][0]['text']);
        self::assertMatchesRegularExpression('/^\d+$/', $payload['results'][0]['value']);
        self::assertNull($payload['next_page']);
    }

    public function testEnrollmentHappyPathDisplaysSummary(): void
    {
        $client = static::createClient();
        $client->request('GET', '/catalog/symfony-foundations/enroll');
        $client->submitForm('Submit enrollment', [
            'course_enrollment[participantName]' => 'Jan Kowalski',
            'course_enrollment[participantEmail]' => 'jan.kowalski@example.com',
            'course_enrollment[companyName]' => 'Acme Training',
            'course_enrollment[trainingAddresses][0][province]' => 'mazowieckie',
            'course_enrollment[trainingAddresses][0][city]' => 'mazowieckie:warszawa',
            'course_enrollment[trainingAddresses][0][streetAddress]' => 'ul. Prosta 1, sala 42',
            'course_enrollment[notes]' => 'Skupiam sie na sciezce certyfikacji backendowej.',
            'course_enrollment[acceptedTerms]' => '1',
        ]);

        self::assertResponseRedirects();
        $client->followRedirect();

        self::assertResponseIsSuccessful();
        self::assertPageTitleContains('Enrollment summary');
        self::assertMatchesRegularExpression('#^/enrollments/[a-f0-9]{32}$#', $client->getRequest()->getPathInfo());
        self::assertSelectorTextContains('body', 'Jan Kowalski');
        self::assertSelectorTextContains('body', 'Symfony Foundations');
        self::assertSelectorTextContains('body', 'Passed');
        self::assertSelectorTextContains('body', 'CERT-');
    }

    public function testEnrollmentRejectsCityFromAnotherProvince(): void
    {
        $client = static::createClient();
        $client->request('GET', '/catalog/symfony-foundations/enroll');
        $client->submitForm('Submit enrollment', [
            'course_enrollment[participantName]' => 'Jan Kowalski',
            'course_enrollment[participantEmail]' => 'jan.kowalski@example.com',
            'course_enrollment[companyName]' => 'Acme Training',
            'course_enrollment[trainingAddresses][0][province]' => 'mazowieckie',
            'course_enrollment[trainingAddresses][0][city]' => 'pomorskie:gdansk',
            'course_enrollment[trainingAddresses][0][streetAddress]' => 'ul. Prosta 1, sala 42',
            'course_enrollment[acceptedTerms]' => '1',
        ]);

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorTextContains('body', 'Choose a city from the selected province.');
    }

    public function testEnrollmentRequiresAtLeastOneTrainingAddress(): void
    {
        $client = static::createClient();
        $client->request('GET', '/catalog/symfony-foundations/enroll');
        $client->submitForm('Submit enrollment', [
            'course_enrollment[participantName]' => 'Jan Kowalski',
            'course_enrollment[participantEmail]' => 'jan.kowalski@example.com',
            'course_enrollment[companyName]' => 'Acme Training',
            'course_enrollment[trainingAddresses][0][province]' => '',
            'course_enrollment[trainingAddresses][0][city]' => '',
            'course_enrollment[trainingAddresses][0][streetAddress]' => '',
            'course_enrollment[acceptedTerms]' => '1',
        ]);

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorTextContains('body', 'Provide at least one training address.');
    }

    public function testEnrollmentValidationShowsErrors(): void
    {
        $client = static::createClient();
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
        $client->request('GET', '/enrollments/not-existing-token');

        self::assertResponseStatusCodeSame(404);
    }
}
