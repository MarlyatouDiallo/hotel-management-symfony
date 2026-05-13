<?php

namespace App\Controller;

use App\Repository\ChambreRepository;
use App\Repository\ClientRepository;
use App\Repository\ReservationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class DashboardController extends AbstractController
{
    #[Route('/', name: 'app_dashboard')]
    public function index(
        ChambreRepository $chambreRepository,
        ClientRepository $clientRepository,
        ReservationRepository $reservationRepository,
        \App\Repository\FactureRepository $factureRepository
    ): Response {
        if ($this->isGranted('ROLE_CLIENT')) {
            $user = $this->getUser();
            $client = $clientRepository->findOneBy(['email' => $user->getEmail()]);
            
            if (!$client) {
                return $this->render('dashboard/client.html.twig', [
                    'client' => null,
                    'reservations' => [],
                    'factures' => [],
                ]);
            }

            $reservations = $reservationRepository->findBy(['client' => $client], ['id' => 'DESC']);
            $factures = $factureRepository->findBy(['reservation' => $reservations], ['id' => 'DESC']);

            return $this->render('dashboard/client.html.twig', [
                'client' => $client,
                'reservations' => $reservations,
                'factures' => $factures,
            ]);
        }

        $chambres = $chambreRepository->findAll();
        $clients = $clientRepository->findAll();
        $reservations = $reservationRepository->findAll();

        $chambresDispo = count(array_filter($chambres, fn($c) => $c->getStatut() === 'Disponible'));
        $chambresReservees = count(array_filter($chambres, fn($c) => $c->getStatut() === 'Occupée' || $c->getStatut() === 'Réservée'));
        $chambresMaintenance = count(array_filter($chambres, fn($c) => $c->getStatut() === 'Maintenance' || $c->getStatut() === 'Hors service'));
        
        // Réservations du jour
        $aujourdHui = new \DateTime('today');
        $reservationsJour = array_filter($reservations, fn($r) => 
            $r->getDateArrivee()->format('Y-m-d') === $aujourdHui->format('Y-m-d') || 
            $r->getDateDepart()->format('Y-m-d') === $aujourdHui->format('Y-m-d')
        );

        return $this->render('dashboard/index.html.twig', [
            'total_chambres' => count($chambres),
            'chambres_dispo' => $chambresDispo,
            'chambres_reservees' => $chambresReservees,
            'chambres_maintenance' => $chambresMaintenance,
            'total_clients' => count($clients),
            'reservations_jour' => $reservationsJour,
        ]);
    }
}
