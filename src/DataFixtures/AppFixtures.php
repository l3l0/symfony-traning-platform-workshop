<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Course;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        foreach (self::catalogEntries() as $course) {
            $manager->persist($course);
        }

        $manager->flush();
    }

    /**
     * @return list<Course>
     */
    private static function catalogEntries(): array
    {
        return [
            new Course(
                slug: 'symfony-foundations',
                category: 'Training path',
                title: 'Symfony Foundations',
                description: 'Hands-on track for teams building maintainable Symfony applications with a strong delivery workflow.',
                format: 'Instructor-led',
                duration: '2 days',
                nextStep: 'Team workshop',
            ),
            new Course(
                slug: 'developer-certification-sprint',
                category: 'Exam preparation',
                title: 'Developer Certification Sprint',
                description: 'Focused preparation for certification candidates who need structured revision and guided practice.',
                format: 'Blended',
                duration: '5 sessions',
                nextStep: 'Exam attempt',
            ),
            new Course(
                slug: 'renewal-accelerator',
                category: 'Recertification',
                title: 'Renewal Accelerator',
                description: 'Compact program for professionals extending an active certification with updated platform knowledge.',
                format: 'Remote',
                duration: '1 day',
                nextStep: 'Renewal review',
            ),
        ];
    }
}
