<?php

declare(strict_types=1);

namespace App\Command\Mods;

use Symfony\Component\Console\Helper\Table;
use Symfony\Component\Console\Helper\TableStyle;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class ListCustom extends ManipulationCommand
{
    protected string $description = 'List custom mods';
    
    public function execute(InputInterface $input, OutputInterface $output): int
    {
        parent::execute($input, $output);
        
        $this->io->title('Custom mods list');
        
        $table = new Table($output);

        $idStyle = new TableStyle();
        $idStyle->setPadType(STR_PAD_LEFT);
        $table->setColumnStyle(0, $idStyle);
        
        $table->setHeaders(['ID', 'User', 'Dir', 'Pak', 'Pak dir path', 'Title', 'Ver']);
        
        foreach ($this->getMods() as $mod) {
            $table->addRow([
                $mod->id, 
                $mod->username, 
                $mod->dirName, 
                $mod->pakName, 
                $mod->pakDirPath,
                $mod->title,
                $mod->version,
            ]);
        }
        
        $table->render();
        
        return self::SUCCESS;
    }
}
