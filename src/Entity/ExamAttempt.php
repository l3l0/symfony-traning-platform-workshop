<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
final class ExamAttempt
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(inversedBy: 'examAttempt')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE', unique: true)]
    private Enrollment $enrollment;

    #[ORM\Column]
    private int $score;

    #[ORM\Column]
    private bool $passed;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $takenAt;

    public function __construct(
        Enrollment $enrollment,
        int $score,
        bool $passed,
        \DateTimeImmutable $takenAt,
    ) {
        $this->score = $score;
        $this->passed = $passed;
        $this->takenAt = $takenAt;
        $this->assignEnrollment($enrollment);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEnrollment(): Enrollment
    {
        return $this->enrollment;
    }

    public function assignEnrollment(Enrollment $enrollment): void
    {
        $this->enrollment = $enrollment;

        if ($enrollment->getExamAttempt() !== $this) {
            $enrollment->attachExamAttempt($this);
        }
    }

    public function getScore(): int
    {
        return $this->score;
    }

    public function isPassed(): bool
    {
        return $this->passed;
    }

    public function getTakenAt(): \DateTimeImmutable
    {
        return $this->takenAt;
    }
}
