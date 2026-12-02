# SnowReaper
Snowrunner save manipulation and mods deployment tool

## Features
* save info
* add money
* enable/disable hard mode
* enable/disable garage auto refueling and repairs
* enable/disable refueling at gas stations
* custom mods listing/deployment

## Env
* PHP 8.5
* Symfony 8.2
* Windows 7+
* WinRAR (for mods deployment)

## Setting up
### Save manipulation setup
   * create `.env` file (see `.env.example`)
   * set `SAVES_DIR` env var
   * run `composer i`
### Mods deployment setup
   * create `.env` file (see `.env.example`)
   * set `MODS_SOURCE_DIR` var to point to directory with custom modified mods, each directory name in format `{mod_id}_{whatever_mod_name}`, only `mod_id` is important (like `12345_kenworth`)
   * set `MODS_DEPLOY_DIR` var to `modio` deployment destination
   * install WinRAR and set `WINRAR_BIN` env var
   * run `composer i`


## List mods
```bash
sr mods:list
```

## Deploy mods
### All mods
```bash
sr mods:deploy
```
### Only those matching provided filter
```bash
sr mods:deploy kenworth
```
### Verbose mode
```bash
sr mods:deploy kenworth -v
```
### Dry run
```bash
sr mods:deploy kenworth --dry-run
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

## Tests
Save example files are stored in `tests/saves`:
1. Hard mode
2. Plus mode
3. Normal mode
