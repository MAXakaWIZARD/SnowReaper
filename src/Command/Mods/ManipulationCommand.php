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
    protected function getMods(string $sourceDir): array
    {
        $mods = [];
        
        $dirs = new Finder()
            ->directories()
            ->in($sourceDir)
            ->depth(0);
        foreach ($dirs as $dir) {
            $mods[] = Mod::fromDir($dir);
        }
        
        return $mods;
    }
    
    // searches for installed mod
    protected function searchMod(string $sourceDir, int $id): ?Mod
    {
        $dirs = new Finder()
            ->directories()
            ->in($sourceDir)
            ->name([
                (string) $id,
                "{$id}_*",
            ])
            ->depth(0);
        foreach ($dirs as $dir) {
            return Mod::fromDir($dir);
        }
        
        return null;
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
