<?php
declare(strict_types = 1);

namespace App\Command;

class SaveHardOff extends SaveWriteCommand
{
    protected string $announcement = 'Disabling hard mode';
    
    protected function configure(): void
    {
        parent::configure();
        $this->setDescription('Disable hard mode');
    }

    protected function modifyData(): void
    {
        $this->saveFile->setHardMode(false);
    }
}
