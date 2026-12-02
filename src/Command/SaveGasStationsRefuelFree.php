<?php
declare(strict_types = 1);

namespace App\Command;

class SaveGasStationsRefuelFree extends SaveWriteCommand
{
    protected string $description = 'Enable refueling at gas stations (free)';
    protected string $announcement = 'Enabling free refueling at gas stations';
    
    protected function modifyData(): void
    {
        $this->saveFile->setGasStationFreeRefueling();
    }
}
