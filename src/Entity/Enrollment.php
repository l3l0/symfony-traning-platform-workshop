<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\EnrollmentRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EnrollmentRepository::class)]
final class Enrollment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private Course $course;

    #[ORM\Column(length: 120)]
    private string $participantName;

    #[ORM\Column(length: 180)]
    private string $participantEmail;

    #[ORM\Column(length: 120, nullable: true)]
    private ?string $companyName;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $notes;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $acceptedTermsAt;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(length: 64, unique: true)]
    private string $accessToken;

    #[ORM\OneToOne(mappedBy: 'enrollment', targetEntity: ExamAttempt::class, cascade: ['persist'])]
    private ?ExamAttempt $examAttempt = null;

    #[ORM\OneToOne(mappedBy: 'enrollment', targetEntity: Certificate::class, cascade: ['persist'])]
    private ?Certificate $certificate = null;

    public function __construct(
        Course $course,
        string $participantName,
        string $participantEmail,
        ?string $companyName,
        ?string $notes,
        \DateTimeImmutable $acceptedTermsAt,
        \DateTimeImmutable $createdAt,
        string $accessToken,
    ) {
        $this->course = $course;
        $this->participantName = $participantName;
        $this->participantEmail = $participantEmail;
        $this->companyName = $companyName;
        $this->notes = $notes;
        $this->acceptedTermsAt = $acceptedTermsAt;
        $this->createdAt = $createdAt;
        $this->accessToken = $accessToken;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCourse(): Course
    {
        return $this->course;
    }

    public function getParticipantName(): string
    {
        return $this->participantName;
    }

    public function getParticipantEmail(): string
    {
        return $this->participantEmail;
    }

    public function getCompanyName(): ?string
    {
        return $this->companyName;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function getAcceptedTermsAt(): \DateTimeImmutable
    {
        return $this->acceptedTermsAt;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getAccessToken(): string
    {
        return $this->accessToken;
    }

    public function getExamAttempt(): ?ExamAttempt
    {
        return $this->examAttempt;
    }

    public function attachExamAttempt(ExamAttempt $examAttempt): void
    {
        $this->examAttempt = $examAttempt;

        if ($examAttempt->getEnrollment() !== $this) {
            $examAttempt->assignEnrollment($this);
        }
    }

    public function getCertificate(): ?Certificate
    {
        return $this->certificate;
    }

    public function attachCertificate(Certificate $certificate): void
    {
        $this->certificate = $certificate;

        if ($certificate->getEnrollment() !== $this) {
            $certificate->assignEnrollment($this);
        }
    }
}
