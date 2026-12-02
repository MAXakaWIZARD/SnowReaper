<?php
declare(strict_types = 1);

namespace App\Command;

class SaveGarageAutoRepairOn extends SaveWriteCommand
{
    protected string $description = 'Enable auto repair in garage';
    protected string $announcement = 'Enabling auto garage repair';
    
    protected function modifyData(): void
    {
        $this->saveFile->setGarageAutoRepair(true);
    }
}
