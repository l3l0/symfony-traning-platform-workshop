<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Course;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\Autocomplete\Form\AsEntityAutocompleteField;
use Symfony\UX\Autocomplete\Form\BaseEntityAutocompleteType;

#[AsEntityAutocompleteField]
final class CourseAutocompleteField extends AbstractType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'class' => Course::class,
            'choice_label' => 'title',
            'label' => 'Follow-up course',
            'placeholder' => 'Start typing a course title',
            'help' => 'Async search demo powered by Symfony UX Autocomplete.',
            'mapped' => false,
            'required' => false,
            'searchable_fields' => ['title', 'category', 'description'],
            'max_results' => 8,
            'min_characters' => 2,
            'preload' => 'focus',
        ]);
    }

    public function getParent(): string
    {
        return BaseEntityAutocompleteType::class;
    }
}
