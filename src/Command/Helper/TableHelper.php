<?php

namespace App\Command\Helper;

use Symfony\Component\Console\Helper\Table;
use Symfony\Component\Console\Helper\TableSeparator;

trait TableHelper
{
    protected function table(): Table
    {
        return new Table($this->output);
    }
    
    protected function leftPad(Table $table, int $colIdx): void
    {
        $style = clone $table->getColumnStyle($colIdx);
        $style->setPadType(STR_PAD_LEFT);
        $table->setColumnStyle($colIdx, $style);
    }
    
    protected function midPad(Table $table, int $colIdx): void
    {
        $style = clone $table->getColumnStyle($colIdx);
        $style->setPadType(STR_PAD_BOTH);
        $table->setColumnStyle($colIdx, $style);
    }
    
    protected function rightPad(Table $table, int $colIdx): void
    {
        $style = clone $table->getColumnStyle($colIdx);
        $style->setPadType(STR_PAD_RIGHT);
        $table->setColumnStyle($colIdx, $style);
    }
    
    protected function addSeparator(Table $table): void
    {
        $table->addRow(new TableSeparator());
    }
}
