<?php

declare(strict_types=1);

namespace App\Enrollment;

use App\Entity\Certificate;
use App\Entity\Course;
use App\Entity\Enrollment;
use App\Entity\ExamAttempt;
use Doctrine\ORM\EntityManagerInterface;

final readonly class CourseEnrollmentWorkflow
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function enroll(Course $course, CourseEnrollmentInput $input): Enrollment
    {
        $createdAt = new \DateTimeImmutable();
        $enrollment = new Enrollment(
            $course,
            trim((string) $input->participantName),
            strtolower(trim((string) $input->participantEmail)),
            $this->normalizeNullableString($input->companyName),
            $this->normalizeNullableString($input->notes),
            $createdAt,
            $createdAt,
            $this->buildAccessToken(),
        );

        $takenAt = $createdAt->modify('+14 days');
        $examAttempt = new ExamAttempt($enrollment, 86, true, $takenAt);
        $certificate = new Certificate(
            $enrollment,
            $this->buildCertificateCode($course, $takenAt),
            $takenAt,
            $takenAt->modify('+3 years'),
            $takenAt->modify('+2 years +9 months'),
        );

        $enrollment->attachExamAttempt($examAttempt);
        $enrollment->attachCertificate($certificate);

        $this->entityManager->persist($enrollment);
        $this->entityManager->persist($examAttempt);
        $this->entityManager->persist($certificate);
        $this->entityManager->flush();

        return $enrollment;
    }

    private function normalizeNullableString(?string $value): ?string
    {
        $trimmed = trim((string) $value);

        return $trimmed === '' ? null : $trimmed;
    }

    private function buildCertificateCode(Course $course, \DateTimeImmutable $issuedAt): string
    {
        $prefix = strtoupper(substr(str_replace('-', '', $course->getSlug()), 0, 8));
        $suffix = strtoupper(bin2hex(random_bytes(6)));

        return sprintf('CERT-%s-%s-%s', $prefix, $issuedAt->format('YmdHis'), $suffix);
    }

    private function buildAccessToken(): string
    {
        return bin2hex(random_bytes(16));
    }
}
