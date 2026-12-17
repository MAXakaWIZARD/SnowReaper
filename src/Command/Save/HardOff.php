<?php

declare(strict_types=1);

namespace App\Command\Save;

class HardOff extends WriteCommand
{
    protected string $name = 'save:hard:off';
    protected string $description = 'Disable hard mode';
    protected string $announcement = 'Disabling hard mode';
    
    protected function modifyData(): void
    {
        $this->saveFile->setHardMode(false);
    }
}
