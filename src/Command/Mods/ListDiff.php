<?php

declare(strict_types=1);

namespace App\Command\Mods;

use App\Mod;
use Symfony\Component\Console\Helper\Table;
use Symfony\Component\Console\Helper\TableStyle;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

class ListDiff extends ManipulationCommand
{
    protected string $description = 'Compare installed and custom mods';
    
    protected function configure(): void
    {
        parent::configure();

        $this->addOption(
            name: 'diffs-only',
            mode: InputOption::VALUE_NONE,
            description: 'display differences only',
        );
    }
    
    public function execute(InputInterface $input, OutputInterface $output): int
    {
        parent::execute($input, $output);
        
        $diffsOnly = (bool) $input->getOption('diffs-only');
        
        $this->io->title(
            'Comparing installed and custom mods list'
            . ($diffsOnly ? ' (differences only)' : '')
        );
        
        $installedDir = realpath($this->getEnvVar('SR_MODS_DEPLOY_DIR'));
        if ($installedDir === false || !is_dir($installedDir)) {
            return $this->failWithError('Installed mods directory does not exist');
        }
        $installedMods = $this->getMods($installedDir);
        $this->io->writeln("Installed mods dir: $installedDir");
        
        $customDir = realpath($this->getEnvVar('SR_MODS_SOURCE_DIR'));
        if ($customDir === false || !is_dir($customDir)) {
            return $this->failWithError('Custom mods directory does not exist');
        }
        $customMods = $this->getMods($customDir);
        $this->io->writeln("Custom mods dir: $customDir");
        
        $rows = [];
        
        foreach ($installedMods as $installedMod) {
            $contains = $this->listContains($customMods, $installedMod); 
            if ($contains && $diffsOnly) {
                continue;
            }
            
            $row = [
                $installedMod->id,
            ];
            
            $row[] = $contains ? '==' : '=>';
            
            $row[] = $installedMod->title;
            $row[] = $contains ? '==' : '';
            $row[] = $installedMod->id;
            
            $rows[] = $row;
        }
        
        foreach ($customMods as $customMod) {
            $contains = $this->listContains($installedMods, $customMod); 
            if ($contains && $diffsOnly) {
                continue;
            }
            
            $row = [
                $customMod->id,
            ];
            
            $row[] = $contains ? '==' : '';
            
            $row[] = $customMod->title;
            
            $row[] = $contains ? '==' : '<=';
            $row[] = $customMod->id;
            
            $rows[] = $row;
        }
        
        if (count($rows) > 0) {
            $table = new Table($output);

            $centerStyle = new TableStyle();
            $centerStyle->setPadType(STR_PAD_BOTH);
            $table->setColumnStyle(1, $centerStyle);
            $table->setColumnStyle(3, $centerStyle);
        
            $table->setHeaders(['ID', 'Installed', 'Title', 'Custom', 'ID']);
            $table->setRows($rows);
            
            $table->render();
        }
        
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
