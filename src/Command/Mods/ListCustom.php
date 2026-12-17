<?php

declare(strict_types=1);

namespace App\Command\Mods;

use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class ListCustom extends ManipulationCommand
{
    protected string $description = 'List custom mods';
    
    public function execute(InputInterface $input, OutputInterface $output): int
    {
        parent::execute($input, $output);
        
        $this->io->title('Custom mods list');
        
        $table = $this->table();

        $this->leftPad($table, 0);
        
        $table->setHeaders(['ID', 'User', 'Dir', 'Pak', 'Title', 'Ver']);
        
        foreach ($this->getMods($this->getEnvVar('SR_MODS_SOURCE_DIR')) as $mod) {
            $table->addRow([
                $mod->id, 
                $mod->username, 
                $mod->dirName, 
                $mod->pakName, 
                $mod->title,
                $mod->versionShort,
            ]);
        }
        
        $table->render();
        
        return self::SUCCESS;
    }
}
