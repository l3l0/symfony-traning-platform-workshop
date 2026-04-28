<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Index(columns: ['enrollment_id'])]
#[ORM\Index(columns: ['message_type'])]
final class EnrollmentMessageLog
{
    public const TYPE_AUDIT = 'audit';
    public const TYPE_CONFIRMATION = 'confirmation';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private int $enrollmentId;

    #[ORM\Column(name: 'message_type', length: 40)]
    private string $type;

    #[ORM\Column(length: 180)]
    private string $recipientEmail;

    /**
     * @var array<string, mixed>
     */
    #[ORM\Column(type: Types::JSON)]
    private array $payload;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $createdAt;

    /**
     * @param array<string, mixed> $payload
     */
    public function __construct(
        int $enrollmentId,
        string $type,
        string $recipientEmail,
        array $payload,
        \DateTimeImmutable $createdAt,
    ) {
        $this->enrollmentId = $enrollmentId;
        $this->type = $type;
        $this->recipientEmail = $recipientEmail;
        $this->payload = $payload;
        $this->createdAt = $createdAt;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEnrollmentId(): int
    {
        return $this->enrollmentId;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getRecipientEmail(): string
    {
        return $this->recipientEmail;
    }

    /**
     * @return array<string, mixed>
     */
    public function getPayload(): array
    {
        return $this->payload;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
