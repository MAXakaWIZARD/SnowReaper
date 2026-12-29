<?php

declare(strict_types=1);

namespace App\Command\Mods;

use App\Command\AbstractCommand;
use App\Command\Helper\ModHelper;
use App\Mod;
use Symfony\Component\Console\Input\InputOption;

class ListDiff extends AbstractCommand
{
    use ModHelper;
    
    protected string $name = 'mods:list:diff|mods:ld';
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
    
    protected function handle(): int
    {
        $diffsOnly = (bool) $this->input->getOption('diffs-only');
        
        $this->io->title(
            'Comparing installed and custom mods list'
            . ($diffsOnly ? ' (differences only)' : ''),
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
            
            $row[] = $contains ? '==' : $this->fmt('=>', 'green');
            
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
            
            $row[] = $contains ? '==' : $this->fmt('<=', 'green');
            $row[] = $customMod->id;
            
            $rows[] = $row;
        }
        
        if (count($rows) > 0) {
            $table = $this->table();

            $this->alignColCenter($table, 1);
            $this->alignColCenter($table, 3);
        
            $table->setHeaders(['ID', 'Installed', 'Title', 'Custom', 'ID']);
            $table->setRows($rows);
            
            $table->render();
        }
        
        return self::SUCCESS;
    }

    /**
     * @param Mod[] $list
     */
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
