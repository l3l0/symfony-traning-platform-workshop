<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ApiPlatformControllerTest extends WebTestCase
{
    public function testCourseCollectionIsPublic(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/courses', server: [
            'HTTP_ACCEPT' => 'application/ld+json',
        ]);

        self::assertResponseIsSuccessful();

        $payload = $this->decodeResponse($client->getResponse()->getContent());
        $memberBySlug = $this->indexCoursesBySlug($payload['member']);

        self::assertSame('/api/courses', $payload['@id']);
        self::assertSame('Collection', $payload['@type']);
        self::assertCount(3, $payload['member']);
        self::assertSame(3, $payload['totalItems']);
        self::assertArrayHasKey('symfony-foundations', $memberBySlug);
        self::assertSame('Symfony Foundations', $memberBySlug['symfony-foundations']['title']);
    }

    public function testCourseItemReturnsSelectedFields(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/courses', server: [
            'HTTP_ACCEPT' => 'application/ld+json',
        ]);

        $payload = $this->decodeResponse($client->getResponse()->getContent());
        $memberBySlug = $this->indexCoursesBySlug($payload['member']);
        $courseIri = $memberBySlug['symfony-foundations']['@id'];

        $client->request('GET', $courseIri, server: [
            'HTTP_ACCEPT' => 'application/ld+json',
        ]);

        self::assertResponseIsSuccessful();

        $coursePayload = $this->decodeResponse($client->getResponse()->getContent());

        self::assertSame($courseIri, $coursePayload['@id']);
        self::assertSame('Symfony Foundations', $coursePayload['title']);
        self::assertSame('Team workshop', $coursePayload['nextStep']);
        self::assertArrayNotHasKey('enrollments', $coursePayload);
    }

    public function testCertificateCollectionIsPublicButSanitized(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/certificates', server: [
            'HTTP_ACCEPT' => 'application/ld+json',
        ]);

        self::assertResponseIsSuccessful();

        $payload = $this->decodeResponse($client->getResponse()->getContent());
        self::assertCount(1, $payload['member']);

        $certificate = $payload['member'][0];

        self::assertSame('CERT-2026-DEMO-001', $certificate['code']);
        self::assertSame('developer-certification-sprint', $certificate['courseSlug']);
        self::assertSame('Developer Certification Sprint', $certificate['courseTitle']);
        self::assertArrayNotHasKey('participantEmail', $certificate);
        self::assertArrayNotHasKey('enrollment', $certificate);
    }

    public function testCertificateItemIsPublicButSanitized(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/certificates', server: [
            'HTTP_ACCEPT' => 'application/ld+json',
        ]);

        $payload = $this->decodeResponse($client->getResponse()->getContent());
        $certificateIri = $payload['member'][0]['@id'];

        $client->request('GET', $certificateIri, server: [
            'HTTP_ACCEPT' => 'application/ld+json',
        ]);

        self::assertResponseIsSuccessful();

        $certificatePayload = $this->decodeResponse($client->getResponse()->getContent());

        self::assertSame($certificateIri, $certificatePayload['@id']);
        self::assertSame('CERT-2026-DEMO-001', $certificatePayload['code']);
        self::assertSame('Developer Certification Sprint', $certificatePayload['courseTitle']);
        self::assertArrayNotHasKey('participantName', $certificatePayload);
        self::assertArrayNotHasKey('participantEmail', $certificatePayload);
        self::assertArrayNotHasKey('enrollment', $certificatePayload);
    }

    public function testApiDocumentationUiIsReachable(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/docs', server: [
            'HTTP_ACCEPT' => 'text/html',
        ]);

        self::assertResponseIsSuccessful();
        self::assertStringContainsString('Certification Platform API', (string) $client->getResponse()->getContent());
    }

    public function testOpenApiSpecificationIsReachable(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/docs.jsonopenapi', server: [
            'HTTP_ACCEPT' => 'application/vnd.openapi+json',
        ]);

        self::assertResponseIsSuccessful();

        $payload = $this->decodeResponse($client->getResponse()->getContent());

        self::assertStringStartsWith('3.', (string) ($payload['openapi'] ?? ''));
        self::assertArrayHasKey('/api/courses', $payload['paths']);
        self::assertArrayHasKey('/api/certificates', $payload['paths']);
    }

    /**
     * @param array<int, array<string, mixed>> $courses
     *
     * @return array<string, array<string, mixed>>
     */
    private function indexCoursesBySlug(array $courses): array
    {
        $indexedCourses = [];

        foreach ($courses as $course) {
            $indexedCourses[$course['slug']] = $course;
        }

        return $indexedCourses;
    }

    /**
     * @return array<string, mixed>
     */
    private function decodeResponse(string $content): array
    {
        return json_decode($content, true, flags: JSON_THROW_ON_ERROR);
    }
}
