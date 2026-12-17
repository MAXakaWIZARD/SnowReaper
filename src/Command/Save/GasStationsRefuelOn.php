<?php

declare(strict_types=1);

namespace App\Command\Save;

class GasStationsRefuelOn extends WriteCommand
{
    protected string $name = 'save:gas-stations-refuel:on';
    protected string $description = 'Enable refueling at gas stations (1x factor)';
    protected string $announcement = 'Enabling refueling at gas stations';
    
    protected function modifyData(): void
    {
        $this->saveFile->setGasStationRefueling(true);
    }
}
