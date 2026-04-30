<?php

namespace App\Controller;

use App\Entity\Session;
use App\Repository\SessionRepository;
use App\Repository\LaptimeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ResultsController extends AbstractController
{
    #[Route('/results/{id?}', name: 'app_results')]
    public function index(?Session $session, LaptimeRepository $laptimeRepo, SessionRepository $sessionRepo): Response
    {
        
        if (!$session) {
            $session = $sessionRepo->findOneBy([], ['id' => 'DESC']);
        }

        $classification = [];

        if ($session) {
            
            $allLaps = $laptimeRepo->findBy(['session' => $session]);

            
            usort($allLaps, function ($a, $b) {
                return str_replace(':', '', $a->getTime()) <=> str_replace(':', '', $b->getTime());
            });

            
            $uniquePilots = [];
            foreach ($allLaps as $lap) {
                $pilot = $lap->getPilot();
                if ($pilot) {
                    $pilotId = $pilot->getId();
                    
                    
                    if (!in_array($pilotId, $uniquePilots)) {
                        $classification[] = $lap;
                        $uniquePilots[] = $pilotId;
                    }
                }
            }
        }

        return $this->render('results/index.html.twig', [
            'session' => $session,
            'classification' => $classification,
        ]);
    }
}