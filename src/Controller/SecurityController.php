<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

use App\Entity\Utilisateur;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class SecurityController extends AbstractController
{
    #[Route(path: '/seed-test-user', name: 'app_seed_user')]
    public function seed(EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher): Response
    {
        $usersData = [
            ['email' => 'admin@hotel.com', 'nom' => 'Admin User', 'roles' => ['ROLE_ADMIN']],
            ['email' => 'recep@hotel.com', 'nom' => 'Réceptionniste', 'roles' => ['ROLE_RECEPTIONISTE']],
            ['email' => 'jean@email.com', 'nom' => 'Jean Dupont', 'roles' => ['ROLE_CLIENT']],
        ];

        $count = 0;
        foreach ($usersData as $data) {
            $user = $entityManager->getRepository(Utilisateur::class)->findOneBy(['email' => $data['email']]);
            if (!$user) {
                $user = new Utilisateur();
                $user->setEmail($data['email']);
                $count++;
            }
            $user->setNom($data['nom']);
            $user->setRoles($data['roles']);
            $user->setPassword($passwordHasher->hashPassword($user, 'password'));
            $entityManager->persist($user);
        }

        $entityManager->flush();

        return new Response(sprintf(
            '<html><head><meta charset="UTF-8"></head><body>
                <div style="font-family: sans-serif; padding: 50px; text-align: center;">
                    <h2 style="color: #1d4ed8;">Initialisation terminée</h2>
                    <p>%d nouveaux utilisateurs ont été créés.</p>
                    <p>Tous les comptes de test ont été réinitialisés avec le mot de passe <strong>password</strong>.</p>
                    <a href="/login" style="display: inline-block; padding: 10px 20px; background: #1d4ed8; color: white; text-decoration: none; border-radius: 5px; margin-top: 20px;">Aller à la page de connexion</a>
                </div>
            </body></html>'
        , $count));
    }

    #[Route(path: '/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        if ($this->getUser()) {
            return $this->redirectToRoute('app_dashboard');
        }

        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }
}
