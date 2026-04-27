<?php

declare(strict_types=1);

namespace App\Form;

use App\Address\AddressCatalog;
use App\Enrollment\TrainingAddressInput;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class TrainingAddressType extends AbstractType
{
    public function __construct(private readonly AddressCatalog $addresses)
    {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('province', ChoiceType::class, [
                'label' => 'Province',
                'placeholder' => 'Choose province',
                'choices' => $this->addresses->provinceChoices(),
                'attr' => [
                    'data-address-collection-target' => 'province',
                    'data-action' => 'change->address-collection#provinceChanged',
                ],
            ])
            ->add('city', ChoiceType::class, [
                'label' => 'City',
                'placeholder' => 'Choose city',
                'choices' => $this->addresses->cityChoicesByProvince(),
                'choice_attr' => fn (string $choice, string $key, string $value): array => [
                    'data-province' => $this->addresses->provinceForCityValue($value) ?? '',
                ],
                'attr' => [
                    'data-address-collection-target' => 'city',
                ],
            ])
            ->add('streetAddress', TextType::class, [
                'label' => 'Address',
                'attr' => [
                    'placeholder' => 'Street, building, room',
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => TrainingAddressInput::class,
        ]);
    }
}
