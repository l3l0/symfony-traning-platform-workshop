<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
final class Certificate
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(inversedBy: 'certificate')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE', unique: true)]
    private Enrollment $enrollment;

    #[ORM\Column(length: 64, unique: true)]
    private string $code;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $issuedAt;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $validUntil;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $renewalDueAt;

    public function __construct(
        Enrollment $enrollment,
        string $code,
        \DateTimeImmutable $issuedAt,
        \DateTimeImmutable $validUntil,
        \DateTimeImmutable $renewalDueAt,
    ) {
        $this->code = $code;
        $this->issuedAt = $issuedAt;
        $this->validUntil = $validUntil;
        $this->renewalDueAt = $renewalDueAt;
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

        if ($enrollment->getCertificate() !== $this) {
            $enrollment->attachCertificate($this);
        }
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getIssuedAt(): \DateTimeImmutable
    {
        return $this->issuedAt;
    }

    public function getValidUntil(): \DateTimeImmutable
    {
        return $this->validUntil;
    }

    public function getRenewalDueAt(): \DateTimeImmutable
    {
        return $this->renewalDueAt;
    }
}
