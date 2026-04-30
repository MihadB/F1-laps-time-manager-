<?php

namespace App\Controller;

use App\Entity\Session;
use App\Form\SessionType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\LaptimeRepository;
use App\Entity\Trackrecord;
use App\Repository\PilotRepository;
use App\Entity\Pilot;

class SessionController extends AbstractController
{
    #[Route('/new', name: 'app_session_new', methods: ['GET', 'POST'])]
public function new(Request $request, EntityManagerInterface $entityManager): Response
{
    $session = new Session();
    $form = $this->createForm(SessionType::class, $session);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        
        $session->setIsActive(true); 
        
        $entityManager->persist($session);
        $entityManager->flush();

       
        return $this->redirectToRoute('app_session_show', ['id' => $session->getId()]);
    }

    return $this->render('session/new.html.twig', [
        'session' => $session,
        'form' => $form,
    ]);
}


    #[Route('/session/{id}', name: 'app_session_show', methods: ['GET'])]
public function show(Session $session, PilotRepository $pilotRepo): Response
{
    $user = $this->getUser();
    $pilots = [];

    
    if ($user instanceof \App\Entity\User) {
        $pilots = $pilotRepo->findBy(['team' => $user->getTeam()]);
    }

    return $this->render('session/show.html.twig', [
        'session' => $session,
        'pilots' => $pilots
    ]);
}

    #[Route('/session/{id}/finish', name: 'app_session_finish', methods: ['POST'])]
    public function finish(Session $session, EntityManagerInterface $entityManager): Response
    {
    
        $session->setIsActive(false);
        $entityManager->flush();

    
        $this->addFlash('success', 'Session finished! Final classification is now official.');

    
        return $this->redirectToRoute('app_results', ['id' => $session->getId()]);
    }

   
#[Route('/session/{id}/finalize', name: 'app_session_finalize', methods: ['POST'])]
public function finalize(Session $session, EntityManagerInterface $entityManager, LaptimeRepository $laptimeRepo): Response {
    
    $session->setIsActive(false);

    
    
    $bestLap = $laptimeRepo->findOneBy(
        ['session' => $session, 'is_valid' => true],
        ['time' => 'ASC']
    );

    if ($bestLap) {
        
        $trackrecord = $session->getTrackrecord() ?? new Trackrecord();
        $trackrecord->setSession($session);
        $trackrecord->setRecordHolder($bestLap->getPilot());
        $trackrecord->setFastestLap($bestLap->getTime());
        $trackrecord->setRecordDate(new \DateTime());

        $entityManager->persist($trackrecord);
    }

    $entityManager->flush();

    $this->addFlash('success', 'Session finalized. Record updated!');

    return $this->redirectToRoute('app_results', ['id' => $session->getId()]);
}

}