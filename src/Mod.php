<?php

declare(strict_types=1);

namespace App;

use Exception;
use JsonException;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

class Mod
{
    private(set) int $id {
        get {
            return $this->id;
        }
    }
    
    private(set) string $nameId {
        get {
            return $this->nameId;
        }
    }
    
    private(set) string $title {
        get {
            return $this->title;
        }
    }
    
    private(set) string $version {
        get {
            return $this->version;
        }
    }
    
    public string $versionShort {
        get {
            return explode(' ', $this->version)[0];
        }
    }
    
    private(set) string $username {
        get {
            return $this->username;
        }
    }
    
    private(set) string $dirName {
        get {
            return $this->dirName;
        }
    }
    
    // returns target import dir name, like 123_johndoe_kenworth_963
    public string $importDirName {
        get {
            return implode(
                '_',
                [
                    $this->id, 
                    strtolower($this->username), 
                    strtolower(str_replace(['-'], '_', $this->nameId)),
                ],
            );
        }
    }
    
    private(set) string $pakName = '' {
        get {
            return $this->pakName;
        }
    }
    
    private(set) string $pakDirPath = '' {
        get {
            return $this->pakDirPath;
        }
    }
    
    private(set) string $dateAdded = '' {
        get {
            return $this->dateAdded;
        }
    }
    
    private(set) string $dateUpdated = '' {
        get {
            return $this->dateUpdated;
        }
    }
    
    private(set) string $downloadUrl = '' {
        get {
            return $this->downloadUrl;
        }
    }
    
    private(set) string $downloadFilename = '' {
        get {
            return $this->downloadFilename;
        }
    }
    
    public string $logo320Url {
        get {
            return $this->meta->logo->thumb_320x180 ?? '';
        }
        set(string $value) {
            $this->meta->logo->thumb_320x180 = $value;
        }
    }
    
    public string $logo640Url {
        get {
            return $this->meta->logo->thumb_640x360 ?? '';
        }
        set(string $value) {
            $this->meta->logo->thumb_640x360 = $value;
        }
    }
    
    private(set) ?object $meta = null {
        get {
            return $this->meta;
        }
    }
    
    public static function fromDir(SplFileInfo $modDirInfo): self
    {
        $modioJsonPath = $modDirInfo->getRealPath() . DIRECTORY_SEPARATOR . 'modio.json';
        if (!file_exists($modioJsonPath)) {
            throw new Exception("File not found: $modioJsonPath");
        }
        
        $json = @file_get_contents($modioJsonPath);
        if ($json === false) {
            throw new Exception("File read error: $modioJsonPath");
        }
        
        $mod = self::fromJson($json);
        $mod->dirName = $modDirInfo->getBasename();
        
        $pakDir = self::getPakDir($modDirInfo);
        if ($pakDir) {
            $mod->pakName = $pakDir->getBasename();
            $mod->pakDirPath = $pakDir->getRealPath();
        } else {
            $pakFile = self::getPakFile($modDirInfo);
            if ($pakFile) {
                $mod->pakName = $pakFile->getFilenameWithoutExtension();
                $mod->pakDirPath = str_replace('.pak', '', $pakFile->getRealPath());
            }
        }
        
        return $mod;
    }
    
    public static function fillFromJson(self $mod, string $json): void
    {
        try {
            $meta = json_decode(
                json: $json,
                associative: false,
                flags: JSON_THROW_ON_ERROR,
            );
        } catch (JsonException $e) {
            throw new Exception("Failed to decode mod JSON: {$e->getMessage()}");
        }
        
        $mod->meta = $meta;
        
        $mod->id = (int) $meta->id;
        $mod->title = $meta->name;
        $mod->nameId = $meta->name_id;
        $mod->username = $meta->submitted_by->username ?? '';
        
        $mod->version = $meta->modfile->version ?? '';
        if ($meta->date_added) {
            $mod->dateAdded = date('Y-m-d', $meta->date_added);
        }
        if ($meta->date_updated) {
            $mod->dateUpdated = date('Y-m-d', $meta->date_updated);
        }
        
        $mod->downloadUrl = $meta->modfile->download->binary_url ?? '';
        $mod->downloadFilename = $meta->modfile->filename ?? 'mod.zip';
    }

    public static function fromJson(string $json): self
    {
        $mod = new self();
        self::fillFromJson($mod, $json);
        
        return $mod;
    }
    
    protected static function getPakDir(SplFileInfo $dirInfo): ?SplFileInfo
    {
        $dirs = new Finder()
            ->directories()
            ->in($dirInfo->getRealPath())
            ->depth(0);
        
        if (!$dirs->hasResults()) {
            return null;
        }
        
        $iterator = $dirs->getIterator();
        $iterator->rewind();
        
        return $iterator->current();
    }
    
    protected static function getPakFile(SplFileInfo $dirInfo): ?SplFileInfo
    {
        $files = new Finder()
            ->files()
            ->in($dirInfo->getRealPath())
            ->name('*.pak')
            ->notName(['pc.pak', 'xbox_*', 'playstation_*', 'switch*'])
            ->depth(0);
        
        if (!$files->hasResults()) {
            return null;
        }
        
        $iterator = $files->getIterator();
        $iterator->rewind();
        
        return $iterator->current();
    }

    public function writeMeta(string $filePath): bool
    {
        $encoded = json_encode(
            value: $this->meta,
            flags: JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT,
        );
        
        return file_put_contents($filePath, $encoded) !== false;
    }
}
