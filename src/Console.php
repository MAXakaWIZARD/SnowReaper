<?php

declare(strict_types=1);

namespace App;

use Symfony\Component\Console\Application;
use Symfony\Component\Console\Formatter\OutputFormatter;
use Symfony\Component\Console\Formatter\OutputFormatterStyle;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Process\Process;

class Console extends Application
{
    public function __construct()
    {
        parent::__construct('SnowReaper', $this->resolveGitVersion());
    }
    
    public function getHelp(): string
    {
        return "\n" . $this->getLogo() . "\n\n" . parent::getHelp();
    }
    
    private function getLogo(): string
    {
        $banner = <<<'ASCII'
     ▄▀▀▀▀▀▄   ▄▀▀▀▀▀▄   ▄▀▀▀▀▀▄  █▀▒   ▓▄    ▓▄  █▀▀▀▀▀▀▄   ▄▀▀▀▀▀▄   ▄▀▀▀▀▀▄  █▀▀▀▀▀▀▄   ▄▀▀▀▀▀▄  █▀▀▀▀▀▀▄ 
    ▓ ▄▀▀▀▄ ▓ ▓ ▄▀▀▀▄ ▓ ▓ ▄▀▀▀▄ ▓ ▓ ░   ░ ▓   ░ ▓ ▓ ░▀▀▀▄ ▓ ▓ ▄▀▀▀▄ ▒ ▓ ▄▀▀▀▄ ▓ ▓ ░▀▀▀▄ ▓ ▓ ▄▀▀▀▄ ▒ ▓ ░▀▀▀▄ ▓
    ▒ ▀▄  ▀▀▀ ▒ ▒   ░ ▒ ▒ ▒   ░ ▒ ▒ ▒   ░ ▒   ░ ▒ ▒ ▒   ░ ░ ▒ ▓▄▄ ░▄░ ▒ ▒   ░ ▒ ▒ ▒   ░ ░ ▒ ▓▄▄ ░▄░ ▒ ▒   ░ ░
     ▀▄ ▀▀▀▄  ░ ▓   ▒ ░ ░ ▓   ▒ ░ ░ ░   ▒ ░   ▒ ░ ░ ▓▒░░▀▄▀ ▒ ░▒▒▌    ▒ ░▒░░░ ░ ░ ▓▒░░█▄▀ ▒ ░▒▒▌    ░ ▓▒░░▀▄▀
    ▄▄▄▀▀▀▄ ▓ █ █   ▓ ▓ █ █   ▓ ▓ █ █   ▓ ▓   ▓ ▓ ▓ ░▀▀▀▀ ▓ █ ▓   ▓▀▓ █ █▀▀▀░ ▓ ▓ ░▀▀▀▀   █ ▓   ▓▀▓ ▓ ░▀▀▀▀ ▓
    █ ▀▄▄▄▀ ░ █ █   ▒ ░ █ ▀▄▄▄▀ ░ █ ▀▄▄▄▀ ▀▄▄▄▀ ░ ▒ ▓   ░ ░ █ ▀▄▄▄▀ ░ █ █   ▒ ▒ ▒ ▒       █ ▀▄▄▄▀ ░ ▒ ▓   ░ ░
     ▀▄▄▄▄▄▀  ▒▄█   ░▀   ▀▄▄▄▄▄▀   ▀▄▄▄▄▄▀▄▄▄▄▄▀  ░▄█   ▓▄█  ▀▄▄▄▄▄▀  █▄█   ▓▄░ ░▄▓        ▀▄▄▄▄▄▀  ░▄█   ▓▄█
ASCII;
        
        $banner = OutputFormatter::escape($banner);

        return "<info>{$banner}</>";
    }
    
    public function getLongVersion(): string
    {
        return sprintf(
            '<options=bold>%s</> <info>%s</>', 
            $this->getName(), 
            $this->getVersion()
        );
    }
    
    protected function configureIO(InputInterface $input, OutputInterface $output): void
    {
        parent::configureIO($input, $output);

        $output->getFormatter()->setStyle('info', new OutputFormatterStyle('cyan'));
    }

    private function resolveGitVersion(): string
    {
        $process = new Process(['git', 'describe', '--tags'], __DIR__);
        $process->run();
        if ($process->isSuccessful()) {
            return trim($process->getOutput());
        }
        
        return 'dev';
    }
}
