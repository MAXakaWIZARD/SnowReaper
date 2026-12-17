<?php

declare(strict_types=1);

namespace App\Command\Save;

class GarageAutoRepairOn extends WriteCommand
{
    protected string $name = 'save:garage-auto-repair:on';
    protected string $description = 'Enable auto repair in garage';
    protected string $announcement = 'Enabling auto garage repair';
    
    protected function modifyData(): void
    {
        $this->saveFile->setGarageAutoRepair(true);
    }
}
