<?php

declare(strict_types=1);

namespace App\Command\Save;

class GarageAutoRefuelOff extends WriteCommand
{
    protected string $name = 'save:garage-auto-refuel:off';
    protected string $description = 'Disable auto refuel in garage';
    protected string $announcement = 'Disabling auto garage refueling';
    
    protected function modifyData(): void
    {
        $this->saveFile->setGarageAutoRefueling(false);
    }
}
