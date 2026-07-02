<?php

declare(strict_types=1);

namespace App\Event;

final class Event
{
    public function __construct(
        private array $mobs
    ) {}
    public function start()
    {
        if (mt_rand(1, 2) === 1) {
            return $this->encount();
        }
        return null;
    }
    private function encount()
    {
        $total = array_sum(array_map(fn($mob) => $mob->getChance(), $this->mobs));

        $rand = mt_rand(1, $total);

        foreach ($this->mobs as $mob) {
            $rand -= $mob->getChance();
            if ($rand <= 0) {
                return $mob;
            }
        }
    }
}
