<?php

declare(strict_types=1);

namespace App\Command\Save;

class GasStationsRefuelOff extends WriteCommand
{
    protected string $name = 'save:gas-stations-refuel:off';
    protected string $description = 'Disable refueling at gas stations';
    protected string $announcement = 'Disabling refueling at gas stations';
    
    protected function modifyData(): void
    {
        $this->saveFile->setGasStationRefueling(false);
    }
}
