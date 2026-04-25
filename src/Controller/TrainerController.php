<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\EnrollmentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TrainerController extends AbstractController
{
    #[Route('/trainer/dashboard', name: 'app_trainer_dashboard', methods: ['GET'])]
    public function dashboard(EnrollmentRepository $enrollments): Response
    {
        return $this->render('trainer/dashboard.html.twig', [
            'latestEnrollments' => $enrollments->findLatest(),
            'totalEnrollments' => $enrollments->count([]),
            'passedExams' => $enrollments->countPassedExams(),
            'renewalsDueSoon' => $enrollments->countCertificatesRenewalDueBefore(new \DateTimeImmutable('+30 days')),
        ]);
    }
}
