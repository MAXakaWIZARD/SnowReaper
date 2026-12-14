<?php

declare(strict_types=1);

namespace App\Command\Mods;

use App\Mod;
use Exception;
use RuntimeException;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Filesystem\Exception\IOExceptionInterface;
use Symfony\Component\Process\Process;

class Import extends ManipulationCommand
{
    protected string $description = 'Import mods (from installed to custom)';
    
    private int $totalCount;
    private int $matchedCount;
    private int $importedCount;
    private int $skippedCount;
    private int $failedCount;
    private bool $dryRun;
    private string $winrarBin;
    private string $modsDeployDir;
    private string $modsSourceDir;

    protected function configure(): void
    {
        parent::configure();

        $this->addArgument(
            name: 'filter',
            mode: InputArgument::OPTIONAL,
            description: 'filter (comma-separated)',
            default: '',
        );
        $this->addOption(
            name: 'dry-run',
            mode: InputOption::VALUE_NONE,
            description: 'execute dry run - do not archive anything',
        );
    }

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        parent::execute($input, $output);

        $this->dryRun = (bool)$input->getOption('dry-run');

        if (!$this->isWindows() && !$this->dryRun) {
            return $this->failWithError('Importing mods is supposed to be run under Windows');
        }

        try {
            $this->winrarBin = $this->getEnvVar('SR_WINRAR_BIN');
            $this->modsDeployDir = realpath($this->getEnvVar('SR_MODS_DEPLOY_DIR'));
            $this->modsSourceDir = realpath($this->getEnvVar('SR_MODS_SOURCE_DIR'));
        } catch (\Exception $e) {
            return $this->failWithError($e->getMessage());
        }

        if (!is_file($this->winrarBin)) {
            return $this->failWithError("WinRAR binary not found: {$this->winrarBin}");
        }

        if ($this->modsDeployDir === false || !is_dir($this->modsDeployDir)) {
            return $this->failWithError("Mods deploy directory not found: $this->modsDeployDir");
        }
        
        if ($this->modsSourceDir === false || !is_dir($this->modsSourceDir)) {
            return $this->failWithError("Mods source directory not found: $this->modsSourceDir");
        }

        $this->totalCount = 0;
        $this->matchedCount = 0;
        $this->importedCount = 0;
        $this->failedCount = 0;
        $this->skippedCount = 0;

        $filter = strtolower($input->getArgument('filter'));
        $filters = array_map('trim', explode(',', $filter));

        $this->io->title(sprintf(
            '%s%s%s',
            'Importing mods',
            $filter ? " with filter: $filter" : '',
            $this->dryRun ? ' (DRY RUN)' : '',
        ));
        
        $mods = $this->getMods($this->modsDeployDir);
        foreach ($mods as $mod) {
            $this->totalCount++;
            
            if ($this->isMatching($mod, $filters)) {
                $this->matchedCount++;
                $this->import($mod);
            }
        }

        $this->io->title('Results');
        $this->io->writeln("Total: $this->totalCount");
        $this->io->writeln("Matched: $this->matchedCount");
        $this->io->writeln("Imported: $this->importedCount");
        $this->io->writeln("Skipped: $this->skippedCount");
        $this->io->writeln("Failed: $this->failedCount");

