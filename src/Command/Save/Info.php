<?php

declare(strict_types=1);

namespace App\Command\Save;

use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class Info extends ManipulationCommand
{
    protected function configure(): void
    {
        parent::configure();
        $this->setDescription('Show save file info');
    }

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        parent::execute($input, $output);

        $this->loadSaveFile($input);
        if (!$this->saveFile) {
            return self::FAILURE;
        }
        
        $this->io->title(sprintf(
            'Save info on slot %d:',
            $this->saveFile->slot,
        ));
        
        $table = $this->table();

        $table->addRow(['Slot', $this->saveFile->slot]);
        $table->addRow(['Dir', $this->getEnvVar('SR_SAVES_DIR')]);
        $table->addRow(['File', $this->saveFile->fileName]);
        
        $this->addSeparator($table);
        
        $table->addRow(['Hard mode', $this->fmtBool($this->saveFile->isHardMode())]);
        $table->addRow(['Difficulty', $this->saveFile->getDifficultyName()]);
        $table->addRow(['Money', number_format(num: $this->saveFile->getMoney(), thousands_separator: ' ')]);
        
        $this->addSeparator($table);
        
        $diffSettings = $this->saveFile->getDifficultySettings();
        $table->addRow(['Deploy price', json_encode($diffSettings->deployPrice)]);
        
        $this->addSeparator($table);
        
        $table->addRow(['Recovery price', json_encode($diffSettings->recoveryPrice)]);
        $table->addRow(['Recovery price factor', $diffSettings->recoveryPriceFactor]);
        $table->addRow(['Region travelling factor', $diffSettings->regionTravellingPriceFactor]);
        $table->addRow(['Teleportation price', $diffSettings->teleportationPrice]);
        
        $this->addSeparator($table);
        
        $table->addRow(['Autoload price', $diffSettings->autoloadPrice]);
        $table->addRow(['Autoload price factor', $diffSettings->loadingPriceFactor]);
        
        $this->addSeparator($table);
        
        $table->addRow(['Tasks payouts factor', $diffSettings->tasksAndContestsPayoutsFactor]);
        $table->addRow(['Truck pricing factor', $diffSettings->truckPricingFactor]);
        $table->addRow(['Truck selling factor', $diffSettings->truckSellingFactor]);
        $table->addRow(['Addons pricing factor', $diffSettings->addonPricingFactor]);
        $table->addRow(['Addons selling factor', $diffSettings->sellMultiplier]);
        $table->addRow(['Trailer selling factor', $diffSettings->trailerSellingFactor]);
        
        $this->addSeparator($table);
        
        $table->addRow(['Garage fuel available', $this->fmtBool($diffSettings->isGarageRefuelAvailable)]);
        $table->addRow(['Fuel price factor', $this->saveFile->getFuelPriceFactorDescription()]);
        
        $this->addSeparator($table);
        
        $table->addRow(['Garage auto repair', $this->fmtBool((bool) $diffSettings->garageRepairePriceFactor)]);
        $table->addRow(['Garage repair price', json_encode($diffSettings->fullRepairPrice)]);
        $table->addRow(['Garage repair price factor', $diffSettings->garageRepairePriceFactor]);
        $table->addRow(['Repair points required factor', $diffSettings->repairPointsRequiredFactor]);
        $table->addRow(['Repair points cost factor', $diffSettings->repairPointsCostFactor]);
        $table->addRow(['Region repair money factor', $diffSettings->regionRepaireMoneyFactor]);
        $table->addRow(['Vehicle damage factor', $diffSettings->vehicleDamageFactor]);
        
        $table->render();
        
        return self::SUCCESS;
    }
}
