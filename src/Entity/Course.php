<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\CourseRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CourseRepository::class)]
final class Course
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 64, unique: true)]
    private string $slug;

    #[ORM\Column(length: 64)]
    private string $category;

    #[ORM\Column(length: 120)]
    private string $title;

    #[ORM\Column(type: Types::TEXT)]
    private string $description;

    #[ORM\Column(length: 32)]
    private string $format;

    #[ORM\Column(length: 32)]
    private string $duration;

    #[ORM\Column(length: 64)]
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
