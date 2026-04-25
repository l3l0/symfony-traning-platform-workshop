<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Enrollment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Enrollment>
 */
final class EnrollmentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Enrollment::class);
    }

    public function findOneByAccessToken(string $accessToken): ?Enrollment
    {
        $enrollment = $this->findOneBy(['accessToken' => $accessToken]);

        return $enrollment instanceof Enrollment ? $enrollment : null;
    }

    /**
     * @return list<Enrollment>
     */
    public function findLatest(int $limit = 8): array
    {
        $results = $this->createQueryBuilder('enrollment')
            ->leftJoin('enrollment.course', 'course')
            ->addSelect('course')
            ->leftJoin('enrollment.examAttempt', 'examAttempt')
            ->addSelect('examAttempt')
            ->leftJoin('enrollment.certificate', 'certificate')
            ->addSelect('certificate')
            ->orderBy('enrollment.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        return array_values(array_filter($results, static fn (mixed $enrollment): bool => $enrollment instanceof Enrollment));
    }

    public function countPassedExams(): int
    {
        return (int) $this->createQueryBuilder('enrollment')
            ->select('COUNT(examAttempt.id)')
            ->innerJoin('enrollment.examAttempt', 'examAttempt')
            ->andWhere('examAttempt.passed = :passed')
            ->setParameter('passed', true)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countCertificatesRenewalDueBefore(\DateTimeImmutable $renewalDueBefore): int
    {
        return (int) $this->createQueryBuilder('enrollment')
            ->select('COUNT(certificate.id)')
            ->innerJoin('enrollment.certificate', 'certificate')
            ->andWhere('certificate.renewalDueAt <= :renewalDueBefore')
            ->setParameter('renewalDueBefore', $renewalDueBefore)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
