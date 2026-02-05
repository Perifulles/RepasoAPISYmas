<?php

namespace App\Form;

use App\Entity\Customer;
use App\Entity\Dish;
use App\Entity\Order;
use App\Entity\Waiter;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class OrderType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('order_date')
            ->add('delivery_date')
            ->add('quantity')
            ->add('status')
            ->add('observations')
            ->add('Waiter', EntityType::class, [
                'class' => Waiter::class,
                'choice_label' => 'id',
            ])
            ->add('Customer', EntityType::class, [
                'class' => Customer::class,
                'choice_label' => 'id',
            ])
            ->add('Dish', EntityType::class, [
                'class' => Dish::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Order::class,
        ]);
    }
}
