<?php
declare(strict_types = 1);

namespace App\Command;

class SaveGasStationsRefuelOff extends SaveWriteCommand
{
    protected string $description = 'Disable refueling at gas stations';
    protected string $announcement = 'Disabling refueling at gas stations';
    
    protected function modifyData(): void
    {
        $this->saveFile->setGasStationRefueling(false);
    }
}