        return self::SUCCESS;
    }
    
    protected function import(Mod $mod): void
    {
        $lines = [
            "ID:         {$mod->id}",
            "Title:      {$mod->title}",
            "Source dir: {$mod->dirName}",
            "Target dir: {$mod->importDirName}",
            "Pak:        {$mod->pakName}.pak",
        ];
        $this->io->section(implode(PHP_EOL, $lines));
        
        $installedModDir = $this->modsDeployDir . DIRECTORY_SEPARATOR . $mod->id;
        if (!is_dir($installedModDir)) {
            $this->failedCount++;
            $this->io->error("Installed mod directory not exists: $installedModDir");
            return;
        }
        
        $existingMod = $this->searchMod($this->modsSourceDir, $mod->id);
        if ($existingMod && $existingMod->dirName !== $mod->importDirName) {
            $this->io->info("This mod is already imported in the different dir: {$existingMod->dirName}");
            if (
                !$this->io->confirm("Proceed with duplication?")
            ) {
                $this->skippedCount++;
                $this->io->note('Skipped');
                return;
            }
        }
        
        $modTargetDir = $this->modsSourceDir . DIRECTORY_SEPARATOR . $mod->importDirName;
        $this->io->writeln("Importing to: {$modTargetDir}");
        if (is_dir($modTargetDir)) {
            $this->io->info("This mod is already imported in the following dir: {$mod->importDirName}");
            if (
                !$this->io->confirm('Rewrite?')
            ) {
                $this->skippedCount++;
                $this->io->note('Skipped');
                return;
            }
        } elseif (!$this->dryRun) {
            $this->fs->mkdir($modTargetDir);
        }
        
        if (!$this->dryRun && !is_writable($modTargetDir)) {
            $this->failedCount++;
            $this->io->error("Dir not exists or is not writable: $modTargetDir");
            return;
        }

        $pakFilePath = $installedModDir . DIRECTORY_SEPARATOR . $mod->pakName . '.pak';
        if (!file_exists($pakFilePath)) {
            $this->failedCount++;
            $this->io->error("Source pak file not found: $pakFilePath");
            return;
        }

        $cmd = [
            $this->winrarBin,
            'x',      // Command: eXtract files with full internal directory paths intact
            '-ad',    // Switch: Append archive name to destination path (creates the mod subfolder automatically)
            '-o+',    // Switch: Overwrite all existing files without prompting (use '-o-' to skip existing files)
            '-ibck',  // Switch: Iconize / run WinRAR minimized in the system tray (background)
            '-y',     // Switch: Assume "Yes" on all interactive queries so the hidden process never hangs
            $pakFilePath,
            $modTargetDir . DIRECTORY_SEPARATOR,
        ];
        $process = new Process(
            command: $cmd,
            timeout: 5 * 60
        );

        if ($this->io->isVerbose()) {
            $this->io->outlineBlock($process->getCommandLine(), 'About to execute');
        }

        if (!$this->dryRun) {
            $process->run();
        }

        if ($process->isSuccessful() || $this->dryRun) {
            $this->importedCount++;
        } else {
            $this->failedCount++;
            $this->io->error("Failed: {$process->getErrorOutput()}");
            return;
        }
        
        $prebuildFolderPath = $modTargetDir 
            . DIRECTORY_SEPARATOR . $mod->pakName
            . DIRECTORY_SEPARATOR . 'prebuild';
        if ($this->io->isVerbose()) {
            $this->io->outlineBlock($prebuildFolderPath, 'About to delete');
        }
        if (!$this->dryRun) {
            try {
                // deletion will silently fail if dir not exists
                $this->fs->remove($prebuildFolderPath);
            } catch (IOExceptionInterface $e) {
                $this->io->error("Failed to delete: $prebuildFolderPath");
            }
        }
        
        $filesToCopy = [
            'modio.json',    
            'thumb_320x180.png',    
            'thumb_640x360.png',    
        ];
        foreach ($filesToCopy as $fileName) {
            $fileSourcePath = $installedModDir . DIRECTORY_SEPARATOR . $fileName;
            $fileDestPath = $modTargetDir . DIRECTORY_SEPARATOR . $fileName;
            
            if ($this->io->isVerbose()) {
                $this->io->outlineBlock(
                    implode(PHP_EOL, [$fileSourcePath, '=>', $fileDestPath]), 
                    'About to copy'
                );
            }
            
            if (!$this->dryRun) {
                try {
                    $this->fs->copy($fileSourcePath, $fileDestPath, overwriteNewerFiles: true);
                } catch (\Exception $e) {
                    $this->failedCount++;
                    $this->io->error("Failed to copy: $fileSourcePath to $fileDestPath");
                    continue;
                }
            }
        }
        
        $this->io->success("Done");
    }
}
