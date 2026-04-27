<?php

declare(strict_types=1);

namespace App\Form;

use App\Enrollment\CourseEnrollmentInput;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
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
