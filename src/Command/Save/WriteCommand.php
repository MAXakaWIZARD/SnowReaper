<?php

declare(strict_types=1);

namespace App\Command\Save;

abstract class WriteCommand extends ManipulationCommand
{
    protected string $announcement = 'Doing some stuff';
    
    protected function handle(): int
    {
        $this->loadSaveFile();
        if (!$this->saveFile) {
            return self::FAILURE;
        }
        
        $this->saveLoaded();
        
        $this->io->title(sprintf(
            '%s on slot %d...',
            $this->announcement,
            $this->saveFile->slot,
        ));
        
        try {
            $this->modifyData();
            $this->saveFile->write();
        } catch (\Exception $e) {
            $this->io->error('Failed to write save file: ' . $e->getMessage());
            return self::FAILURE;
        }
        
        $this->io->success('Done');
        
        return self::SUCCESS;
    }
    
    protected function saveLoaded(): void
    {
        // nothing here, it is meant to be overriden in subclasses
    }
    
    protected function modifyData(): void
    {
        // nothing here, it is meant to be overriden in subclasses
    }
}
