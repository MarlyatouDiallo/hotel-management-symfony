<?php

namespace App\Controller;

use App\Repository\FactureRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/paiement')]
#[IsGranted('ROLE_RECEPTIONISTE')]
class PaiementController extends AbstractController
{
    #[Route('/', name: 'app_paiement_index', methods: ['GET'])]
    public function index(FactureRepository $factureRepository): Response
    {
        // On récupère toutes les factures pour voir les paiements
        return $this->render('paiement/index.html.twig', [
            'factures' => $factureRepository->findAll(),
        ]);
    }
}
