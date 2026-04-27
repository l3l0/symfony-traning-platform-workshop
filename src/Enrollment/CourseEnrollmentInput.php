<?php

declare(strict_types=1);

namespace App\Enrollment;

use Symfony\Component\Validator\Constraints as Assert;

final class CourseEnrollmentInput
{
    public function __construct()
    {
        $this->trainingAddresses[] = new TrainingAddressInput();
    }

    #[Assert\NotBlank(message: 'Provide participant name.')]
    #[Assert\Length(
        min: 3,
        max: 120,
        minMessage: 'Participant name must have at least {{ limit }} characters.',
        maxMessage: 'Participant name cannot be longer than {{ limit }} characters.',
    )]
    public ?string $participantName = '';

    #[Assert\NotBlank(message: 'Provide participant email.')]
    #[Assert\Email(message: 'Provide a valid email address.')]
    #[Assert\Length(max: 180, maxMessage: 'Participant email cannot be longer than {{ limit }} characters.')]
    public ?string $participantEmail = '';

    #[Assert\Length(max: 120, maxMessage: 'Company name cannot be longer than {{ limit }} characters.')]
    public ?string $companyName = '';

    /**
     * @var list<TrainingAddressInput>
     */
    #[Assert\Count(min: 1, minMessage: 'Provide at least one training address.')]
    #[Assert\Valid]
    public array $trainingAddresses = [];

    #[Assert\Length(max: 1500, maxMessage: 'Notes cannot be longer than {{ limit }} characters.')]
    public ?string $notes = '';

    #[Assert\IsTrue(message: 'Accept the enrollment rules.')]
    public bool $acceptedTerms = false;
}
