<?php

namespace App\Controller;

use App\Entity\Pilot;
use App\Entity\Session;
use App\Repository\PilotRepository;
use App\Repository\LaptimeRepository;
use App\Service\F1TimingService;
use App\Repository\SessionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class F1Controller extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function home(SessionRepository $sessionRepo): Response
    {
        $lastSession = $sessionRepo->findOneBy([], ['id' => 'DESC']);

        return $this->render('f1/home.html.twig', [
            'last_session' => $lastSession,
        ]);
    }

    #[Route('/pilot/detail/{id}', name: 'app_pilot_detail', requirements: ['id' => '\d+'])]
    public function pilotDetail(Pilot $pilot): Response
    {
        return $this->render('f1/pilot_detail.html.twig', [
            'pilot' => $pilot,
        ]);
    }

    

#[Route('/results/{id}', name: 'app_results', requirements: ['id' => '\d+'])]
public function results(Session $session, LaptimeRepository $lapRepo, F1TimingService $timingService): Response
{
    
    $allLaps = $lapRepo->findBy(['session' => $session, 'is_valid' => true]);

    $bestLapsByPilot = [];

    foreach ($allLaps as $lap) {
        $pilotId = $lap->getPilot()->getId();
        $currentTime = $lap->getTime(); 

        
        if (!isset($bestLapsByPilot[$pilotId]) || $currentTime < $bestLapsByPilot[$pilotId]->getTime()) {
            
            $bestLapsByPilot[$pilotId] = $lap;
        }
    }

    
    usort($bestLapsByPilot, function ($a, $b) {
        return $a->getTime() <=> $b->getTime();
    });

    
    $ranking = [];
    $leaderTime = null;

    foreach ($bestLapsByPilot as $lap) {
        if ($leaderTime === null) {
            $leaderTime = $lap->getTime();
            $gap = "LEADER";
        } else {
            $gap = $timingService->calculateGap($lap->getTime(), $leaderTime);
        }

        $ranking[] = [
            'lap' => $lap,
            'gap' => $gap
        ];
    }

    return $this->render('f1/results.html.twig', [
        'session' => $session,
        'ranking' => $ranking
    ]);
}
}