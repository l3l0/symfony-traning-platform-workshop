<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CatalogController extends AbstractController
{
    #[Route('/', name: 'app_catalog_index', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('catalog/index.html.twig', [
            'paths' => [
                [
                    'category' => 'Training Path',
                    'title' => 'Symfony Foundations',
                    'description' => 'Hands-on entry point into the Symfony request lifecycle, project structure, and delivery workflow.',
                    'format' => 'Team workshop',
                    'duration' => '2 days',
                    'nextStep' => 'Move into project-specific live coding modules.',
                ],
                [
                    'category' => 'Certification Path',
                    'title' => 'Backend Certification Prep',
                    'description' => 'Structured preparation for the certification journey, from framework essentials to validation scenarios.',
                    'format' => 'Cohort mentoring',
                    'duration' => '4 weeks',
                    'nextStep' => 'Schedule mock exam and feedback review.',
                ],
                [
                    'category' => 'Renewal Path',
                    'title' => 'Platform Renewal Workshop',
                    'description' => 'Compact workshop for teams that need to refresh delivery standards before the next certification window.',
                    'format' => 'Remote session',
                    'duration' => '1 day',
                    'nextStep' => 'Prepare renewal checklist and target date.',
                ],
            ],
        ]);
    }
}
