<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Certificate;
use App\Entity\Course;
use App\Entity\Enrollment;
use App\Entity\ExamAttempt;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $courses = [];

        foreach (self::catalogEntries() as $course) {
            $manager->persist($course);
            $courses[$course->getSlug()] = $course;
        }

        $createdAt = new \DateTimeImmutable('2026-04-20T09:00:00+00:00');
        $examTakenAt = $createdAt->modify('+2 hours');
        $certificateIssuedAt = $createdAt->modify('+1 day');

        $enrollment = new Enrollment(
            course: $courses['developer-certification-sprint'],
            participantName: 'Demo Candidate',
            participantEmail: 'demo.candidate@example.com',
            companyName: 'Example Academy',
            notes: 'Fixture enrollment for the public certificate verification API example.',
            acceptedTermsAt: $createdAt,
            createdAt: $createdAt,
            accessToken: 'feedfacefeedfacefeedfacefeedface',
        );
        $examAttempt = new ExamAttempt(
            enrollment: $enrollment,
            score: 91,
            passed: true,
            takenAt: $examTakenAt,
        );
        $certificate = new Certificate(
            enrollment: $enrollment,
            code: 'CERT-2026-DEMO-001',
            issuedAt: $certificateIssuedAt,
            validUntil: $certificateIssuedAt->modify('+2 years'),
            renewalDueAt: $certificateIssuedAt->modify('+22 months'),
        );

        $manager->persist($enrollment);
        $manager->persist($examAttempt);
        $manager->persist($certificate);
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
