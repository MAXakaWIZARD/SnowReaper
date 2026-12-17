<?php

declare(strict_types=1);

namespace App\Command\Save;

class GasStationsRefuelFree extends WriteCommand
{
    protected string $name = 'save:gas-stations-refuel:free';
    protected string $description = 'Enable refueling at gas stations (free)';
    protected string $announcement = 'Enabling free refueling at gas stations';
    
    protected function modifyData(): void
    {
        $this->saveFile->setGasStationFreeRefueling();
    }
}
