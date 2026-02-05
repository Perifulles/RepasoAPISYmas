<?php

namespace App\Form;

use App\Entity\Dish;
use App\Entity\Waiter;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\GreaterThan;
use Symfony\Component\Validator\Constraints\GreaterThanOrEqual;
use Symfony\Component\Validator\Constraints\NotBlank;

class DishType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        if($options['editando']){
            $builder
                ->add('available_stock', NumberType::class, [
                    'constraints' => [
                        new NotBlank(),
                        new GreaterThan(0)
                    ],
                    'label' => 'Stock',
                ]);

        }else{
            $builder
                ->add('name', TextType::class, [
                    'label' => 'Name',
                ])
                ->add('description')
                ->add('price')
                ->add('category', ChoiceType::class, [
                    'label' => 'Category',
                    'choices' => [
                        'Entrantes' => 'Entrantes',
                        'Principales' => 'Principales',
                        'Postres' => 'Postres',
                        'Bebidas' => 'Bebidas',
                    ]
                ])
                ->add('allergens')
                ->add('prep_time')
                ->add('available_stock', NumberType::class, [
                    'constraints' => [
                        new NotBlank(),
                        new GreaterThan(0)
                    ]
                ])
                ->add('Waiter', EntityType::class, [
                    'class' => Waiter::class,
                    'choice_label' => 'id',
                ])

            ;
        }

    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Dish::class,
            'editando' => false,
        ]);
    }
}
