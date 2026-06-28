<?php
declare(strict_types=1);

namespace App\Services;

class ShiftCalculationService
{
    public function calculate(string $start, string $end): array
    {
        if ($start === '' || $end === '') {
            return ['total_minutes' => 0, 'extra_minutes' => 0];
        }

        $startMin = $this->timeToMinutes($start);
        $endMin   = $this->timeToMinutes($end);

        if ($startMin === null || $endMin === null) {
            return ['total_minutes' => 0, 'extra_minutes' => 0];
        }

        $diff = $endMin - $startMin;
        if ($diff < 0) $diff += 1440; // midnight crossover

        $extra = $diff > 240 ? $diff - 240 : 0;

        return ['total_minutes' => $diff, 'extra_minutes' => $extra];
    }

    private function timeToMinutes(string $time): ?int
    {
        $parts = explode(':', $time);
        if (count($parts) < 2) return null;
        $h = (int) $parts[0];
        $m = (int) $parts[1];
        return $h * 60 + $m;
    }
}
