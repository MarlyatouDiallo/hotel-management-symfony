<?php

namespace App\Entity;

use App\Repository\FactureRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FactureRepository::class)]
#[ORM\Table(name: 'factures')]
class Facture
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 20, unique: true)]
    private ?string $numero = null;

    #[ORM\ManyToOne(targetEntity: Reservation::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: "CASCADE")]
    private ?Reservation $reservation = null;

    #[ORM\ManyToOne(targetEntity: Client::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: "CASCADE")]
    private ?Client $client = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private ?string $montantTotal = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    private ?string $montantPaye = '0.00';

    #[ORM\Column(length: 50)]
    private ?string $statutPaiement = 'Non payé';

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $modePaiement = 'Espèces';

    #[ORM\Column(type: 'date')]
    private ?\DateTimeInterface $dateEmission = null;

    public function getId(): ?int { return $this->id; }
    public function getNumero(): ?string { return $this->numero; }
    public function setNumero(string $numero): static { $this->numero = $numero; return $this; }
    public function getReservation(): ?Reservation { return $this->reservation; }
    public function setReservation(?Reservation $reservation): static { $this->reservation = $reservation; return $this; }
    public function getClient(): ?Client { return $this->client; }
    public function setClient(?Client $client): static { $this->client = $client; return $this; }
    public function getMontantTotal(): ?string { return $this->montantTotal; }
    public function setMontantTotal(string $montantTotal): static { $this->montantTotal = $montantTotal; return $this; }
    public function getMontantPaye(): ?string { return $this->montantPaye; }
    public function setMontantPaye(?string $montantPaye): static { $this->montantPaye = $montantPaye; return $this; }
    public function getStatutPaiement(): ?string { return $this->statutPaiement; }
    public function setStatutPaiement(string $statutPaiement): static { $this->statutPaiement = $statutPaiement; return $this; }
    public function getModePaiement(): ?string { return $this->modePaiement; }
    public function setModePaiement(?string $modePaiement): static { $this->modePaiement = $modePaiement; return $this; }
    public function getDateEmission(): ?\DateTimeInterface { return $this->dateEmission; }
    public function setDateEmission(\DateTimeInterface $dateEmission): static { $this->dateEmission = $dateEmission; return $this; }
}
