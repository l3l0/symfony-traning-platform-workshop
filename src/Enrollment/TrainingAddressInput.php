<?php

declare(strict_types=1);

namespace App\Enrollment;

use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

final class TrainingAddressInput
{
    #[Assert\NotBlank(message: 'Choose province.')]
    public ?string $province = null;

    #[Assert\NotBlank(message: 'Choose city.')]
    public ?string $city = null;

    #[Assert\NotBlank(message: 'Provide training address.')]
    #[Assert\Length(max: 180, maxMessage: 'Training address cannot be longer than {{ limit }} characters.')]
    public ?string $streetAddress = '';

    public function isBlank(): bool
    {
        return trim((string) $this->province) === ''
            && trim((string) $this->city) === ''
            && trim((string) $this->streetAddress) === '';
    }

    #[Assert\Callback]
    public function validateCityMatchesProvince(ExecutionContextInterface $context): void
    {
        if ($this->province === null || $this->city === null || $this->province === '' || $this->city === '') {
            return;
        }

        if (str_starts_with($this->city, $this->province . ':')) {
            return;
        }

        $context->buildViolation('Choose a city from the selected province.')
            ->atPath('city')
            ->addViolation();
    }
}
