<?php

declare(strict_types=1);

namespace App\Command\Mods;

use Symfony\Component\Console\Helper\Table;
use Symfony\Component\Console\Helper\TableStyle;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class ListInstalled extends ManipulationCommand
{
    protected string $description = 'List installed mods';
    
    public function execute(InputInterface $input, OutputInterface $output): int
    {
        parent::execute($input, $output);
        
        $this->io->title('Installed mods list');
        
        $table = new Table($output);

        $idStyle = new TableStyle();
        $idStyle->setPadType(STR_PAD_LEFT);
        $table->setColumnStyle(0, $idStyle);
        
        $table->setHeaders(['ID', 'User', 'Pak', 'Title', 'Ver']);
        
        foreach ($this->getMods($this->getEnvVar('SR_MODS_DEPLOY_DIR')) as $mod) {
            $table->addRow([
                $mod->id, 
                $mod->username, 
                $mod->pakName, 
                $mod->title,
                $mod->versionShort,
            ]);
        }
        
        $table->render();
        
        return self::SUCCESS;
    }
}
