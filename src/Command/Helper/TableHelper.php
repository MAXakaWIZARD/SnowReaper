<?php

declare(strict_types=1);

namespace App\Command\Helper;

use Symfony\Component\Console\Helper\Table;
use Symfony\Component\Console\Helper\TableSeparator;

trait TableHelper
{
    protected function table(): Table
    {
        return new Table($this->output);
    }
    
    protected function alignColRight(Table $table, int $colIdx): void
    {
        $this->setColumnPadType($table, $colIdx, STR_PAD_LEFT);
    }
    
    protected function alignColCenter(Table $table, int $colIdx): void
    {
        $this->setColumnPadType($table, $colIdx, STR_PAD_BOTH);
    }
    
    protected function alignColLeft(Table $table, int $colIdx): void
    {
        $this->setColumnPadType($table, $colIdx, STR_PAD_RIGHT);
    }
    
    protected function addSeparator(Table $table): void
    {
        $table->addRow(new TableSeparator());
    }

    private function setColumnPadType(
        Table $table,
        int $colIdx,
        int $padType,
    ): void {
        $style = clone $table->getColumnStyle($colIdx);
        $style->setPadType($padType);
        $table->setColumnStyle($colIdx, $style);
    }
}
