<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use App\Form\ProfileType;
use App\Repository\UserRepository;

#[Route('/profile')]
final class ProfileController extends AbstractController
{
    #[Route('/', name: 'app_profile')]
    public function index(): Response
    {
        /**@var user $user */
        $user = $this->getUser();
        
        return $this->render('profile/index.html.twig', [
            'user'=>$user,
        ]);
    }

    #[Route('/edit', name:'app_profile_edit', methods:['GET', 'POST'])]
    public function editProfile(
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $hasher
    ):Response
    {
        /**@var user $user */
        $user = $this->getUser();

        $form = $this->createForm(ProfileType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()){
            $plainPassword = $form->get('plainPassword')->getData();

            if($plainPassword){
                $user->setPassword(
                    $hasher->hashPassword($user, $plainPassword)
                );
            }

            $entityManager->flush();

            $this->addFlash('success','Profil mis à jour');
            return $this->redirectToRoute('app_main');
        }

        return $this->render('profile/edit.html.twig',[
            'form' => $form->createView(),
            ]);
    }
}
