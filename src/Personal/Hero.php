<?php

declare(strict_types=1);

namespace App\Personal;

final class Hero
{
    private string $name;

    public function setName(): void
    {
        $this->name = readline("Назовите ваше имя: ");
    }
    public function getName(): string
    {
        return $this->name;
    }
}
