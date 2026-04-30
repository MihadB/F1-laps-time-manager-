<?php

namespace App\Service;

class F1TimingService
{
    /**
     * Convertit une chaîne "1:14.500" en float 74.500 pour les calculs
     */
    public function timeToSeconds(string $time): float
    {
        if (!str_contains($time, ':')) {
            return (float) $time;
        }

        // On sépare les minutes du reste (secondes.millisecondes)
        list($minutes, $seconds) = explode(':', $time);
        
        return ($minutes * 60) + (float)$seconds;
    }

    /**
     * Calcule l'écart entre deux temps en secondes
     */
    public function calculateGap(string $targetTime, string $leaderTime): string
    {
        $target = $this->timeToSeconds($targetTime);
        $leader = $this->timeToSeconds($leaderTime);
        
        $gap = $target - $leader;

        return $gap > 0 ? '+' . number_format($gap, 3) : '-';
    }
}