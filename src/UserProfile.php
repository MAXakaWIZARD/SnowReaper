<?php

declare(strict_types=1);

namespace App;

use Exception;
use InvalidArgumentException;
use ReflectionObject;
use RuntimeException;

class UserProfile
{
    private(set) string $dir {
        get {
            return $this->dir;
        }
    }
    
    private string $filePath {
        get {
            return $this->dir . DIRECTORY_SEPARATOR . 'user_profile.cfg';
        }
    }
    
    private(set) bool $hasPendingChanges = false {
        get {
            return $this->hasPendingChanges;
        }
    }
    
    protected object $rawData;

    public function __construct(string $dir)
    {
        $this->dir = $dir;
        
        if (!file_exists($this->filePath)) {
            throw new InvalidArgumentException('File not found: ' . $this->filePath);
        }

        $content = @file_get_contents($this->filePath);
        if ($content === false) {
            throw new RuntimeException('Failed to read user profile file: ' . $this->filePath);
        }
        
        try {
            $this->rawData = json_decode(
                json: trim($content),
                flags: JSON_THROW_ON_ERROR,
            );
        } catch (Exception $e) {
            throw new RuntimeException("Failed to parse user profile file: {$e->getMessage()}");
        }
    }
    
    public function getData(): object
    {
        return $this->rawData->UserProfile;
    }
    
    protected function setData(object $data): void
    {
        $this->rawData->UserProfile = $data;
    }

    public function registerMod(int $id): void
    {
        if (!$this->isModRegistered($id)) {
            $list = $this->getModStateList();
            $list[] = (object) [
                'modId' => $id,
                'modState' => false,
            ];
            $this->setModStateList($list);
            
            $this->hasPendingChanges = true;    
        }
        
        if (!$this->isModInDeps($id)) {
            $deps = $this->getModDeps();
            $deps->{(string) $id} = [];
            $this->setModDeps($deps);
            
            $this->hasPendingChanges = true;
        }
    }

    public function unregisterMod(int $id): void
    {
        if ($this->isModRegistered($id)) {
            $list = $this->getModStateList();
            $newList = [];
            foreach ($list as $item) {
                if ($item->modId !== $id) {
                    $newList[] = $item;
                }
            }
            $this->setModStateList($newList);
            
            $this->hasPendingChanges = true;    
        }
     
        if ($this->isModInDeps($id)) {
            $deps = $this->getModDeps();
            unset($deps->{(string) $id});
            $this->setModDeps($deps);
            
            $this->hasPendingChanges = true;
        }
    }
    
    protected function isModRegistered(int $id): bool
    {
        return (bool) $this->getModRecord($id);
    }
    
    public function isModEnabled(int $id): bool
    {
        $rec = $this->getModRecord($id);
        
        return $rec ? $rec->modState : false;
    }
    
    protected function getModRecord(int $id): ?object
    {
        $list = $this->getModStateList();
        foreach ($list as $item) {
            if ($item->modId === $id) {
                return $item;
            }
        }
        
        return null;
    }
    
    protected function isModInDeps(int $id): bool
    {
        $deps = $this->getModDeps();
        
        return new ReflectionObject($deps)->hasProperty((string) $id);
    }

    /**
     * @param object[] $list
     */
    protected function setModStateList(array $list): void
    {
        $data = $this->getData();
        $data->modStateList = $list;
        
        $this->setData($data);
    }

    /**
     * @return object[]
     */
    public function getModStateList(): array
    {
        return $this->getData()->modStateList;
    }
    
    public function getModDeps(): object
    {
        return $this->getData()->modDependencies->SslValue->dependencies;
    }
    
    protected function setModDeps(object $deps): void
    {
        $data = $this->getData();
        $data->modDependencies->SslValue->dependencies = $deps;
        
        $this->setData($data);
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
