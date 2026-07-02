<?php

declare(strict_types=1);

namespace App;

use App\Container\Container;

final class App
{
    private Container $container;

    public function __construct()
    {
        $this->container = new Container();
    }

    public function run()
    {
        $mob = $this->container->event->start();

        if ($mob === null) {
            echo "Вы никого не встретили.\n";
            return;
        }
        echo "Вы встретили {$mob->getName()} | Его здоровье ({$mob->getHealth()})";
    }
}
