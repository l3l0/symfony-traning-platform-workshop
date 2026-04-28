<?php

declare(strict_types=1);

namespace App\Controller;

use App\Catalog\CourseCatalog;
use App\Enrollment\CourseEnrollmentInput;
use App\Enrollment\CourseEnrollmentWorkflow;
use App\Entity\Enrollment;
use App\Form\CourseEnrollmentType;
use App\Repository\EnrollmentRepository;
use App\Security\Voter\EnrollmentVoter;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EnrollmentController extends AbstractController
{
    #[Route('/catalog/{slug}/enroll', name: 'app_course_enrollment_new', methods: ['GET', 'POST'])]
    public function new(
        string $slug,
        Request $request,
        CourseCatalog $catalog,
        CourseEnrollmentWorkflow $workflow,
    ): Response {
        $course = $catalog->findBySlug($slug);

        if (null === $course) {
            throw $this->createNotFoundException(sprintf('Course "%s" was not found.', $slug));
        }

        $input = new CourseEnrollmentInput();
        $form = $this->createForm(CourseEnrollmentType::class, $input);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $enrollment = $workflow->enroll($course, $input);

            return $this->redirectToRoute('app_course_enrollment_show', [
                'token' => $enrollment->getAccessToken(),
            ]);
        }

        return $this->render('enrollment/new.html.twig', [
            'course' => $course,
            'form' => $form,
        ], new Response(status: $form->isSubmitted() ? Response::HTTP_UNPROCESSABLE_ENTITY : Response::HTTP_OK));
    }

    #[Route('/enrollments/{token}', name: 'app_course_enrollment_show', methods: ['GET'])]
    public function show(string $token, EnrollmentRepository $enrollments): Response
    {
        $enrollment = $enrollments->findOneByAccessToken($token);

        if (!$enrollment instanceof Enrollment) {
            throw $this->createNotFoundException('Enrollment was not found.');
        }

        $this->denyAccessUnlessGranted(EnrollmentVoter::VIEW, $enrollment);

        return $this->render('enrollment/show.html.twig', [
            'enrollment' => $enrollment,
        ]);
    }
}
