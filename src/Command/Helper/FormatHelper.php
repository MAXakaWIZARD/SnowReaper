<?php

declare(strict_types=1);

namespace App\Command\Helper;

use Symfony\Component\Console\Formatter\OutputFormatter;

trait FormatHelper
{
    /**
     * Formats and escapes text with Symfony Console colors and text options.
     *
     * @param string       $text    The text to format (escaped for console tags).
     * @param string       $fg      Foreground color name (black, red, green,
     *                              yellow, blue, magenta, cyan, white, default)
     *                              or hex code (e.g., #ff0000).
     * @param string|null  $bg      Optional background color name or hex code.
     * @param list<string> $options Optional text options (bold, underscore,
     *                              blink, reverse, conceal).
     *
     * @return string The escaped text wrapped in Symfony Console formatting tags.
     */
    protected function fmt(string $text, string $fg, ?string $bg = null, array $options = []): string
    {
        $parts = ["fg=$fg"];
    
        if ($bg !== null) {
            $parts[] = "bg=$bg";
        }
    
        if ($options !== []) {
            $parts[] = 'options=' . implode(',', $options);
        }
    
        return sprintf('<%s>%s</>', implode(';', $parts), OutputFormatter::escape($text));
    }
    
    protected function fmtBool(bool $value, string $trueLabel = 'yes', string $falseLabel = 'no'): string
    {
        return $value
            ? $this->fmt($trueLabel, 'green')
            : $this->fmt($falseLabel, 'red');
    }
}
