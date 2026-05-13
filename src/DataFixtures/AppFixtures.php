<?php

namespace App\DataFixtures;

use App\Entity\Utilisateur;
use App\Entity\Chambre;
use App\Entity\Client;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $hasher;

    public function __construct(UserPasswordHasherInterface $hasher)
    {
        $this->hasher = $hasher;
    }

    public function load(ObjectManager $manager): void
    {
        // Administrateur
        $admin = new Utilisateur();
        $admin->setEmail('admin@hotel.com');
        $admin->setNom('Admin');
        $admin->setTelephone('01 23 45 67 89');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->hasher->hashPassword($admin, 'password'));
        $manager->persist($admin);

        // Réceptionniste
        $recep = new Utilisateur();
        $recep->setEmail('recep@hotel.com');
        $recep->setNom('Marie Martin');
        $recep->setTelephone('01 23 45 67 90');
        $recep->setRoles(['ROLE_RECEPTIONNISTE']);
        $recep->setPassword($this->hasher->hashPassword($recep, 'password'));
        $manager->persist($recep);

        // Chambres
        $chambresData = [
            ['101', 'Simple', '50.00', 1, 'Disponible', 1],
            ['102', 'Double', '80.00', 2, 'Disponible', 1],
            ['103', 'Double', '80.00', 2, 'Occupée', 1],
            ['104', 'Triple', '110.00', 3, 'Disponible', 1],
            ['201', 'Suite', '150.00', 2, 'Disponible', 2],
            ['202', 'Simple', '50.00', 1, 'Maintenance', 2],
        ];

        foreach ($chambresData as $data) {
            $chambre = new Chambre();
            $chambre->setNumero($data[0])
                    ->setType($data[1])
                    ->setPrix($data[2])
                    ->setCapacite($data[3])
                    ->setStatut($data[4])
                    ->setEtage($data[5]);
            $manager->persist($chambre);
        }

        // Clients
        $clientsData = [
            ['Dupont', 'Jean', 'jean@email.com'],
            ['Martin', 'Sophie', 'sophie@email.com']
        ];

        foreach ($clientsData as $data) {
            $client = new Client();
            $client->setNom($data[0])
                   ->setPrenom($data[1])
                   ->setEmail($data[2]);
            $manager->persist($client);
        }

        $manager->flush();
    }
}
