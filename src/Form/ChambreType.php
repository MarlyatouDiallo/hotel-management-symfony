<?php

namespace App\Form;

use App\Entity\Chambre;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ChambreType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('numero', TextType::class, ['label' => 'Numéro de chambre'])
            ->add('type', ChoiceType::class, [
                'choices' => [
                    'Simple' => 'Simple',
                    'Double' => 'Double',
                    'Triple' => 'Triple',
                    'Suite' => 'Suite',
                ],
            ])
            ->add('prix', MoneyType::class, ['currency' => 'EUR', 'label' => 'Prix par nuit'])
            ->add('capacite', NumberType::class, ['label' => 'Capacité (personnes)'])
            ->add('etage', NumberType::class, ['label' => 'Étage', 'required' => false])
            ->add('statut', ChoiceType::class, [
                'choices' => [
                    'Disponible' => 'Disponible',
                    'Occupée' => 'Occupée',
                    'Réservée' => 'Réservée',
                    'Maintenance' => 'Maintenance',
                ],
            ])
            ->add('description', TextareaType::class, ['required' => false])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Chambre::class,
        ]);
    }
}
