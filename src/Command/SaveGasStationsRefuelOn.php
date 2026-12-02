<?php
declare(strict_types = 1);

namespace App\Command;

class SaveGasStationsRefuelOn extends SaveWriteCommand
{
    protected string $description = 'Enable refueling at gas stations (1x factor)';
    protected string $announcement = 'Enabling refueling at gas stations';
    
    protected function modifyData(): void
    {
        $this->saveFile->setGasStationRefueling(true);
    }
}
