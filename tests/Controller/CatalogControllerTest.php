<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class CatalogControllerTest extends WebTestCase
{
    public function testCatalogPageIsReachable(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');

        self::assertResponseIsSuccessful();
        self::assertPageTitleContains('Certification Platform');
        self::assertSelectorExists('main h1');
        self::assertGreaterThanOrEqual(1, $crawler->filter('[data-learning-path-card]')->count());
        self::assertSelectorExists('a[href="/catalog/symfony-foundations"]');
        self::assertSelectorTextContains('body', 'Symfony Foundations');
    }

    public function testLearningPathDetailsPageIsReachable(): void
    {
        $client = static::createClient();
        $client->request('GET', '/catalog/symfony-foundations');

        self::assertResponseIsSuccessful();
        self::assertPageTitleContains('Symfony Foundations');
        self::assertSelectorTextContains('main h1', 'Symfony Foundations');
        self::assertSelectorTextContains('body', 'Back to catalog');
        self::assertSelectorTextContains('body', 'Team workshop');
    }

    public function testUnknownLearningPathReturnsNotFound(): void
    {
        $client = static::createClient();
        $client->request('GET', '/catalog/not-existing');

        self::assertResponseStatusCodeSame(404);
    }
}
