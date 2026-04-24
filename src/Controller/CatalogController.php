<?php

declare(strict_types=1);

namespace App\Controller;

use App\Catalog\LearningPathCatalog;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CatalogController extends AbstractController
{
    #[Route('/', name: 'app_catalog_index', methods: ['GET'])]
    public function index(LearningPathCatalog $catalog): Response
    {
        return $this->render('catalog/index.html.twig', [
            'learningPaths' => $catalog->all(),
        ]);
    }

    #[Route('/catalog/{slug}', name: 'app_catalog_show', methods: ['GET'])]
    public function show(string $slug, LearningPathCatalog $catalog): Response
    {
        $learningPath = $catalog->findBySlug($slug);

        if ($learningPath === null) {
            throw $this->createNotFoundException(sprintf('Learning path "%s" was not found.', $slug));
        }

        return $this->render('catalog/show.html.twig', [
            'learningPath' => $learningPath,
        ]);
    }
}
