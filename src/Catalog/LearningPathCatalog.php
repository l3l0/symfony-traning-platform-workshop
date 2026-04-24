<?php

declare(strict_types=1);

namespace App\Catalog;

final class LearningPathCatalog
{
    /**
     * @return list<LearningPath>
     */
    public function all(): array
    {
        return [
            new LearningPath(
                'symfony-foundations',
                'Training Path',
                'Symfony Foundations',
                'Hands-on entry point into the Symfony request lifecycle, project structure, and delivery workflow.',
                'Team workshop',
                '2 days',
                'Move into project-specific live coding modules.',
            ),
            new LearningPath(
                'backend-certification-prep',
                'Certification Path',
                'Backend Certification Prep',
                'Structured preparation for the certification journey, from framework essentials to validation scenarios.',
                'Cohort mentoring',
                '4 weeks',
                'Schedule mock exam and feedback review.',
            ),
            new LearningPath(
                'platform-renewal-workshop',
                'Renewal Path',
                'Platform Renewal Workshop',
                'Compact workshop for teams that need to refresh delivery standards before the next certification window.',
                'Remote session',
                '1 day',
                'Prepare renewal checklist and target date.',
            ),
        ];
    }

    public function findBySlug(string $slug): ?LearningPath
    {
        foreach ($this->all() as $learningPath) {
            if ($learningPath->slug === $slug) {
                return $learningPath;
            }
        }

        return null;
    }
}
