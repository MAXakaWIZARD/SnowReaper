<?php

declare(strict_types=1);

namespace App\Command;

use App\Command\Helper\FormatHelper;
use App\Command\Helper\TableHelper;
use RuntimeException;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Filesystem\Filesystem;

abstract class AbstractCommand extends Command
{
    use TableHelper;
    use FormatHelper;
    
    protected string $description = '';
    
    protected SymfonyStyle $io;
    protected InputInterface $input;
    protected OutputInterface $output;
    
    protected Filesystem $fs;
    
    protected function configure(): void
    {
        parent::configure();
        
        if ($this->description) {
            $this->setDescription($this->description);
        }
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        set_time_limit(0);

        $this->input = $input;
        $this->output = $output;
        $this->io = new SymfonyStyle($input, $output);
        
        $this->fs = new Filesystem();

        return Command::SUCCESS;
    }

    protected function failWithError(string $message, int $returnCode = Command::FAILURE): int
    {
        $this->io->error($message);

        return $returnCode;
    }
    
    protected function getEnvVar(string $name, bool $failOnEmpty = true): string
    {
        if (!isset($_SERVER[$name])) {
            throw new RuntimeException("Env variable '$name' not found");
        }
        
        $value = $_SERVER[$name];
        if ($failOnEmpty && empty($value)) {
            throw new RuntimeException("Env variable '$name' is empty");
        }
        
        return $value;
    }
    
    protected function isWindows(): bool
    {
        return strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';
    }
}
