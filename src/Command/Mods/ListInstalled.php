<?php

declare(strict_types=1);

namespace App\Command\Mods;

use App\Command\AbstractCommand;
use App\Command\Helper\ModHelper;
use App\UserProfile;
use Symfony\Component\Console\Input\InputOption;

class ListInstalled extends AbstractCommand
{
    use ModHelper;
    
    protected string $name = 'mods:list:installed|mods:li';
    protected string $description = 'List installed mods';
    
    protected function configure(): void
    {
        parent::configure();

        $this->addOption(
            name: 'enabled',
            mode: InputOption::VALUE_NONE,
            description: 'display only enabled mods',
        );
        
        $this->addOption(
            name: 'disabled',
            mode: InputOption::VALUE_NONE,
            description: 'display only disabled mods',
        );
    }
    
    protected function handle(): int
    {
        $enabledOnly = (bool) $this->input->getOption('enabled');
        $disabledOnly = (bool) $this->input->getOption('disabled');
        
        $userProfile = new UserProfile($this->getEnvVar('SR_SAVES_DIR'));
        
        $this->io->title('Installed mods list');
        
        $rows = [];
        foreach ($this->getMods($this->getEnvVar('SR_MODS_DEPLOY_DIR')) as $mod) {
            $isEnabled = $userProfile->isModEnabled($mod->id);
            
            if ($enabledOnly && !$isEnabled) {
                continue;
            }
            
            if ($disabledOnly && $isEnabled) {
                continue;
            }
            
            $row = [
                $mod->id, 
                $mod->username, 
                $mod->pakName, 
                $mod->title,
                $mod->versionShort,
                $this->fmtBool($isEnabled),
            ];
            
            $rows[] = $row;
        }
        
        if (!count($rows)) {
            $this->io->writeln('No installed mods found');
            
            return self::SUCCESS;
        }
        
        $table = $this->table();

        $this->alignColRight($table, 0);
        $this->alignColCenter($table, 5);
        
        $table->setHeaders(['ID', 'User', 'Pak', 'Title', 'Ver', 'Enabled']);
        $table->setRows($rows);
        
        $table->render();
        
        return self::SUCCESS;
    }
}
