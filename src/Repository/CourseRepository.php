<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Course;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Course>
 */
final class CourseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Course::class);
    }

    /**
     * @return list<Course>
     */
    public function findCatalogEntries(): array
    {
        /** @var list<Course> $courses */
        $courses = $this->createQueryBuilder('course')
            ->orderBy('course.title', 'ASC')
            ->getQuery()
            ->getResult()
        ;

        return $courses;
    }

    public function findOneBySlug(string $slug): ?Course
    {
        $course = $this->findOneBy(['slug' => $slug]);

        return $course instanceof Course ? $course : null;
    }
}
