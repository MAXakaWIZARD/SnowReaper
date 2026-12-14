<?php

declare(strict_types=1);

namespace App\Command\Mods;

use App\Mod;
use App\ModIo;
use App\UserProfile;
use RuntimeException;
use Symfony\Component\Console\Helper\Helper;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\Exception\ExceptionInterface;

class Install extends ManipulationCommand
{
    protected string $description = 'Install mod(s)';
    protected string $installDir = '';
    protected ModIo $modio;
    protected UserProfile $userProfile;
    private ?HttpClientInterface $client = null;
    
    protected function configure(): void
    {
        parent::configure();

        $this->addArgument(
            name: 'ids',
            mode: InputArgument::REQUIRED,
            description: 'mod ids (comma-separated)',
        );
        $this->addOption(
            name: 'meta-only',
            mode: InputOption::VALUE_NONE,
            description: 'do not download mod, only write metadata, images and register mod',
        );
    }
    
    public function execute(InputInterface $input, OutputInterface $output): int
    {
        parent::execute($input, $output);
        
        $metaOnly = (bool) $input->getOption('meta-only');
        
        $idsRaw = strtolower($input->getArgument('ids'));
        $ids = array_map('intval', explode(',', $idsRaw));
        
        $this->installDir = $this->getEnvVar('SR_MODS_DEPLOY_DIR');
        if (!is_dir($this->installDir) || !is_writable($this->installDir)) {
            $this->io->error("Mods install directory not exists or is not writable: {$this->installDir}");
            return self::FAILURE;
        }
        
        $this->io->title('Installing mods: ' . $idsRaw);
        
        $this->client = HttpClient::create();
        
        $token = $this->getEnvVar('SR_MODIO_TOKEN');
        $this->modio = new Modio(
            $token, 
            installDir: $this->installDir,
            loggingEnabled: $this->output->isDebug(),
        );
        
        $this->userProfile = new UserProfile($this->getEnvVar('SR_SAVES_DIR'));
        
        foreach ($ids as $id) {
            $this->installMod($id, metaOnly: $metaOnly);
        }
        
        if ($this->userProfile->hasPendingChanges) {
            $this->io->section("Saving changes to user profile...");
            $this->userProfile->write();
            $this->io->success("Done");
        }
        
        return self::SUCCESS;
    }

    private function installMod(mixed $id, bool $metaOnly = false): void
    {
        try {
            $this->io->section("Installing mod: #{$id}...");
            
            $mod = $this->modio->getModInfo($id);
            
            $this->io->writeln("Fetched mod info: #{$mod->id} {$mod->title}");
            
            if (
                $this->modio->isInstalled($mod->id)
                && !$this->io->confirm('This mod in already installed. Rewrite?')
            ) {
                $this->io->note('Skipped');
                return;
            }
            
            $modInstallDir = $this->modio->getInstallDir($mod->id);
            
            $this->io->writeln("Installing to: {$modInstallDir}");
            
            if (!is_dir($modInstallDir)) {
                mkdir($modInstallDir, recursive: true);
            }
            
            $modInstallDir = realpath($modInstallDir);
            
            if ($modInstallDir === false || !is_writable($modInstallDir)) {
                throw new RuntimeException('Dir not exists or is not writable: ' . $modInstallDir);
            }
            
            // 1. download thumbs
            $this->io->writeln("Downloading images...");
            
            $thumbPath = $modInstallDir . DIRECTORY_SEPARATOR . 'thumb_320x180.png';
            $response = $this->client->request('GET', $mod->logo320Url);
            file_put_contents($thumbPath, $response->getContent());
            $mod->logo320Url = 'file:///' . $thumbPath;
            
            $thumbPath = $modInstallDir . DIRECTORY_SEPARATOR . 'thumb_640x360.png';
            $response = $this->client->request('GET', $mod->logo640Url);
            file_put_contents($thumbPath, $response->getContent());
            $mod->logo640Url = 'file:///' . $thumbPath;
            
            // 2. write modio.json
            $this->io->writeln("Writing modio.json...");
            if (!$mod->writeMeta($modInstallDir . DIRECTORY_SEPARATOR . 'modio.json')) {
                throw new RuntimeException('Failed to write meta: ' . $modInstallDir);
            }
            
            // 3. download and unpack the archive
            if ($metaOnly) {
                $this->io->writeln("Meta only - skipped mod download");
            } else {
                $this->io->writeln("Downloading mod...");
                $this->downloadMod($mod, $modInstallDir);
            }
            
            // 4. register the mod in user_profile.cfg
            $this->io->writeln("Registering mod...");
            $this->userProfile->registerMod($mod->id);
            
            $this->io->success("Done");
        } catch (\Exception $e) {
            $this->io->error('Error: ' . $e->getMessage());
            return;
        }
    }
    
