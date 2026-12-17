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
    
    protected string $name = '';
    protected string $description = '';
    
    protected SymfonyStyle $io;
    protected InputInterface $input;
    protected OutputInterface $output;
    
    protected Filesystem $fs;
    
    protected function configure(): void
    {
        parent::configure();
        
        $aliases = array_filter(explode('|', $this->name));
        $name = array_shift($aliases);
        if (!$name) {
            throw new \LogicException(sprintf('Command "%s" must define a non-empty $name property.', static::class));
        }

        $this->setName($name);
        if (count($aliases) > 0) {
            $this->setAliases($aliases);
        }

        $this->setDescription($this->description);
    }
    
    protected function initialize(InputInterface $input, OutputInterface $output): void
    {
        parent::initialize($input, $output);
    
        set_time_limit(0);
    
        $this->input = $input;
        $this->output = $output;
        $this->io = new SymfonyStyle($input, $output);
        $this->fs = new Filesystem();
    }
    
    final protected function execute(InputInterface $input, OutputInterface $output): int
    {
        return $this->handle();
    }

    abstract protected function handle(): int;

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
