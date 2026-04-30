<?php

namespace App\Controller;

use App\Entity\Laptime;
use App\Entity\Trackrecord;
use App\Form\LaptimeType;
use App\Repository\SessionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class LaptimeController extends AbstractController
{
    #[Route('/laptime/new/{session_id}', name: 'app_laptime_new', methods: ['GET', 'POST'])]
    public function new(int $session_id, SessionRepository $sessionRepo, Request $request, EntityManagerInterface $entityManager): Response {
        $session = $sessionRepo->find($session_id);
        if (!$session) throw $this->createNotFoundException('Session introuvable');

        $laptime = new Laptime();
        $laptime->setSession($session);
        $laptime->setCreatedAt(new \DateTimeImmutable());

        $form = $this->createForm(LaptimeType::class, $laptime);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($laptime);
            $entityManager->flush();

            $this->addFlash('success', 'Chrono validé !');
            return $this->redirectToRoute('app_laptime_new', ['session_id' => $session_id]);
        }

        
        return $this->render('laptime/new.html.twig', [
            'form' => $form->createView(),
            'session' => $session,
            'laptimes' => $session->getLaptimes(),
        ]);
    }

    #[Route('/laptime/{id}/edit', name: 'app_laptime_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Laptime $laptime, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(LaptimeType::class, $laptime);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Chrono modifié avec succès !');

            return $this->redirectToRoute('app_laptime_new', [
                'session_id' => $laptime->getSession()->getId()
            ]);
        }

        return $this->render('laptime/edit.html.twig', [
            'laptime' => $laptime,
            'form' => $form->createView(),
            'session' => $laptime->getSession()
        ]);
    }
}