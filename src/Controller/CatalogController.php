<?php

declare(strict_types=1);

namespace App\Controller;

use App\Catalog\CourseCatalog;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CatalogController extends AbstractController
{
    #[Route('/', name: 'app_catalog_index', methods: ['GET'])]
    public function index(CourseCatalog $catalog): Response
    {
        return $this->render('catalog/index.html.twig', [
            'courses' => $catalog->all(),
        ]);
    }

    #[Route('/catalog/{slug}', name: 'app_catalog_show', methods: ['GET'])]
    public function show(string $slug, CourseCatalog $catalog): Response
    {
        $course = $catalog->findBySlug($slug);

        if (null === $course) {
            throw $this->createNotFoundException(sprintf('Course "%s" was not found.', $slug));
        }

        return $this->render('catalog/show.html.twig', [
            'course' => $course,
        ]);
    }
}
