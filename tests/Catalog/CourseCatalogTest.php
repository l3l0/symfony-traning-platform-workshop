<?php

declare(strict_types=1);

namespace App\Tests\Catalog;

use App\Catalog\CourseCatalog;
use App\Entity\Course;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

final class CourseCatalogTest extends KernelTestCase
{
    public function testCatalogLoadsSeededCoursesFromDatabase(): void
    {
        self::bootKernel();

        $catalog = static::getContainer()->get(CourseCatalog::class);
        $courses = $catalog->all();

        self::assertGreaterThanOrEqual(1, count($courses));
        self::assertContains('symfony-foundations', array_map(
            static fn (Course $course): string => $course->getSlug(),
            $courses,
        ));

        $course = $catalog->findBySlug('symfony-foundations');

        self::assertNotNull($course);
        self::assertSame('Symfony Foundations', $course->getTitle());
    }
}
