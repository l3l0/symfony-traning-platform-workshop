<?php

declare(strict_types=1);

namespace App\Form;

use App\Enrollment\CourseEnrollmentInput;
use App\Enrollment\TrainingAddressInput;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class CourseEnrollmentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('participantName', TextType::class, [
                'label' => 'Participant name',
            ])
            ->add('participantEmail', EmailType::class, [
                'label' => 'Participant email',
            ])
            ->add('companyName', TextType::class, [
                'label' => 'Company name',
                'required' => false,
            ])
            ->add('followUpCourse', CourseAutocompleteField::class)
            ->add('trainingAddresses', CollectionType::class, [
                'label' => 'Training addresses',
                'entry_type' => TrainingAddressType::class,
                'entry_options' => [
                    'label' => false,
                    'required' => false,
                ],
                'allow_add' => true,
                'allow_delete' => true,
                'by_reference' => false,
                'delete_empty' => static fn (?TrainingAddressInput $address = null): bool => $address === null || $address->isBlank(),
            ])
            ->add('notes', TextareaType::class, [
                'label' => 'Learning goal',
                'required' => false,
                'attr' => [
                    'rows' => 5,
                ],
            ])
            ->add('acceptedTerms', CheckboxType::class, [
                'label' => 'I confirm the enrollment rules and consent to process this registration.',
                'required' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => CourseEnrollmentInput::class,
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'course_enrollment';
    }
}
