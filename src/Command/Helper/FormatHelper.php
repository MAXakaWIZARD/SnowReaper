<?php

namespace App\Command\Helper;

trait FormatHelper
{
    protected function fmt(string $text, string $color): string
    {
        return sprintf(
            '<fg=%s>%s</>',
            $color,
            $text,
        );
    }
    
    protected function fmtBool(bool $value): string
    {
        return $value ? $this->fmt('yes', 'green') : $this->fmt('no', 'red');
    }
}
