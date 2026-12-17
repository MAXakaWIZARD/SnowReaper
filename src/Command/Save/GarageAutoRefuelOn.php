<?php

declare(strict_types=1);

namespace App\Command\Save;

class GarageAutoRefuelOn extends WriteCommand
{
    protected string $name = 'save:garage-auto-refuel:on';
    protected string $description = 'Enable auto refuel in garage';
    protected string $announcement = 'Enabling auto garage refueling';
    
    protected function modifyData(): void
    {
        $this->saveFile->setGarageAutoRefueling(true);
    }
}
