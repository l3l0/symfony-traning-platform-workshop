<?php

declare(strict_types=1);

namespace App\Message;

final readonly class EnrollmentConfirmationRequested
{
    public function __construct(
        public int $enrollmentId,
        public string $participantEmail,
        public string $courseTitle,
    ) {
    }
}
