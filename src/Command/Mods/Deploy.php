<?php

declare(strict_types=1);

namespace App\Command\Mods;

use App\Mod;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Process\Process;

class Deploy extends ManipulationCommand
{
    protected string $description = 'Deploy mods (from custom to installed)';
    
    private int $totalCount;
    private int $matchedCount;
    private int $updatedCount;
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
            description: 'execute dry run - do write anything',
        );
    }

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        parent::execute($input, $output);

        $this->dryRun = (bool)$input->getOption('dry-run');

        if (!$this->isWindows() && !$this->dryRun) {
            return $this->failWithError('Deploy mods is supposed to be run under Windows');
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
        $this->updatedCount = 0;
        $this->failedCount = 0;

        $filter = strtolower($input->getArgument('filter'));
        $filters = array_map('trim', explode(',', $filter));

        $this->io->title(sprintf(
            '%s%s%s',
            'Deploying mods',
            $filter ? " with filter: $filter" : '',
            $this->dryRun ? ' (DRY RUN)' : '',
        ));

        $mods = $this->getMods($this->modsSourceDir);
        foreach ($mods as $mod) {
            $this->totalCount++;
            
            if ($this->isMatching($mod, $filters)) {
                $this->matchedCount++;
                $this->deploy($mod);
            }
        }

        $this->io->title('Results');
        $this->io->writeln("Total: $this->totalCount");
        $this->io->writeln("Matched: $this->matchedCount");
        $this->io->writeln("Updated: $this->updatedCount");
        $this->io->writeln("Failed: $this->failedCount");

        return self::SUCCESS;
    }
    
    protected function deploy(Mod $mod): void
    {
        $lines = [
            "ID:    {$mod->id}",
            "Title: {$mod->title}",
            "Dir:   {$mod->dirName}",
            "Pak:   {$mod->pakName}.pak",
        ];
        $this->io->section(implode(PHP_EOL, $lines));

        $targetPakFilePath = $this->modsDeployDir
            . DIRECTORY_SEPARATOR . $mod->id
            . DIRECTORY_SEPARATOR . $mod->pakName . '.pak';
        if (!file_exists($targetPakFilePath)) {
            $this->failedCount++;
            $this->io->error("Target pak file not found: $targetPakFilePath");
            return;
        }

        $cmd = [
            $this->winrarBin,
            'u',
            '-r',
            '-ep1',
            $targetPakFilePath,
            $mod->pakDirPath . DIRECTORY_SEPARATOR . '*',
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
            $this->updatedCount++;
            $this->io->success("Done");
        } else {
            $this->failedCount++;
            $this->io->error("Failed: {$process->getErrorOutput()}");
        }    
    }

    protected function isMatching(Mod $mod, array $filters): bool
    {
        if (empty($filters)) {
            return true;
        }

        foreach ($filters as $filter) {
            if (
                str_contains(strtolower($mod->dirName), $filter)
                || str_contains(strtolower($mod->title), $filter)
                || str_contains(strtolower($mod->pakName), $filter)
            ) {
                return true;
            }
        }

        return false;
    }
}
