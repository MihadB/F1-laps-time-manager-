<?php

namespace App\Controller;

use App\Entity\Session;
use App\Form\SessionType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')] 
class AdminController extends AbstractController
{
    #[Route('/admin/session/new', name: 'app_session_new')]
    public function newSession(Request $request, EntityManagerInterface $em): Response
    {
        
        $session = new Session();
        
        
    
        $session->setSessionDate(new \DateTime());
        $session->setIsActive(true);

        
        $form = $this->createForm(SessionType::class, $session);
        
        
        $form->handleRequest($request);

        
        if ($form->isSubmitted() && $form->isValid()) {
            
            
            $em->persist($session);
            $em->flush();

            
            $this->addFlash('success', 'Le Grand Prix a été configuré avec succès dans le Paddock !');

          
            return $this->redirectToRoute('app_home');
        }

        return $this->render('admin/new_session.html.twig', [
            'sessionForm' => $form->createView(),
        ]);
    }

    #[Route('/admin/dashboard', name: 'app_admin_dashboard')]
    public function dashboard(): Response
    {
        return $this->render('admin/dashboard.html.twig');
    }
}