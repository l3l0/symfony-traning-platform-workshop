<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Repository\CourseRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: CourseRepository::class)]
#[ApiResource(
    operations: [
        new GetCollection(),
        new Get(),
    ],
    normalizationContext: ['groups' => ['course:read']],
)]
final class Course
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['course:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 64, unique: true)]
    #[Groups(['course:read'])]
    private string $slug;

    #[ORM\Column(length: 64)]
    #[Groups(['course:read'])]
    private string $category;

    #[ORM\Column(length: 120)]
    #[Groups(['course:read'])]
    private string $title;

    #[ORM\Column(type: Types::TEXT)]
    #[Groups(['course:read'])]
    private string $description;

    #[ORM\Column(length: 32)]
    #[Groups(['course:read'])]
    private string $format;

    #[ORM\Column(length: 32)]
    #[Groups(['course:read'])]
    private string $duration;

    #[ORM\Column(length: 64)]
    #[Groups(['course:read'])]
    private string $nextStep;

    public function __construct(
        string $slug,
        string $category,
        string $title,
        string $description,
        string $format,
        string $duration,
        string $nextStep,
    ) {
        $this->slug = $slug;
        $this->category = $category;
        $this->title = $title;
        $this->description = $description;
        $this->format = $format;
        $this->duration = $duration;
        $this->nextStep = $nextStep;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getFormat(): string
    {
        return $this->format;
    }

    public function getDuration(): string
    {
        return $this->duration;
    }

    public function getNextStep(): string
    {
        return $this->nextStep;
    }
}
