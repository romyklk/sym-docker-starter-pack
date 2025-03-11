<?php

namespace App\Twig\Runtime;

use Twig\Extension\RuntimeExtensionInterface;

class WordLimitRuntime implements RuntimeExtensionInterface
{
    public function limitWords(?string $text, int $wordLimit = 50): string
    {
        if (empty($text)) {
            return '';
        }
        $text = preg_replace('/\s+/', ' ', trim($text));
        $words = preg_split('/\s+/', $text);

        if (count($words) > $wordLimit) {
            return implode(' ', array_slice($words, 0, $wordLimit)) . '...';
        }
        return $text;
    }
}
