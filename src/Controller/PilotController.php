<?php

namespace App\Controller;

use App\Entity\Pilot;
use App\Entity\User;
use App\Form\PilotType;
use App\Repository\PilotRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\File\UploadedFile;

#[Route('/pilot')]
class PilotController extends AbstractController
{
    #[Route('/my-team', name: 'app_team_pilots', methods: ['GET'])]
    public function index(PilotRepository $pilotRepository): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        if (!$user) return $this->redirectToRoute('app_login');

        
        $userTeam = $user->getTeam(); 

        return $this->render('f1/team_pilots.html.twig', [
            'pilots' => $pilotRepository->findBy(['team' => $userTeam]),
            'teamName' => $userTeam
        ]);
    }

    #[Route('/new', name: 'app_pilot_new', methods: ['GET', 'POST'], priority: 10)]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $pilot = new Pilot();
        /** @var User $user */
        $user = $this->getUser();

        if ($user) {
            $pilot->setTeam($user->getTeam());
        }

        $form = $this->createForm(PilotType::class, $pilot);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            /** @var UploadedFile $photoFile */
            $photoFile = $form->get('photo')->getData();

            
            if ($photoFile) {
                $pilot->setPhoto('temp_name'); 
            }

            if ($form->isValid()) {
                if ($photoFile) {
                    $newFilename = uniqid().'.'.$photoFile->guessExtension();
                    $photoFile->move($this->getParameter('pilots_directory'), $newFilename);
                    $pilot->setPhoto($newFilename);
                }

                
                $pilot->setTeam($user->getTeam());

                $entityManager->persist($pilot);
                $entityManager->flush();

                return $this->redirectToRoute('app_team_pilots');
            }
        }

        return $this->render('pilot/new.html.twig', [
            'form' => $form->createView()
        ]);
    }

    
    #[Route('/{id}/edit', name: 'app_pilot_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Pilot $pilot, EntityManagerInterface $entityManager): Response
    {
        $existingPhoto = $pilot->getPhoto();
        $form = $this->createForm(PilotType::class, $pilot);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            /** @var UploadedFile $photoFile */
            $photoFile = $form->get('photo')->getData();

            if (!$photoFile && $existingPhoto) {
                $pilot->setPhoto($existingPhoto);
            } elseif ($photoFile) {
                $pilot->setPhoto('temp_name');
            }

            if ($form->isValid()) {
                if ($photoFile) {
                    $newFilename = uniqid().'.'.$photoFile->guessExtension();
                    $photoFile->move($this->getParameter('pilots_directory'), $newFilename);
                    $pilot->setPhoto($newFilename);
                }
                
                $entityManager->flush();
                return $this->redirectToRoute('app_team_pilots');
            }
        }

        return $this->render('pilot/edit.html.twig', [
            'form' => $form->createView(), 
            'pilot' => $pilot
        ]);
    }

    #[Route('/{id}/delete', name: 'app_pilot_delete', methods: ['POST'])]
    public function delete(Request $request, Pilot $pilot, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$pilot->getId(), $request->request->get('_token'))) {
            $entityManager->remove($pilot);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_team_pilots');
    }
}