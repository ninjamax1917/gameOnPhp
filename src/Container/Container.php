<?php

declare(strict_types=1);

namespace App\Container;

use App\Event\Event;
use App\Personal\Hero;

final class Container
{
    public array $mobs;
    public Event $event;
    public Hero $hero;

    public function __construct()
    {
        $this->registerServices();
    }
    private function registerServices(): void {

        $this->mobs = require dirname(__DIR__) . '/Repository/Creeps.php';

        $this->event = new Event($this->mobs);

        $this->hero = new Hero();
    }
}
