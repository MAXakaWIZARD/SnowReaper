<?php

declare(strict_types=1);

namespace App\Command\Mods;

use App\ModIo;
use Symfony\Component\Console\Helper\Table;
use Symfony\Component\Console\Helper\TableStyle;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class Info extends ManipulationCommand
{
    protected string $description = 'Display mod(s) info';
    
    protected function configure(): void
    {
        parent::configure();

        $this->addArgument(
            name: 'ids',
            mode: InputArgument::REQUIRED,
            description: 'mod ids (comma-separated)',
        );
    }
    
    public function execute(InputInterface $input, OutputInterface $output): int
    {
        parent::execute($input, $output);
        
        try {
            $modsDeployDir = $this->getEnvVar('SR_MODS_DEPLOY_DIR');
            $modsSourceDir = $this->getEnvVar('SR_MODS_SOURCE_DIR');
        } catch (\Exception $e) {
            return $this->failWithError($e->getMessage());
        }
        
        $idsRaw = strtolower($input->getArgument('ids'));
        $ids = array_map('intval', explode(',', $idsRaw));
        
        $this->io->title('Mod info for: ' . $idsRaw);
        
        $token = $this->getEnvVar('SR_MODIO_TOKEN');
        $modio = new Modio($token, loggingEnabled: $this->output->isDebug());
        
        foreach ($ids as $id) {
            try {
                $mod = $modio->getModInfo($id);
            } catch (\Exception $e) {
                $this->io->error('Failed to get mod info for #' . $id . ': ' . $e->getMessage());
                continue;
            }
            
            $row = [
                $mod->id, 
                $mod->title,
                $mod->username,
                $mod->version,
                $mod->dateAdded,
                $mod->dateUpdated,
            ];
            
            $installedMod = $this->searchMod($modsDeployDir, $mod->id);
            $row[] = $installedMod ? $installedMod->version : 'no';
            
            $customMod = $this->searchMod($modsSourceDir, $mod->id);
            $row[] = $customMod ? $customMod->dirName : '';
            $row[] = $customMod ? $customMod->pakName : '';
            
            $rows[] = $row;
        }
        
        if (empty($rows)) {
            $this->io->writeln("No mods found");
            return self::SUCCESS;
        }
        
        $table = new Table($output);

        $idStyle = new TableStyle();
        $idStyle->setPadType(STR_PAD_LEFT);
        $table->setColumnStyle(0, $idStyle);
        
        $table->setHeaders(['ID', 'Title', 'User', 'Ver', 'Added', 'Updated', 'Installed', 'Custom dir', 'Pak']);
        $table->setRows($rows);
        
        $table->render();
        
        return self::SUCCESS;
    }
}