    public function downloadMod(Mod $mod, string $dirPath): void
    {
        if (!$mod->downloadUrl) {
            throw new \RuntimeException('Mod download url is missing');
        }
        
        $progressBar = $this->io->createProgressBar();
        $progressBar->setFormat(' %message% [%bar%] %percent:3s%% (%elapsed:6s%)');
        $progressBar->setMessage('0 B / unknown');
        $started = false;
        
        $options['on_progress'] = static function (
            int $dlNow, 
            int $dlSize, 
            array $info
        ) use (
            $progressBar, 
            &$started
        ): void {
            // Ignore pre-transfer DNS/connection ticks where nothing has downloaded yet
            if ($dlNow === 0 && $dlSize === 0) {
                return;
            }

            if (!$started) {
                $progressBar->start($dlSize);
                $started = true;
            } elseif ($dlSize > 0 && $progressBar->getMaxSteps() !== $dlSize) {
                $progressBar->setMaxSteps($dlSize);
            }

            $current = Helper::formatMemory($dlNow);
            $max = $dlSize > 0 ? Helper::formatMemory($dlSize) : 'unknown';

            $progressBar->setMessage(sprintf('%s / %s', $current, $max));
            $progressBar->setProgress($dlNow);
        };
        
        $response = $this->client->request('GET', $mod->downloadUrl, $options);
    
        if ($response->getStatusCode() !== Response::HTTP_OK) {
            throw new \RuntimeException(
                sprintf('Failed to download file: %s Status: %d', $mod->downloadUrl, $response->getStatusCode())
            );
        }
        
        $destinationPath = $dirPath . DIRECTORY_SEPARATOR . $mod->downloadFilename;
        $tempPath = $destinationPath . '.part';
        
        @unlink($destinationPath);
        
        $fp = @fopen($tempPath, 'wb');
        if ($fp === false) {
            throw new \RuntimeException(sprintf('Cannot open temporary file for writing: %s', $tempPath));
        }
    
        try {
            foreach ($this->client->stream($response) as $chunk) {
                if ($chunk->isTimeout()) {
                    throw new \RuntimeException('Download timed out while streaming.');
                }
    
                $data = $chunk->getContent();
                if ($data !== '' && fwrite($fp, $data) !== strlen($data)) {
                    throw new \RuntimeException(sprintf('Failed writing chunk to %s (disk full?)', $tempPath));
                }
            }
    
            fflush($fp);
            fclose($fp);
            $fp = null;
    
            if (!rename($tempPath, $destinationPath)) {
                throw new \RuntimeException(sprintf('Failed moving %s to %s', $tempPath, $destinationPath));
            }
        } catch (ExceptionInterface $e) {
            throw new \RuntimeException(
                sprintf('HTTP error downloading %s: %s', $mod->downloadUrl, $e->getMessage()),
                0,
                $e,
            );
        } finally {
            if ($started) {
                $progressBar->finish();
                $this->io->newLine(2);
            }
            
            $this->io->writeln("Cleaning up temp file...");
            if (is_resource($fp)) {
                fclose($fp);
            }
    
            @unlink($tempPath);
        }
        
        try {
            $this->extract($destinationPath);
        } finally {
            $this->io->writeln("Cleaning up mod archive...");
            @unlink($destinationPath);
        }
    }
    
    public function extract(string $zipPath): void
    {
        $this->io->writeln("Extracting mod...");
        
        $zip = new \ZipArchive();
        $result = $zip->open($zipPath);
    
        if ($result !== true) {
            throw new \RuntimeException(sprintf('Failed to open ZIP archive %s (error code: %d)', $zipPath, $result));
        }
    
        try {
            $extractToDir = dirname($zipPath);
            $realBaseDir = realpath($extractToDir);
            if ($realBaseDir === false) {
                throw new \RuntimeException(sprintf('Extraction directory does not exist: %s', $extractToDir));
            }
    
            // Guard against Zip Slip (path traversal like ../../malicious.php)
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $entryName = $zip->getNameIndex($i);
                $normalized = str_replace('\\', '/', $entryName);
    
                if (str_starts_with($normalized, '/') || str_contains($normalized, '../')) {
                    throw new \RuntimeException(sprintf('Unsafe entry path detected in ZIP: %s', $entryName));
                }
            }
    
            if (!$zip->extractTo($realBaseDir)) {
                throw new \RuntimeException(sprintf('Failed to extract ZIP archive to %s', $realBaseDir));
            }
        } finally {
            $zip->close();
        }
    }
}
