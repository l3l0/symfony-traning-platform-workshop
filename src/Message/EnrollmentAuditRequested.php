<?php

declare(strict_types=1);

namespace App\Message;

final readonly class EnrollmentAuditRequested
{
    public function __construct(
        public int $enrollmentId,
        public string $participantEmail,
        public string $courseTitle,
    ) {
    }
}
