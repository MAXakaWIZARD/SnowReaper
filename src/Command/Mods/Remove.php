<?php

declare(strict_types=1);

namespace App\Command\Mods;

use App\Mod;
use App\ModIo;
use App\UserProfile;
use RuntimeException;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\Exception\ExceptionInterface;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Filesystem\Exception\IOExceptionInterface;

class Remove extends ManipulationCommand
{
    protected string $description = 'Remove mod(s)';
    protected string $installDir = '';
    protected UserProfile $userProfile;
    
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
        
        $idsRaw = strtolower($input->getArgument('ids'));
        $ids = array_map('intval', explode(',', $idsRaw));
        
        $this->installDir = $this->getEnvVar('SR_MODS_DEPLOY_DIR');
        if (!is_dir($this->installDir) || !is_writable($this->installDir)) {
            $this->io->error("Mods install directory not exists or is not writable: {$this->installDir}");
            return self::FAILURE;
        }
        
        $this->io->title('Removing mods: ' . $idsRaw);
        
        $this->userProfile = new UserProfile($this->getEnvVar('SR_SAVES_DIR'));
        
        foreach ($ids as $id) {
            $this->removeMod($id);
        }
        
        if ($this->userProfile->hasPendingChanges) {
            $this->userProfile->write();
        }
        
        return self::SUCCESS;
    }

    private function removeMod(mixed $id): void
    {
        try {
            $this->io->section("Removing mod: #{$id}...");
            
            $modInstallDir = $this->installDir . DIRECTORY_SEPARATOR . $id;
            
            if (!is_dir($modInstallDir)) {
                // even if dir not exists, mod still might be registered in user profile, so do not abort execution
                $this->io->warning("Mod #{$id} is not installed. Dir not exists: {$modInstallDir}");
            }
            
            try {
                // deletetion will silently fail if dir not exists
                $fs = new Filesystem();
                $fs->remove($modInstallDir);
            } catch (IOExceptionInterface $e) {
                throw new RuntimeException("Failed to delete the directory {$modInstallDir} Error: {$e->getMessage()}");
            }
            
            $this->userProfile->unregisterMod($id);
            
            $this->io->success("Done");
        } catch (\Exception $e) {
            $this->io->error('Error: ' . $e->getMessage());
            return;
        }
    }
}
