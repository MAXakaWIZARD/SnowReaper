<?php
declare(strict_types = 1);

namespace App\Command;

class SaveGarageAutoRefuelOn extends SaveWriteCommand
{
    protected string $description = 'Enable auto refuel in garage';
    protected string $announcement = 'Enabling auto garage refueling';
    
    protected function modifyData(): void
    {
        $this->saveFile->setGarageAutoRefueling(true);
    }
}
