<?php

declare(strict_types=1);

namespace App\Command\Save;

class HardOn extends WriteCommand
{
    protected string $name = 'save:hard:on';
    protected string $description = 'Enable hard mode';
    protected string $announcement = 'Enabling hard mode';
    
    protected function modifyData(): void
    {
        $this->saveFile->setHardMode(true);
    }
}
