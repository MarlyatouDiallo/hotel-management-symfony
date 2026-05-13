<?php

namespace App\Controller;

use App\Repository\ReservationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/reservation')]
class ReservationController extends AbstractController
{
    #[Route('/', name: 'app_reservation_index', methods: ['GET'])]
    #[IsGranted('ROLE_RECEPTIONISTE')]
    public function index(ReservationRepository $reservationRepository): Response
    {
        return $this->render('reservation/index.html.twig', [
            'reservations' => $reservationRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_reservation_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_RECEPTIONISTE')]
    public function new(\Symfony\Component\HttpFoundation\Request $request, \Doctrine\ORM\EntityManagerInterface $entityManager): Response
    {
        $reservation = new \App\Entity\Reservation();
        $form = $this->createForm(\App\Form\ReservationType::class, $reservation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Calcul automatique (simplifié) si Javascript est contourné
            if (!$reservation->getNombreJours()) {
                $jours = $reservation->getDateDepart()->diff($reservation->getDateArrivee())->days;
                $reservation->setNombreJours(max(1, $jours));
            }
            if (!$reservation->getMontantTotal()) {
                $reservation->setMontantTotal($reservation->getNombreJours() * $reservation->getChambre()->getPrix());
            }

            $entityManager->persist($reservation);
            $entityManager->flush();

            return $this->redirectToRoute('app_reservation_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('reservation/new.html.twig', [
            'reservation' => $reservation,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_reservation_show', methods: ['GET'])]
    public function show(\App\Entity\Reservation $reservation): Response
    {
        // Si c'est un client, il ne peut voir que sa propre réservation
        if ($this->isGranted('ROLE_CLIENT')) {
            if ($reservation->getClient()->getEmail() !== $this->getUser()->getEmail()) {
                throw $this->createAccessDeniedException('Vous n\'avez pas accès à cette réservation.');
            }
        } else if (!$this->isGranted('ROLE_RECEPTIONISTE')) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('reservation/show.html.twig', [
            'reservation' => $reservation,
        ]);
    }
}
