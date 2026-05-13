<?php

use App\Entity\Utilisateur;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Doctrine\ORM\EntityManagerInterface;

return function (EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher) {
    $email = 'jean@email.com';
    $existing = $entityManager->getRepository(Utilisateur::class)->findOneBy(['email' => $email]);
    
    if (!$existing) {
        $user = new Utilisateur();
        $user->setEmail($email);
        $user->setNom('Jean Dupont');
        $user->setRoles(['ROLE_CLIENT']);
        $user->setPassword($passwordHasher->hashPassword($user, 'password'));
        
        $entityManager->persist($user);
        $entityManager->flush();
        echo "Utilisateur client créé avec succès : $email / password\n";
    } else {
        echo "L'utilisateur $email existe déjà.\n";
    }
};
