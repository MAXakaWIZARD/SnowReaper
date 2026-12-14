# SnowReaper
Snowrunner save manipulation and mods deployment tool

![SnowReaper logo](logo.png)

## Features
* show save info
* add money
* enable/disable hard mode
* enable/disable garage auto refueling and repairs
* enable/disable refueling at gas stations
* custom mods listing/deployment/import
* installed mods listing
* mod.io mods installation/removal
* installed/custom mods comparison

## Env
* PHP 8.5 + ext-zip, ext-json
* Symfony 8.2
* Windows 7+
* WinRAR (for mods deployment)

## Setting up
### Save manipulation setup
   * create `.env` file (see `.env.example`)
   * set `SR_SAVES_DIR` env var
   * run `composer i`
### Mods deployment setup
   * create `.env` file (see `.env.example`)
   * set `SR_MODS_SOURCE_DIR` var to point to directory with custom modified mods, each directory name in format `{mod_id}_{whatever_mod_name}`, only `mod_id` is important (like `12345_kenworth`)
   * set `SR_MODS_DEPLOY_DIR` var to `modio` deployment destination
     * set `SR_MODIO_TOKEN` var (only needed for `mods:info` and `mods:install` commands)
   * install WinRAR and set `SR_WINRAR_BIN` env var
   * run `composer i`


## List custom mods
```bash
sr mods:lc
```
```bash
sr mods:list:custom
```

## List installed mods
```bash
sr mods:li
```
```bash
sr mods:list:installed
```

## Compare installed and custom mods
```bash
sr mods:ld
```
```bash
sr mods:list:diff
```
```bash
sr mods:list:diff --diffs-only
```

## Display mods info (from mod.io)
```bash
sr mods:info 6037943,5596560
```
### Log mods json to `tmp` dir
```bash
sr mods:info 6037943,5596560 -vvv
```

## Deploy mods
### All mods
```bash
sr mods:deploy
```
### Only those matching provided filter
```bash
sr mods:deploy tayga
```
### Verbose mode
```bash
sr mods:deploy tayga -v
```
### Dry run
```bash
sr mods:deploy tayga --dry-run
```
```bash
sr mods:deploy tayga,ford -v --dry-run
```

## Install mods (from mod.io)
```bash
sr mods:install 6037943,5596560
```

## Update mod metadata (from mod.io)
```bash
sr mods:install 6037943,5596560 --meta-only
```

## Remove mods (from mod.io)
```bash
sr mods:remove 6037943
```

## Save info
### On slot 1
```bash
sr save:info
```
### On slot 2
```bash
sr save:info -s 2
```

## Add money
### Default (add 100k to slot 1)
```bash
sr save:add-money
```
### Add 20k to slot 2
```bash
sr save:add-money -s 2 -a 20000
```

## Hard mode
### Enable
```bash
sr save:hard:on
```
### Disable
```bash
sr save:hard:off
```

## Garage auto refueling
### Enable
```bash
sr save:garage-auto-refuel:on
```
### Disable
```bash
sr save:garage-auto-refuel:off
```

## Garage auto repair
### Enable
```bash
sr save:garage-auto-repair:on
```
### Disable
```bash
sr save:garage-auto-repair:off
```

## Gas stations refueling
### Enable (1x factor)
```bash
sr save:gas-stations-refuel:on
```
### Enable (free)
```bash
sr save:gas-stations-refuel:free
```
### Disable
```bash
sr save:gas-stations-refuel:off
```

## Test data
Save example files are stored in `tests/saves`:
1. Plus mode
2. Hard mode
3. Plus mode
4. Normal mode

## Running tests
```bash
codecept run
```

## Complete commands list
```
SnowReaper v0.7.0-4-ge9402cb

Usage:
  command [options] [arguments]

Options:
  -h, --help            Display help for the given command. When no command is given display help for the list command
      --silent          Do not output any message
  -q, --quiet           Only errors are displayed. All other output is suppressed
  -V, --version         Display this application version
      --ansi|--no-ansi  Force (or disable --no-ansi) ANSI output
  -n, --no-interaction  Do not ask any interactive question
  -v|vv|vvv, --verbose  Increase the verbosity of messages: 1 for normal output, 2 for more verbose output and 3 for debug

Available commands:
  completion                     Dump the shell completion script
  help                           Display help for a command
  list                           List commands
 mods
  mods:deploy                    [mods:d] Deploy mods (from custom to installed)
  mods:import                    [mods:im] Import mods (from installed to custom)
  mods:info                      Display mod(s) info
  mods:install                   [mods:i] Install mod(s)
  mods:list:custom               [mods:lc] List custom mods
  mods:list:diff                 [mods:ld] Compare installed and custom mods
  mods:list:installed            [mods:li] List installed mods
  mods:remove                    [mods:rm] Remove mod(s)
 save
  save:add-money                 Add money
  save:garage-auto-refuel:off    Disable auto refuel in garage
  save:garage-auto-refuel:on     Enable auto refuel in garage
  save:garage-auto-repair:off    Disable auto repair in garage
  save:garage-auto-repair:on     Enable auto repair in garage
  save:gas-stations-refuel:free  Enable refueling at gas stations (free)
  save:gas-stations-refuel:off   Disable refueling at gas stations
  save:gas-stations-refuel:on    Enable refueling at gas stations (1x factor)
  save:hard:off                  Disable hard mode
  save:hard:on                   Enable hard mode
  save:info                      Show save file info
```
