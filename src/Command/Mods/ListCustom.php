<?php

declare(strict_types=1);

namespace App\Command\Mods;

use App\Command\AbstractCommand;
use App\Command\Helper\ModHelper;

class ListCustom extends AbstractCommand
{
    use ModHelper;
    
    protected string $name = 'mods:list:custom|mods:lc';
    protected string $description = 'List custom mods';
    
    protected function handle(): int
    {
        $this->io->title('Custom mods list');
        
        $table = $this->table();

        $this->alignColRight($table, 0);
        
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
