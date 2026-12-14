<?php

declare(strict_types=1);

namespace App\Command\Mods;

use App\Mod;
use Symfony\Component\Console\Helper\Table;
use Symfony\Component\Console\Helper\TableStyle;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class ListDiff extends ManipulationCommand
{
    protected string $description = 'Compare installed and custom mods';
    
    public function execute(InputInterface $input, OutputInterface $output): int
    {
        parent::execute($input, $output);
        
        $this->io->title('Comparing installed and custom mods list');
        
        $installedMods = $this->getMods($this->getEnvVar('SR_MODS_DEPLOY_DIR'));
        $customMods = $this->getMods($this->getEnvVar('SR_MODS_SOURCE_DIR'));
        
        $table = new Table($output);

        $centerStyle = new TableStyle();
        $centerStyle->setPadType(STR_PAD_BOTH);
        $table->setColumnStyle(1, $centerStyle);
        $table->setColumnStyle(3, $centerStyle);
        
        $table->setHeaders(['ID', 'Installed', 'Title', 'Custom', 'ID']);
        
        foreach ($installedMods as $mod) {
            $row = [
                $mod->id,
            ];
            
            $contains = $this->listContains($customMods, $mod); 
            $row[] = $contains ? '==' : '=>';
            
            $row[] = $mod->title;
            $row[] = $contains ? '==' : '';
            $row[] = $mod->id;
            
            $table->addRow($row);
        }
        
        foreach ($customMods as $mod) {
            $row = [
                $mod->id,
            ];
            
            $contains = $this->listContains($installedMods, $mod); 
            
            $row[] = $contains ? '==' : '';
            
            $row[] = $mod->title;
            
            $row[] = $contains ? '==' : '<=';
            $row[] = $mod->id;
            
            $table->addRow($row);
        }
        
        $table->render();
        
        return self::SUCCESS;
    }
    
    private function listContains(array $list, Mod $mod): bool
    {
        foreach ($list as $item) {
            if ($item->id === $mod->id) {
                return true;
            }
        }    
        
        return false;
    }
}
