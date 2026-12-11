<?php

declare(strict_types=1);

namespace App\Command\Save;

use App\Command\AbstractCommand;
use App\SaveFile;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;

abstract class ManipulationCommand extends AbstractCommand
{
    protected ?SaveFile $saveFile = null;
    
    protected function configure(): void
    {
        parent::configure();
        $this->addOption(
            name: 'slot',
            shortcut: 's',
            mode: InputOption::VALUE_REQUIRED,
            description: 'save slot',
            default: 1,
        );
    }
    
    protected function loadSaveFile(InputInterface $input): void
    {
        $slot = (int) $input->getOption('slot');
        
        try {
            $this->saveFile = new SaveFile($this->getEnvVar('SR_SAVES_DIR'), $slot);
        } catch (\Exception $e) {
            $this->io->error('Failed to parse save file: ' . $e->getMessage());
        }
    }
}
