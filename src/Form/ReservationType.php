<?php

namespace App\Form;

use App\Entity\Chambre;
use App\Entity\Client;
use App\Entity\Reservation;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ReservationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('numero', TextType::class, [
                'label' => 'Numéro de réservation',
                'data' => 'RES-' . date('Y-') . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT)
            ])
            ->add('client', EntityType::class, [
                'class' => Client::class,
                'choice_label' => fn(Client $client) => $client->getNom() . ' ' . $client->getPrenom(),
                'label' => 'Client *',
                'placeholder' => 'Sélectionner un client'
            ])
            ->add('chambre', EntityType::class, [
                'class' => Chambre::class,
                'choice_label' => fn(Chambre $chambre) => 'Chambre ' . $chambre->getNumero() . ' (' . $chambre->getPrix() . '€)',
                'label' => 'Chambre *',
                'placeholder' => 'Sélectionner une chambre'
            ])
            ->add('dateArrivee', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Date d\'arrivée *'
            ])
            ->add('dateDepart', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Date de départ *'
            ])
            ->add('nombreJours', NumberType::class, [
                'label' => 'Nombre de jours'
            ])
            ->add('montantTotal', NumberType::class, [
                'label' => 'Montant total (€)'
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Reservation::class,
        ]);
    }
}
