<?php

namespace App\Attribute;

#[\Attribute(\Attribute::TARGET_CLASS)]
class SlugSource
{
    public function __construct(
        public string $field = 'title',
    ) {
    }
}
