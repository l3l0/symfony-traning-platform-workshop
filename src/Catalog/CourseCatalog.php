<?php

declare(strict_types=1);

namespace App\Catalog;

use App\Entity\Course;
use App\Repository\CourseRepository;

final readonly class CourseCatalog
{
    public function __construct(private CourseRepository $courses)
    {
    }

    /**
     * @return list<Course>
     */
    public function all(): array
    {
        return $this->courses->findCatalogEntries();
    }

    public function findBySlug(string $slug): ?Course
    {
        return $this->courses->findOneBySlug($slug);
    }
}
