<?php

declare(strict_types=1);

namespace App\Command\Mods;

use App\Command\AbstractCommand;
use App\Mod;
use Symfony\Component\Finder\Finder;

abstract class ManipulationCommand extends AbstractCommand
{
    /** 
      @return Mod[] 
     */
    protected function getMods(string $sourceDir = ''): array
    {
        $mods = [];
        if (!$sourceDir) {
            $sourceDir = $this->getEnvVar('SR_MODS_SOURCE_DIR');
        }
        
        $dirs = new Finder()
            ->directories()
            ->in($sourceDir)
            ->depth(0);
        foreach ($dirs as $dir) {
            $mods[] = Mod::fromDir($dir);
        }
        
        return $mods;
    }
}
