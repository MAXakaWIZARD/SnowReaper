<?php

declare(strict_types=1);

namespace App\Tests\acceptance;

use AcceptanceTester;
use Codeception\Attribute\DataProvider;
use Codeception\Example;

final class ConsoleCest extends AbstractCest
{
    public function _before(AcceptanceTester $i): void
    {
        // Code here will be executed before each test function.
    }
    
    protected function providerCommands(): array
    {
        return [
            [
                'cmd' => 'sr',
                'output' => [
                    'SnowReaper',
                    'Available commands:',
                ],
            ],
            [
                'cmd' => 'sr mods:list:custom',
                'output' => [
                    'Custom mods list',
                ],
            ],
            [
                'cmd' => 'sr mods:list:installed',
                'output' => [
                    'Installed mods list',
                ],
            ],
            [
                'cmd' => 'sr mods:list:diff',
                'output' => [
                    'Comparing installed and custom mods',
                ],
            ],
            [
                'cmd' => 'sr mods:list:diff --diffs-only',
                'output' => [
                    'Comparing installed and custom mods list (differences only)',
                ],
            ],
            [
                'cmd' => 'sr mods:info 6037943',
                'output' => [
                    'Mod info for: 6037943',
                ],
            ],
            [
                'cmd' => 'sr mods:rm 123',
                'output' => [
                    'Mod #123 is not installed',
                ],
            ],
            [
                'cmd' => 'sr mods:deploy tayga,ford --dry-run',
                'output' => [
                    'Deploying mods with filter: tayga,ford (DRY RUN)',
                ],
            ],
            [
                'cmd' => 'sr mods:deploy 6037943 -v --dry-run',
                'output' => [
                    'Deploying mods with filter: 6037943 (DRY RUN)',
                    'About to execute',
                ],
            ],
            [
                'cmd' => 'sr mods:import 6037943 -n -v --dry-run',
                'output' => [
                    'Importing mods with filter: 6037943 (DRY RUN)',
                    'About to execute',
                    'About to delete',
                    'About to copy',
                ],
            ],
            [
                'cmd' => 'sr save:info',
                'output' => [
                    'Save info on slot 1:',
                ],
            ],
            [
                'cmd' => 'sr save:add-money -s 2 -a 50000',
                'output' => [
                    'Adding 50 000 money on slot 2...',
                ],
            ],
            [
                'cmd' => 'sr save:hard:on',
                'output' => [
                    'Enabling hard mode on slot 1...',
                ],
            ],
            [
                'cmd' => 'sr save:hard:off',
                'output' => [
                    'Disabling hard mode on slot 1...',
                ],
            ],
            [
                'cmd' => 'sr save:garage-auto-refuel:off',
                'output' => [
                    'Disabling auto garage refueling on slot 1...',
                ],
            ],
            [
                'cmd' => 'sr save:garage-auto-refuel:on',
                'output' => [
                    'Enabling auto garage refueling on slot 1...',
                ],
            ],
            [
                'cmd' => 'sr save:garage-auto-repair:off',
                'output' => [
                    'Disabling auto garage repair on slot 1...',
                ],
            ],
            [
                'cmd' => 'sr save:garage-auto-repair:on',
                'output' => [
                    'Enabling auto garage repair on slot 1...',
                ],
            ],
            [
                'cmd' => 'sr save:gas-stations-refuel:free',
                'output' => [
                    'Enabling free refueling at gas stations on slot 1...',
                ],
            ],
            [
                'cmd' => 'sr save:gas-stations-refuel:off',
                'output' => [
                    'Disabling refueling at gas stations on slot 1...',
                ],
            ],
            [
                'cmd' => 'sr save:gas-stations-refuel:on',
                'output' => [
                    'Enabling refueling at gas stations on slot 1...',
                ],
            ],
        ];
    }

    #[DataProvider('providerCommands')]
    public function testCommands(AcceptanceTester $i, Example $example): void
    {
        $i->runShellCommand($example['cmd']);

        foreach ($example['output'] as $text) {
            $i->seeInShellOutput($text);
        }
    }
}
