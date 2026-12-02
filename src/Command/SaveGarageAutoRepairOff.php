<?php
declare(strict_types = 1);

namespace App\Command;

class SaveGarageAutoRepairOff extends SaveWriteCommand
{
    protected string $description = 'Disable auto repair in garage';
    protected string $announcement = 'Disabling auto garage repair';
    
    protected function modifyData(): void
    {
        $this->saveFile->setGarageAutoRepair(false);
    }
}
