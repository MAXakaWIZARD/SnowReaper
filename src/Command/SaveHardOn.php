<?php
declare(strict_types = 1);

namespace App\Command;

class SaveHardOn extends SaveWriteCommand
{
    protected string $description = 'Enable hard mode';
    protected string $announcement = 'Enabling hard mode';
    
    protected function modifyData(): void
    {
        $this->saveFile->setHardMode(true);
    }
}
