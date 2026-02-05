<?php

namespace App\Form;

use App\Entity\Waiter;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class WaiterType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nombre',
            ])
            ->add('surname', TextType::class, [
                'label' => 'Apellido',
            ])
            ->add('dni', TextType::class, [
                'label' => 'DNI',
            ])
            ->add('phone', NumberType::class, [
                'label' => 'Telefono',
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email',
            ])
            ->add('contract_date', DateType::class, [
                'label' => 'Fecha de contrato',
            ])
            ->add('turn', ChoiceType::class, [
                'label' => 'Turno',
                'choices' => [
                    'mañana' => 'mañana',
                    'tarde' => 'tarde',
                    'noche' => 'noche',
                ]
            ])
            ->add('active', CheckboxType::class, [
                'label' => 'Activo',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Waiter::class,
        ]);
    }
}
