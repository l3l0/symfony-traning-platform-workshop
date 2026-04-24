<?php

declare(strict_types=1);

namespace App\Catalog;

final readonly class LearningPath
{
    public function __construct(
        public string $slug,
        public string $category,
        public string $title,
        public string $description,
        public string $format,
        public string $duration,
        public string $nextStep,
    ) {
    }
}
