<?php

declare(strict_types=1);

namespace App\Mob;

class Mob
{
    public function __construct(
        private string $name,
        private int $health,
        private int $damage,
        private int $chance
    ) {}

    public static function skeleton(): self
    {
        return new self(
            'Скелетон',
            100,
            mt_rand(1, 2),
            10
        );
    }
    public static function ogre(): self
    {
        return new self(
            'Огр',
            500,
            mt_rand(5, 7),
            3
        );
    }
    public static function lich(): self
    {
        return new self(
            'Лич',
            700,
            mt_rand(9, 11),
            1
        );
    }
    public function getChance(): int
    {
        return $this->chance;
    }
    public function getHealth(): int
    {
        return $this->health;
    }
    public function getName(): string
    {
        return $this->name;
    }
    public function isAlive(): bool
    {
        return $this->health > 0;
    }
}
