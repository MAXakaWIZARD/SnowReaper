<?php

declare(strict_types=1);

namespace App;

use Exception;
use InvalidArgumentException;
use RuntimeException;

class SaveFile
{
    protected const DIFFICULTY_NORMAL = 0;
    protected const DIFFICULTY_HARD = 1;
    protected const DIFFICULTY_PLUS = 2;
    
    protected const FUEL_PRICE_FACTOR_FREE = 0;
    protected const FUEL_PRICE_FACTOR_1 = 1;
    protected const FUEL_PRICE_FACTOR_UNAVAILABLE = -1;
    
    protected const DIFFICULTY_MAP = [
        self::DIFFICULTY_NORMAL => 'Normal',
        self::DIFFICULTY_HARD => 'Hard',
        self::DIFFICULTY_PLUS => 'Plus',
    ];
    
    private(set) int $slot {
        get {
            return $this->slot;
        }
    }
    
    private(set) string $dir {
        get {
            return $this->dir;
        }
    }
    
    public string $fileName {
        get {
            return sprintf(
                'completesave%s.cfg',
                $this->slot === 1 ? '' : $this->slot - 1,
            );
        }
    }
    
    public string $filePath {
        get {
            return $this->dir . DIRECTORY_SEPARATOR . $this->fileName;
        }
    }
    
    public string $rootNodeName {
        get {
            return sprintf(
                'CompleteSave%s',
                $this->slot === 1 ? '' : $this->slot - 1,
            );
        }
    }
    
    protected object $rawData;

    public function __construct(string $dir, int $slot = 1)
    {
        $this->dir = $dir;
        $this->slot = $slot;
        
        if (!file_exists($this->filePath)) {
            throw new InvalidArgumentException('File not found: ' . $this->filePath);
        }
        
        try {
            $content = @file_get_contents($this->filePath);
            if ($content === false) {
                throw new RuntimeException('Failed to read save file: ' . $this->filePath);
            }

            $this->rawData = json_decode(
                json: trim($content),
                flags: JSON_THROW_ON_ERROR,
            );
        } catch (Exception $e) {
            throw new RuntimeException("Failed to parse save file: {$e->getMessage()}");
        }
    }
    
    public function getData(): object
    {
        return $this->rawData->{$this->rootNodeName}->SslValue;
    }
    
    protected function setData(object $data): void
    {
        $this->rawData->{$this->rootNodeName}->SslValue = $data;
    }
    
    protected function setProfileData(object $profileData): void
    {
        $data = $this->getData();
        $data->persistentProfileData = $profileData;
        
        $this->setData($data);
    }
    
    public function getProfileData(): object
    {
        return $this->getData()->persistentProfileData;
    }
    
    public function getMoney(): int
    {
        return $this->getProfileData()->money ?? 0;
    }
    
    public function isHardMode(): bool
    {
        return (bool) $this->getData()->isHardMode;
    }
    
    public function getDifficulty(): int
    {
        return (int) $this->getData()->gameDifficultyMode;
    }
    
    public function getDifficultyName(): string
    {
        return self::DIFFICULTY_MAP[$this->getDifficulty()] ?? '';
    }
    
    public function getDifficultySettings(): object
    {
        return $this->getData()->gameDifficultySettings;
    }
    
    protected function setDifficultySettings(object $settings): void
    {
        $data = $this->getData();
        $data->gameDifficultySettings = $settings;
        
        $this->setData($data);
    }
    
    public function addMoney(int $amount): void
    {
        $profileData = $this->getProfileData();
        $profileData->money += $amount;
        
        $this->setProfileData($profileData);
    }
    
    public function setHardMode(bool $enabled): void
    {
        $data = $this->getData();
        $data->isHardMode = $enabled;
        
        if ($enabled) {
            $data->gameDifficultyMode = self::DIFFICULTY_HARD;
        } else {
            $data->gameDifficultyMode = self::DIFFICULTY_PLUS;
        }
        
        $this->setData($data);
    }
    
    public function setGarageAutoRefueling(bool $enabled): void
    {
        $settings = $this->getDifficultySettings();
        $settings->isGarageRefuelAvailable = $enabled;
        
        $this->setDifficultySettings($settings);
    }
    
    public function setGarageAutoRepair(bool $enabled): void
    {
        $settings = $this->getDifficultySettings();
        $settings->garageRepairePriceFactor = $enabled ? 0 : 1;
        $settings->repairPointsCostFactor = $enabled ? 0 : 1;
        
        $this->setDifficultySettings($settings);
    }
    
    public function setGasStationRefueling(bool $enabled): void
    {
        $this->setFuelPriceFactor($enabled ? self::FUEL_PRICE_FACTOR_1 : self::FUEL_PRICE_FACTOR_UNAVAILABLE);
    }
    
    public function setGasStationFreeRefueling(): void
    {
        $this->setFuelPriceFactor(self::FUEL_PRICE_FACTOR_FREE);
    }
    
    public function setFuelPriceFactor(int $value): void
    {
        $settings = $this->getDifficultySettings();
        $settings->fuelPriceFactor = $value;
        
        $this->setDifficultySettings($settings);
    }
    
    public function getFuelPriceFactorDescription(): string
    {
        $diffSettings = $this->getDifficultySettings();
        
        $description = (string) $diffSettings->fuelPriceFactor;
        
        switch ($diffSettings->fuelPriceFactor) {
            case self::FUEL_PRICE_FACTOR_FREE:
                $description .= ' (free)';
                break;
            case self::FUEL_PRICE_FACTOR_UNAVAILABLE:
                $description .= ' (unavailable)';
                break;
        }
        
        return $description;
    }
    
    public function write(): void
    {
        // SnowRunner serializes 32-bit floats as 17-digit IEEE 754 doubles (e.g. 0.53000003099441528).
        // This exceeds PHP's default serialize_precision limit
        // Which results in rounding like "wheelsScale": 0.53000003099441528 => "wheelsScale": 0.5300000309944153
        // Setting serialize_precision to 17 prevents PHP from rounding them to 16 digits
        // Set it to 17 AND save the old value (e.g., "-1") into $prevPrecision
        $prevPrecision = ini_set('serialize_precision', 17);

        $encodedData = json_encode(
            value: $this->rawData,
            flags: JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_PRESERVE_ZERO_FRACTION,
        );
        
        // Restore the old value (check !== false just in case ini_set was disabled)
        if ($prevPrecision !== false) {
            ini_set('serialize_precision', $prevPrecision);
        }
        
        file_put_contents($this->filePath, $encodedData . chr(0x00) . chr(0x0a));
    }
}
