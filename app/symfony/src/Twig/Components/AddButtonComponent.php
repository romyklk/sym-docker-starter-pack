<?php

namespace App\Twig\Components;

use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent('add_button')]
class AddButtonComponent
{
    use DefaultActionTrait;

    public string $url = '';
    public string $title = '';
}
