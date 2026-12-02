<?php
declare(strict_types = 1);

namespace App\Command;

use Symfony\Component\Console\Input\InputOption;

class SaveAddMoney extends SaveWriteCommand
{
    protected string $description = 'Add money';
    
    protected function configure(): void
    {
        parent::configure();
        
        $this->addOption(
            'amount',
            'a',
            InputOption::VALUE_REQUIRED,
            'amount',
            100000
        );
    }
    
    protected function saveLoaded(): void
    {
        $amount = (int) $this->input->getOption('amount');
        
        $this->announcement = sprintf(
            'Adding %s money',
            number_format(num: $amount, thousands_separator: ' ')
        );
    }
    
    protected function modifyData(): void
    {
        $amount = (int) $this->input->getOption('amount');
    
        $this->io->writeln('Before: ' . number_format(num: $this->saveFile->getMoney(), thousands_separator: ' '));
        $this->saveFile->addMoney($amount);
        $this->io->writeln('After:  ' . number_format(num: $this->saveFile->getMoney(), thousands_separator: ' '));
    }
}
