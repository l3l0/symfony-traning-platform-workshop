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
        self::assertSelectorTextContains('body', 'Symfony Foundations');
    }
}
